<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Permohonan Izin {{ $systemSettings->app_name }}</title>
    <style>
        * { box-sizing: border-box; }
        @page { size: A4 landscape; margin: 13mm 11mm 19mm; }
        body { margin: 0; color: #17231d; font: 9px 'DejaVu Sans', Arial, sans-serif; }
        .watermark { position: fixed; top: 19%; left: 38%; width: 6.2cm; opacity: .055; z-index: -1; }
        .watermark img { display: block; width: 100%; height: auto; }
        .letterhead { width: 100%; margin-bottom: 13px; border-collapse: collapse; border-bottom: 3px double #17231d; }
        .letterhead td { padding: 0 0 8px; border: 0; vertical-align: middle; }
        .letterhead .logo-cell { width: 14%; text-align: center; }
        .letterhead .logo-cell img { width: 1.55cm; height: auto; }
        .letterhead .agency-cell { text-align: center; }
        .agency-title { margin: 0 0 3px; font-size: 13px; font-weight: bold; letter-spacing: .25px; }
        .agency-name { margin: 0 0 3px; font-size: 11px; font-weight: bold; }
        .agency-subtitle { margin: 0; color: #52645a; font-size: 8px; }
        .report-heading { width: 100%; margin: 0 0 10px; border-collapse: collapse; }
        .report-heading td { padding: 0; border: 0; vertical-align: top; }
        .report-heading .report-meta { width: 26%; text-align: right; color: #52645a; }
        h1 { margin: 0 0 4px; color: #072f1f; font-size: 15px; }
        p { margin: 0 0 3px; color: #52645a; }
        .filter-line { margin-top: 3px; font-size: 8px; }
        .report-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .report-table th, .report-table td { padding: 5px 5px; border: 1px solid #d1dcd5; text-align: left; vertical-align: top; overflow-wrap: anywhere; }
        .report-table th { background: #073b2a; color: #fff; font-size: 8px; font-weight: bold; }
        .report-table td { background: rgba(255,255,255,.88); font-size: 8px; }
        .report-table tbody tr:nth-child(even) td { background: #f3f6f4; }
        .report-table tr { page-break-inside: avoid; }
        .report-footer { position: fixed; right: 0; bottom: -11mm; left: 0; padding-top: 5px; border-top: 1px solid #cbd5cf; color: #66766d; font-size: 7px; }
        .page-number { float: right; }
        .page-number:after { content: counter(page); }
    </style>
</head>
<body>
    <div class="watermark"><img src="{{ $logoDataUri }}" alt=""></div>

    <table class="letterhead">
        <tr>
            <td class="logo-cell"><img src="{{ $logoDataUri }}" alt="Lambang Kabupaten Solok Selatan"></td>
            <td class="agency-cell">
                <h2 class="agency-title">PEMERINTAH KABUPATEN SOLOK SELATAN</h2>
                <h3 class="agency-name">DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU</h3>
                <p class="agency-subtitle">Sistem Informasi Perizinan Terpadu ({{ $systemSettings->app_name }})</p>
            </td>
        </tr>
    </table>

    <table class="report-heading">
        <tr>
            <td>
            <h1>Rekap Permohonan Izin {{ $systemSettings->app_name }}</h1>
            <p>Periode: {{ $periodLabel }}</p>
            </td>
            <td class="report-meta">
                <p>Waktu ekspor</p>
                <strong>{{ $generatedAt->format('d/m/Y H:i') }}</strong>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="filter-line">
            @if ($filters['search'] !== '')
                Pencarian: {{ $filters['search'] }}
            @endif
            @if ($filters['status'] !== '')
                &nbsp;&nbsp;Status: {{ $filters['status'] }}
            @endif
            </td>
        </tr>
    </table>

    <table class="report-table">
        <thead>
            <tr>
                @foreach (['No. Registrasi', 'Tanggal Pengajuan', 'Pemohon', 'Nama Usaha', 'Jenis Izin', 'OPD Teknis', 'Status', 'Tanggal Selesai'] as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $value)
                        <td>{{ $value }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="8">Tidak ada permohonan yang sesuai dengan filter.</td></tr>
            @endforelse
        </tbody>
    </table>

    <footer class="report-footer">
        DPMPTSP Kabupaten Solok Selatan · {{ $systemSettings->app_name }}
        <span class="page-number">Halaman </span>
    </footer>
</body>
</html>
