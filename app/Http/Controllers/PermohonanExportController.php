<?php

namespace App\Http\Controllers;

use App\Models\JenisIzin;
use App\Models\Permohonan;
use App\Models\SystemSetting;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\LazyCollection;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class PermohonanExportController extends Controller
{
    private const HEADERS = [
        'No. Registrasi',
        'Tanggal Pengajuan',
        'Pemohon',
        'Nama Usaha',
        'Jenis Izin',
        'OPD Teknis',
        'Status',
        'Tanggal Terbit',
    ];

    private const STATUSES = [
        'Diajukan',
        'Perlu Revisi Dokumen',
        'Survei Lapangan',
        'Pengecekan Akhir',
        'Menunggu Tanda Tangan Kepala Dinas',
        'Izin Terbit',
        'Dibatalkan',
    ];

    public function __invoke(Request $request, string $format): Response
    {
        Gate::authorize('export-permohonan');

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(self::STATUSES)],
            'jenis_izin' => ['nullable', 'integer', Rule::exists((new JenisIzin)->getTable(), 'id')],
            'period' => ['nullable', Rule::in(['today', 'this_month', 'last_3_months', 'custom'])],
            'start_date' => ['required_if:period,custom', 'nullable', 'date'],
            'end_date' => ['required_if:period,custom', 'nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $filters = [
            'search' => $validated['search'] ?? '',
            'status' => $validated['status'] ?? '',
            'jenis_izin' => $validated['jenis_izin'] ?? '',
            'period' => $validated['period'] ?? 'all',
            'start_date' => $validated['start_date'] ?? '',
            'end_date' => $validated['end_date'] ?? '',
        ];

        return match ($format) {
            'csv' => $this->csv($filters),
            'docx' => $this->docx($filters),
            default => $this->pdf($filters),
        };
    }

    /** @param array{search: string, status: string, jenis_izin: int|string, period: string, start_date: string, end_date: string} $filters */
    private function reportQuery(array $filters): Builder
    {
        $query = Permohonan::query()
            ->with(['user:id,name', 'jenisIzin:id,nama,opd_id', 'jenisIzin.opd:id,nama,singkatan', 'izinTerbit'])
            ->whereHas('izinTerbit', fn (Builder $izinTerbit) => $izinTerbit->whereNotNull('ditandatangani_pada'))
            ->when($filters['search'] !== '', function (Builder $query) use ($filters): void {
                $search = '%'.$filters['search'].'%';

                $query->where(function (Builder $query) use ($search): void {
                    $query->where('no_registrasi', 'like', $search)
                        ->orWhere('nama_usaha', 'like', $search)
                        ->orWhere('lokasi_izin', 'like', $search)
                        ->orWhereHas('user', fn (Builder $userQuery) => $userQuery->where('name', 'like', $search))
                        ->orWhereHas('jenisIzin', fn (Builder $jenisQuery) => $jenisQuery->where('nama', 'like', $search));
                });
            })
            ->when($filters['status'] !== '', fn (Builder $query) => $query->where('status', $filters['status']))
            ->when($filters['jenis_izin'] !== '', fn (Builder $query) => $query->where('jenis_izin_id', $filters['jenis_izin']))
            ->orderByDesc('id');

        $user = Auth::user();
        if ($user?->isOpd()) {
            $query->whereHas('jenisIzin', fn (Builder $jenisIzin) => $jenisIzin->where('opd_id', $user->opd_id));
        }

        [$startDate, $endDate] = $this->periodBounds($filters);
        if ($startDate && $endDate) {
            $query->whereHas('izinTerbit', fn (Builder $izinTerbit) => $izinTerbit
                ->whereDate('tanggal_terbit', '>=', $startDate)
                ->whereDate('tanggal_terbit', '<=', $endDate)
                ->whereNotNull('ditandatangani_pada'));
        }

        return $query;
    }

    /** @param array{period: string, start_date: string, end_date: string} $filters
     * @return array{0: ?string, 1: ?string}
     */
    private function periodBounds(array $filters): array
    {
        $today = now();

        return match ($filters['period']) {
            'today' => [$today->toDateString(), $today->toDateString()],
            'this_month' => [$today->copy()->startOfMonth()->toDateString(), $today->copy()->endOfMonth()->toDateString()],
            'last_3_months' => [$today->copy()->subMonths(3)->toDateString(), $today->toDateString()],
            'custom' => [$filters['start_date'], $filters['end_date']],
            default => [null, null],
        };
    }

    /** @param array{search: string, status: string, jenis_izin: int|string, period: string, start_date: string, end_date: string} $filters */
    private function pdf(array $filters): Response
    {
        $logoContents = file_get_contents(public_path('images/logo-solok-selatan.png'));

        abort_if($logoContents === false, 500, 'Logo Kabupaten Solok Selatan tidak dapat dibaca.');

        $options = new Options;
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('exports.permohonan-pdf', [
            'rows' => $this->reportRows($filters)->take(1000),
            'filters' => $filters,
            'generatedAt' => now(),
            'periodLabel' => $this->periodLabel($filters),
            'logoDataUri' => 'data:image/png;base64,'.base64_encode($logoContents),
        ])->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $pdf = $dompdf->output();

        return response()->streamDownload(static function () use ($pdf): void {
            echo $pdf;
        }, $this->fileName('pdf'), ['Content-Type' => 'application/pdf']);
    }

    /** @param array{period: string, start_date: string, end_date: string} $filters */
    private function periodLabel(array $filters): string
    {
        [$startDate, $endDate] = $this->periodBounds($filters);

        return match ($filters['period']) {
            'today' => 'Hari Ini ('.$startDate.')',
            'this_month' => 'Bulan Ini ('.now()->translatedFormat('F Y').')',
            'last_3_months' => '3 Bulan Terakhir ('.$startDate.' s.d. '.$endDate.')',
            'custom' => $filters['start_date'].' s.d. '.$filters['end_date'],
            default => 'Semua Periode',
        };
    }

    /** @param array{search: string, status: string, jenis_izin: int|string, period: string, start_date: string, end_date: string} $filters
     * @return LazyCollection<int, array<int, string>>
     */
    private function reportRows(array $filters): LazyCollection
    {
        return $this->reportQuery($filters)->lazyById(500)->map(function (Permohonan $permohonan): array {
            return [
                $permohonan->no_registrasi,
                $permohonan->tanggal_pengajuan?->format('d/m/Y') ?? '-',
                $permohonan->user?->name ?? 'Pengguna dihapus',
                $permohonan->nama_usaha ?: '-',
                $permohonan->jenisIzin?->nama ?? 'Jenis izin dihapus',
                $permohonan->jenisIzin?->opd?->singkatan ?? $permohonan->jenisIzin?->opd?->nama ?? '-',
                $permohonan->status,
                $permohonan->izinTerbit?->tanggal_terbit?->format('d/m/Y') ?? '-',
            ];
        });
    }

    /** @param array{search: string, status: string, jenis_izin: int|string, period: string, start_date: string, end_date: string} $filters */
    private function csv(array $filters): Response
    {
        return response()->streamDownload(function () use ($filters): void {
            $file = fopen('php://output', 'w');

            if ($file === false) {
                return;
            }

            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, self::HEADERS, ',', '"', '');

            foreach ($this->reportRows($filters) as $row) {
                fputcsv($file, array_map($this->spreadsheetSafe(...), $row), ',', '"', '');
            }

            fclose($file);
        }, $this->fileName('csv'), ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @param array{search: string, status: string, jenis_izin: int|string, period: string, start_date: string, end_date: string} $filters */
    private function docx(array $filters): Response
    {
        abort_unless(class_exists(\ZipArchive::class), 501, 'Ekspor DOCX memerlukan ekstensi PHP ZIP.');

        $temporaryFile = tempnam(sys_get_temp_dir(), 'sipandu-rekap-');
        abort_if($temporaryFile === false, 500, 'File rekap tidak dapat dibuat.');

        try {
            $tableRows = $this->wordTableRow(self::HEADERS, true);

            foreach ($this->reportRows($filters) as $row) {
                $tableRows .= $this->wordTableRow($row);
            }

            $document = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>'
                .'<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:after="160"/></w:pPr><w:r><w:rPr><w:b/><w:sz w:val="32"/></w:rPr><w:t>'.$this->xml('Rekap Permohonan Izin '.SystemSetting::current()->app_name).'</w:t></w:r></w:p>'
                .'<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:after="300"/></w:pPr><w:r><w:t>Diekspor '.$this->xml(now()->format('d/m/Y H:i')).'</w:t></w:r></w:p>'
                .'<w:tbl><w:tblPr><w:tblW w:w="15200" w:type="dxa"/><w:tblLayout w:type="fixed"/><w:tblBorders>'
                .'<w:top w:val="single" w:sz="4" w:color="D6DFDA"/><w:left w:val="single" w:sz="4" w:color="D6DFDA"/><w:bottom w:val="single" w:sz="4" w:color="D6DFDA"/><w:right w:val="single" w:sz="4" w:color="D6DFDA"/><w:insideH w:val="single" w:sz="4" w:color="D6DFDA"/><w:insideV w:val="single" w:sz="4" w:color="D6DFDA"/>'
                .'</w:tblBorders></w:tblPr><w:tblGrid>'.str_repeat('<w:gridCol w:w="1900"/>', count(self::HEADERS)).'</w:tblGrid>'
                .$tableRows
                .'</w:tbl><w:sectPr><w:pgSz w:w="16838" w:h="11906" w:orient="landscape"/><w:pgMar w:top="720" w:right="720" w:bottom="720" w:left="720"/></w:sectPr>'
                .'</w:body></w:document>';

            $zip = new \ZipArchive;

            if ($zip->open($temporaryFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                @unlink($temporaryFile);
                abort(500, 'Dokumen DOCX tidak dapat dibuat.');
            }

            $parts = [
                '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>',
                '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>',
                'word/document.xml' => $document,
            ];

            foreach ($parts as $name => $contents) {
                if (! $zip->addFromString($name, $contents)) {
                    $zip->close();
                    @unlink($temporaryFile);
                    abort(500, 'Dokumen DOCX tidak dapat dibuat.');
                }
            }

            if (! $zip->close()) {
                @unlink($temporaryFile);
                abort(500, 'Dokumen DOCX tidak dapat disimpan.');
            }

            return response()->download($temporaryFile, $this->fileName('docx'), [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ])->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            @unlink($temporaryFile);
            throw $e;
        }
    }

    /** @param array<int, string> $cells */
    private function wordTableRow(array $cells, bool $isHeader = false): string
    {
        $xml = '<w:tr>';

        foreach ($cells as $cell) {
            $xml .= '<w:tc><w:tcPr><w:tcW w:w="1900" w:type="dxa"/>';

            if ($isHeader) {
                $xml .= '<w:shd w:fill="072F1F"/>';
            }

            $xml .= '</w:tcPr><w:p><w:r>';

            if ($isHeader) {
                $xml .= '<w:rPr><w:b/><w:color w:val="FFFFFF"/><w:sz w:val="17"/></w:rPr>';
            } else {
                $xml .= '<w:rPr><w:sz w:val="17"/></w:rPr>';
            }

            $xml .= '<w:t xml:space="preserve">'.$this->xml($cell).'</w:t></w:r></w:p></w:tc>';
        }

        return $xml.'</w:tr>';
    }

    private function spreadsheetSafe(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'".$value : $value;
    }

    private function xml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function fileName(string $extension): string
    {
        return 'rekap-permohonan-'.now()->format('Ymd-His').'.'.$extension;
    }
}
