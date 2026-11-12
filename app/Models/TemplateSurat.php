<?php

namespace App\Models;

use DOMDocument;
use DOMElement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class TemplateSurat extends Model
{
    use HasFactory;

    protected $table = 'template_surat';

    protected $fillable = ['jenis_izin_id', 'nama_template', 'isi_template'];

    /** @var array<string, string> */
    public const QUERIES = [
        'nama_pemohon' => 'Nama lengkap pemohon',
        'nik_pemohon' => 'NIK pemohon',
        'tempat_lahir' => 'Tempat lahir pemohon',
        'tanggal_lahir' => 'Tanggal lahir pemohon',
        'tempat_tanggal_lahir' => 'Tempat dan tanggal lahir pemohon',
        'jenis_kelamin' => 'Jenis kelamin pemohon',
        'email_pemohon' => 'Email pemohon',
        'telepon_pemohon' => 'Nomor telepon pemohon',
        'alamat_pemohon' => 'Alamat pemohon',
        'foto_pemohon' => 'Foto pemohon',
        'no_registrasi' => 'Nomor registrasi permohonan',
        'nama_usaha' => 'Nama usaha atau kegiatan',
        'alamat_usaha' => 'Alamat usaha',
        'lokasi_izin' => 'Lokasi objek izin',
        'jenis_izin' => 'Nama jenis izin',
        'nama_opd' => 'Nama OPD teknis',
        'tanggal_pengajuan' => 'Tanggal permohonan diajukan',
        'nomor_izin' => 'Nomor surat izin terbit',
        'tanggal_terbit' => 'Tanggal surat izin terbit',
        'tanggal_expired' => 'Tanggal masa berlaku izin berakhir',
        'nomor_rekomendasi' => 'Nomor surat rekomendasi OPD',
        'nama_kepala_dinas' => 'Nama Kepala Dinas',
        'ttd_kepala_dinas' => 'Tanda Tangan Kepala Dinas (TTD)',
    ];

    public static function sampleContent(): string
    {
        return <<<'HTML'
<p style="text-align:center"><strong><u>SURAT KEPUTUSAN IZIN</u></strong></p>
<p style="text-align:center">NOMOR: [[nomor_izin]]</p>
<p style="text-align:justify">Berdasarkan hasil pemeriksaan permohonan dan ketentuan peraturan perundang-undangan yang berlaku, Kepala Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu Kabupaten Solok Selatan menerangkan bahwa:</p>
<p style="text-align:center;font-size:18pt"><strong><u>[[nama_pemohon]]</u></strong></p>
<table><tbody>
<tr><td>Nomor Registrasi</td><td>:</td><td>[[no_registrasi]]</td></tr>
<tr><td>Tempat / Tanggal Lahir</td><td>:</td><td>[[tempat_tanggal_lahir]]</td></tr>
<tr><td>Jenis Kelamin</td><td>:</td><td>[[jenis_kelamin]]</td></tr>
<tr><td>Nama Usaha / Kegiatan</td><td>:</td><td>[[nama_usaha]]</td></tr>
<tr><td>Jenis Izin</td><td>:</td><td>[[jenis_izin]]</td></tr>
<tr><td>Alamat Pemohon</td><td>:</td><td>[[alamat_pemohon]]</td></tr>
<tr><td>Alamat Usaha</td><td>:</td><td>[[alamat_usaha]]</td></tr>
<tr><td>Lokasi Izin</td><td>:</td><td>[[lokasi_izin]]</td></tr>
<tr><td>OPD Teknis</td><td>:</td><td>[[nama_opd]]</td></tr>
<tr><td>Nomor Rekomendasi OPD</td><td>:</td><td>[[nomor_rekomendasi]]</td></tr>
<tr><td>Tanggal Pengajuan</td><td>:</td><td>[[tanggal_pengajuan]]</td></tr>
<tr><td>Masa Berlaku</td><td>:</td><td>[[tanggal_expired]]</td></tr>
</tbody></table>
<p style="text-align:justify">Dengan ini diberikan izin <strong>[[jenis_izin]]</strong> kepada yang bersangkutan untuk melaksanakan kegiatan pada lokasi tersebut sesuai ketentuan yang berlaku. Pemegang izin wajib memenuhi seluruh kewajiban dan persyaratan yang ditetapkan dalam peraturan perundang-undangan.</p>
<p style="text-align:justify">Surat keputusan ini berlaku sejak tanggal diterbitkan sampai dengan masa berlaku berakhir, yaitu pada tanggal <strong>[[tanggal_expired]]</strong>.</p>
<p style="text-align:justify">Demikian surat keputusan ini diterbitkan untuk digunakan sebagaimana mestinya.</p>
<p style="text-align:right">Dikeluarkan di Padang Aro<br>Pada tanggal [[tanggal_terbit]]<br><br><strong>Kepala Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu</strong><br><br>[[ttd_kepala_dinas]]<br><br>[[nama_kepala_dinas]]</p>
HTML;
    }

    public function jenisIzin(): BelongsTo
    {
        return $this->belongsTo(JenisIzin::class);
    }

    public function renderFor(Permohonan $permohonan, bool $includeSignature = false, ?User $signingKadis = null): string
    {
        $permohonan->loadMissing(['user', 'jenisIzin.opd', 'izinTerbit', 'rekomendasiTeknis']);
        $izinTerbit = $permohonan->izinTerbit;
        $rekomendasi = $permohonan->rekomendasiTeknis->sortByDesc('tanggal_rekomendasi')->first();
        $formatTanggal = static fn (mixed $tanggal): string => $tanggal ? Carbon::parse($tanggal)->translatedFormat('d F Y') : '-';

        $kadis = $signingKadis
            ?? User::whereHas('role', static fn (Builder $query) => $query->where('name', 'Kepala Dinas'))
                ->where('is_active', true)
                ->first()
            ?? User::whereHas('role', static fn (Builder $query) => $query->where('name', 'Kepala Dinas'))->first();

        $ttdImage = '';
        if (($includeSignature || $izinTerbit?->hasSignature()) && $kadis?->tanda_tangan) {
            $signatureDataUri = $this->privateImageDataUri($kadis->tanda_tangan, ['image/png']);
            if ($signatureDataUri !== null) {
                $ttdImage = '<img src="'.$signatureDataUri.'" alt="Tanda Tangan Kepala Dinas" style="max-height:85px;max-width:220px;height:auto;object-fit:contain;display:inline-block;vertical-align:middle;">';
            }
        }

        $fotoPemohon = $permohonan->user?->foto
            ? $this->privateImageDataUri($permohonan->user->foto, ['image/jpeg', 'image/png', 'image/webp'])
            : null;

        $fotoMarkup = $fotoPemohon
            ? '<img src="'.$fotoPemohon.'" alt="Foto pemohon" style="max-width:140px;max-height:180px;object-fit:contain">'
            : '-';

        // 1. Kumpulkan semua nilai teks murni
        $rawValues = [
            'nama_pemohon' => $permohonan->user?->name,
            'nik_pemohon' => $permohonan->user?->nik,
            'tempat_lahir' => $permohonan->user?->tempat_lahir,
            'tanggal_lahir' => $formatTanggal($permohonan->user?->tanggal_lahir),
            'tempat_tanggal_lahir' => $this->formatTempatTanggalLahir($permohonan->user?->tempat_lahir, $permohonan->user?->tanggal_lahir),
            'jenis_kelamin' => $permohonan->user?->jenis_kelamin,
            'email_pemohon' => $permohonan->user?->email,
            'telepon_pemohon' => $permohonan->user?->phone,
            'alamat_pemohon' => $permohonan->user?->alamat,
            'no_registrasi' => $permohonan->no_registrasi,
            'nama_usaha' => $permohonan->nama_usaha,
            'alamat_usaha' => $permohonan->alamat_usaha,
            'lokasi_izin' => $permohonan->lokasi_izin,
            'jenis_izin' => $permohonan->jenisIzin?->nama,
            'nama_opd' => $permohonan->jenisIzin?->opd?->nama,
            'tanggal_pengajuan' => $formatTanggal($permohonan->tanggal_pengajuan),
            'nomor_izin' => $izinTerbit?->nomor_izin,
            'tanggal_terbit' => $formatTanggal($izinTerbit?->tanggal_terbit),
            'tanggal_expired' => $formatTanggal($izinTerbit?->tanggal_expired),
            'nomor_rekomendasi' => $rekomendasi?->nomor_rekomendasi,
            'nama_kepala_dinas' => $kadis?->name ?? 'Kepala Dinas DPMPTSP',
        ];

        // Masukkan data input kustom
        foreach ($permohonan->data_input ?? [] as $field) {
            if (! empty($field['query'])) {
                $rawValues[$field['query']] = $field['value'] ?? null;
            }
        }

        foreach ($permohonan->jenisIzin?->field_definitions ?? [] as $definition) {
            $id = $definition['id'] ?? null;
            $query = $definition['query'] ?? null;
            if (is_string($id) && is_string($query)) {
                $rawValues[$query] = $permohonan->data_input[$id]['value'] ?? null;
            }
        }

        // 2. Sanitasi seluruh nilai masukan teks dengan htmlspecialchars
        $values = [];
        foreach ($rawValues as $query => $value) {
            $values[$query] = htmlspecialchars((string) ($value === null || $value === '' ? '-' : $value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        // 3. Pasang variabel sistem terpercaya (tidak boleh ditimpa oleh input pemohon)
        $values['foto_pemohon'] = $fotoMarkup;
        $values['ttd_kadis'] = $ttdImage;
        $values['ttd_kepala_dinas'] = $ttdImage;
        $values['tanda_tangan_kadis'] = $ttdImage;
        $values['ttd'] = $ttdImage;
        $values['tanda_tangan'] = $ttdImage;

        return strtr(self::sanitizeHtml($this->isi_template), array_combine(
            array_map(static fn (string $query): string => '[['.$query.']]', array_keys($values)),
            array_values($values),
        ));
    }

    private function formatTempatTanggalLahir(?string $tempatLahir, mixed $tanggalLahir): string
    {
        $tanggal = $tanggalLahir ? Carbon::parse($tanggalLahir)->translatedFormat('d F Y') : null;

        return collect([$tempatLahir, $tanggal])->filter()->implode(', ') ?: '-';
    }

    /** @param array<int, string> $allowedMimeTypes */
    private function privateImageDataUri(string $path, array $allowedMimeTypes): ?string
    {
        if (str_contains($path, '..')) {
            return null;
        }

        $diskName = Storage::disk('local')->exists($path) ? 'local' : 'public';
        $disk = Storage::disk($diskName);
        if (! $disk->exists($path)) {
            return null;
        }

        $mimeType = $disk->mimeType($path);
        if (! is_string($mimeType) || ! in_array($mimeType, $allowedMimeTypes, true)) {
            return null;
        }

        return 'data:'.$mimeType.';base64,'.base64_encode($disk->get($path));
    }

    public static function sanitizeHtml(string $html): string
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorSetting = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><div id="template-root">'.$html.'</div>', LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorSetting);
        $root = (new \DOMXPath($document))->query('//*[@id="template-root"]')->item(0);

        if (! $root) {
            return '';
        }

        $allowedTags = ['p', 'br', 'hr', 'strong', 'b', 'em', 'i', 'u', 's', 'del', 'strike', 'sub', 'sup', 'h1', 'h2', 'h3', 'ol', 'ul', 'li', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'blockquote', 'div', 'span', 'a'];
        $elements = iterator_to_array($root->getElementsByTagName('*'));
        foreach (array_reverse($elements) as $element) {
            if (! $element instanceof DOMElement) {
                continue;
            }

            if (! in_array(strtolower($element->tagName), $allowedTags, true)) {
                if (in_array(strtolower($element->tagName), ['script', 'style', 'iframe', 'object', 'svg'], true)) {
                    $element->parentNode?->removeChild($element);
                } else {
                    while ($element->firstChild) {
                        $element->parentNode?->insertBefore($element->firstChild, $element);
                    }
                    $element->parentNode?->removeChild($element);
                }

                continue;
            }

            $style = $element->getAttribute('style');
            $cellSpans = [];
            $safeLink = null;
            if (strtolower($element->tagName) === 'a') {
                $href = trim($element->getAttribute('href'));
                $scheme = parse_url($href, PHP_URL_SCHEME);
                if (is_string($href) && in_array($scheme, ['http', 'https', 'mailto'], true)) {
                    $safeLink = $href;
                }
            }
            $markerStyles = [
                'marker-yellow' => 'background-color:#ffff00',
                'marker-green' => 'background-color:#00ff00',
                'marker-pink' => 'background-color:#ff00ff',
                'marker-blue' => 'background-color:#00ffff',
                'pen-red' => 'color:#ff0000',
                'pen-green' => 'color:#00ff00',
            ];
            foreach (preg_split('/\s+/', trim($element->getAttribute('class'))) ?: [] as $className) {
                if (isset($markerStyles[$className])) {
                    $style = trim($style.';'.$markerStyles[$className], ';');
                }
            }
            if (in_array(strtolower($element->tagName), ['td', 'th'], true)) {
                foreach (['colspan', 'rowspan'] as $attribute) {
                    $value = $element->getAttribute($attribute);
                    if (ctype_digit($value) && (int) $value <= 20) {
                        $cellSpans[$attribute] = $value;
                    }
                }
            }
            foreach (iterator_to_array($element->attributes) as $attribute) {
                $element->removeAttributeNode($attribute);
            }
            $safeStyle = self::sanitizeStyle($style);
            if ($safeStyle !== '') {
                $element->setAttribute('style', $safeStyle);
            }
            if ($safeLink !== null) {
                $element->setAttribute('href', $safeLink);
            }
            foreach ($cellSpans as $attribute => $value) {
                $element->setAttribute($attribute, $value);
            }
        }

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return $output;
    }

    private static function sanitizeStyle(string $style): string
    {
        $safeStyles = [];
        $colorPattern = '(?:#[0-9a-f]{3,8}|rgb\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*\)|hsl\(\s*\d{1,3}\s*,\s*\d{1,3}%\s*,\s*\d{1,3}%\s*\))';
        $allowedValues = [
            'text-align' => '/^(left|center|right|justify)$/i',
            'font-size' => '/^\d{1,2}(\.\d{1,2})?(pt|px|em|%)$/i',
            'font-family' => '/^("[A-Za-z ]+"|[A-Za-z -]+)(,\s*("[A-Za-z ]+"|[A-Za-z -]+))*$/i',
            'font-weight' => '/^(normal|bold|[1-9]00)$/i',
            'font-style' => '/^(normal|italic)$/i',
            'text-decoration' => '/^(none|underline|line-through)$/i',
            'color' => '/^'.$colorPattern.'$/i',
            'background-color' => '/^'.$colorPattern.'$/i',
        ];

        foreach (explode(';', $style) as $declaration) {
            if (! str_contains($declaration, ':')) {
                continue;
            }

            [$property, $value] = array_map('trim', explode(':', $declaration, 2));
            if (isset($allowedValues[$property]) && preg_match($allowedValues[$property], $value)) {
                $safeStyles[] = $property.':'.$value;
            }
        }

        return implode(';', $safeStyles);
    }
}
