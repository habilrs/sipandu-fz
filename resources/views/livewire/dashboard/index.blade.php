{{-- ===================== STYLE (self-contained, prefix db-) ===================== --}}
<style>
    .db-wrap { --p:#0F2A4A; --p2:#163B63; --ac:#1D63DC; --ac2:#0D9488; --tx:#1E293B; --mu:#64748B; --bd:#E2E8F0; --bg:#F8FAFC; --r:18px;
        font-family:'Manrope',system-ui,sans-serif; color:var(--tx); }

    /* HERO */
    .db-hero { position:relative; overflow:hidden; border-radius:24px; padding:2rem 2.2rem; color:#fff;
        background:linear-gradient(135deg,var(--p) 0%,var(--p2) 60%,#1D63DC 100%); box-shadow:0 20px 44px rgba(15,42,74,.18); }
    .db-hero::before { content:''; position:absolute; width:340px; height:340px; border-radius:50%;
        background:radial-gradient(circle,rgba(163,230,53,.22),transparent 70%); top:-120px; right:-60px; }
    .db-hero::after { content:''; position:absolute; width:240px; height:240px; border-radius:50%;
        border:1.5px dashed rgba(255,255,255,.14); bottom:-120px; left:30%; }
    .db-hero-in { position:relative; z-index:2; display:flex; justify-content:space-between; align-items:flex-start; gap:1.5rem; flex-wrap:wrap; }
    .db-hero h1 { font-size:1.55rem; font-weight:800; margin:0 0 .35rem; }
    .db-hero h1 .name { color:var(--ac2); }
    .db-hero p { margin:0; color:rgba(255,255,255,.8); font-size:.92rem; max-width:560px; line-height:1.6; }
    .db-hero-role { display:inline-flex; align-items:center; gap:.4rem; font-size:.72rem; font-weight:800; letter-spacing:.06em; text-transform:uppercase;
        background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.22); padding:.35rem .85rem; border-radius:999px; margin-bottom:.9rem; }
    .db-hero-role i { color:var(--ac2); }
    .db-hero-btns { display:flex; gap:.7rem; flex-wrap:wrap; }
    .db-hbtn { display:inline-flex; align-items:center; gap:.5rem; padding:.7rem 1.3rem; border-radius:13px; font-weight:700; font-size:.88rem; text-decoration:none; transition:.25s; }
    .db-hbtn-primary { background:var(--ac); color:#fff; box-shadow:0 8px 20px rgba(29,99,220,.28); }
    .db-hbtn-primary:hover { transform:translateY(-2px); background:#1D63DC; color:#fff; }
    .db-hbtn-ghost { background:rgba(255,255,255,.1); color:#fff; border:1.5px solid rgba(255,255,255,.3); }
    .db-hbtn-ghost:hover { background:rgba(255,255,255,.2); color:#fff; transform:translateY(-2px); }

    /* STAT CARDS */
    .db-stats { display:grid; grid-template-columns:repeat(4,1fr); gap:1.2rem; margin-top:1.4rem; }
    .db-stat { background:#fff; border:1px solid var(--bd); border-radius:var(--r); padding:1.4rem 1.5rem; transition:.3s; position:relative; overflow:hidden; }
    .db-stat::after { content:''; position:absolute; top:0; right:0; width:90px; height:90px; border-radius:50%; transform:translate(30%,-30%); opacity:.1; }
    .db-stat:hover { transform:translateY(-5px); box-shadow:0 18px 40px rgba(15,42,74,.1); }
    .db-stat .ic { width:46px; height:46px; border-radius:13px; display:grid; place-items:center; font-size:1.3rem; margin-bottom:1rem; }
    .db-stat .num { font-size:1.9rem; font-weight:800; color:var(--p); line-height:1; letter-spacing:-.02em; }
    .db-stat .lbl { font-size:.8rem; font-weight:700; color:var(--tx); margin-top:.45rem; }
    .db-stat .sub { font-size:.74rem; color:var(--mu); margin-top:.2rem; }
    .db-stat.s1 .ic{background:#EFF6FF;color:#1D63DC} .db-stat.s1::after{background:#1D63DC}
    .db-stat.s2 .ic{background:#FFFBEB;color:#F59E0B} .db-stat.s2::after{background:#F59E0B}
    .db-stat.s3 .ic{background:#CCFBF1;color:#0D9488} .db-stat.s3::after{background:#0D9488}
    .db-stat.s4 .ic{background:#dcfce7;color:#16a34a} .db-stat.s4::after{background:#16a34a}

    /* MAIN GRID */
    .db-grid { display:grid; grid-template-columns:1.85fr 1fr; gap:1.2rem; margin-top:1.4rem; }
    .db-card { background:#fff; border:1px solid var(--bd); border-radius:var(--r); overflow:hidden; }
    .db-card-head { display:flex; justify-content:space-between; align-items:center; gap:1rem; padding:1.3rem 1.5rem; border-bottom:1px solid var(--bd); flex-wrap:wrap; }
    .db-card-head h2 { font-size:1.05rem; font-weight:800; color:var(--p); margin:0 0 .2rem; }
    .db-card-head p { font-size:.8rem; color:var(--mu); margin:0; }
    .db-link { font-size:.82rem; font-weight:700; color:var(--p); text-decoration:none; display:inline-flex; align-items:center; gap:.3rem; }
    .db-link:hover { color:var(--ac); }

    /* TABLE */
    .db-table { width:100%; border-collapse:collapse; }
    .db-table thead th { font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.05em; color:var(--mu);
        padding:.9rem 1.5rem; background:#F8FAFC; border-bottom:1px solid var(--bd); text-align:left; white-space:nowrap; }
    .db-table tbody td { padding:1rem 1.5rem; font-size:.88rem; border-bottom:1px solid #E2E8F0; vertical-align:middle; }
    .db-table tbody tr:last-child td { border-bottom:0; }
    .db-table tbody tr { transition:background .2s; }
    .db-table tbody tr:hover { background:#F8FAFC; }
    .db-reg { font-weight:800; color:var(--p); font-size:.82rem; }
    .db-user { display:flex; align-items:center; gap:.7rem; }
    .db-avatar { width:34px; height:34px; border-radius:50%; background:linear-gradient(135deg,var(--ac),var(--ac2)); color:#fff;
        display:grid; place-items:center; font-size:.78rem; font-weight:800; flex:0 0 34px; }
    .db-user .nm { font-weight:700; color:var(--tx); font-size:.85rem; }
    .db-user .us { font-size:.75rem; color:var(--mu); }
    .db-date { color:var(--mu); font-size:.82rem; white-space:nowrap; }
    .db-empty { text-align:center; padding:3rem 1rem; color:var(--mu); }
    .db-empty i { font-size:2.4rem; display:block; margin-bottom:.6rem; opacity:.4; }

    /* BADGE STATUS */
    .db-badge { display:inline-flex; align-items:center; gap:.4rem; padding:.32rem .8rem; border-radius:999px; font-size:.74rem; font-weight:800; white-space:nowrap; }
    .db-badge i { font-size:.55rem; }
    .st-terbit { background:#DCFCE7; color:#16A34A; }
    .st-verif { background:#FFFBEB; color:#F59E0B; }
    .st-survey { background:#CCFBF1; color:#0D9488; }
    .st-kabid { background:#EFF6FF; color:#1D63DC; }
    .st-kadis { background:#EFF6FF; color:#0F2A4A; }
    .st-revisi { background:#FEF2F2; color:#DC2626; }
    .st-tolak  { background:#FEF2F2; color:#DC2626; }
    .st-default{ background:#F1F5F9; color:#475569; }

    /* DONUT */
    .db-donut-body { padding:1.2rem 1.5rem 1.5rem; }
    .db-legend { display:grid; gap:.65rem; margin-top:.4rem; }
    .db-legend-row { display:flex; align-items:center; justify-content:space-between; gap:.6rem; font-size:.82rem; }
    .db-legend-row .l { display:flex; align-items:center; gap:.55rem; color:var(--tx); font-weight:600; }
    .db-legend-row .dot { width:10px; height:10px; border-radius:3px; flex:0 0 10px; }
    .db-legend-row .v { color:var(--mu); font-weight:700; }
    .db-legend-row .v small { color:#64748B; font-weight:600; }

    /* ADMIN GRID */
    .db-admin { display:grid; grid-template-columns:repeat(3,1fr); gap:1.2rem; margin-top:1.4rem; }
    .db-admin .db-stat .num { font-size:1.6rem; }

    /* RESPONSIVE */
    @media (max-width:1199px){ .db-stats{grid-template-columns:repeat(2,1fr);} .db-grid{grid-template-columns:1fr;} }
    @media (max-width:767px){ .db-stats{grid-template-columns:1fr 1fr;} .db-admin{grid-template-columns:1fr;}
        .db-hero{padding:1.5rem;} .db-hero-in{flex-direction:column;} }
    @media (max-width:575px){ .db-stats{grid-template-columns:1fr;} .db-table thead{display:none;}
        .db-table tbody td{display:block;border:0;padding:.5rem 1.5rem;} .db-table tbody tr{display:block;padding:1rem 0;border-bottom:1px solid var(--bd);} }

</style>

{{-- ===================== MARKUP ===================== --}}
@php
    // Helper mapping status -> kelas badge + warna dot donut
    $statusColor = function ($s) {
        return match($s) {
            'Izin Terbit','Terbit' => '#16A34A',
            'Survei Lapangan','Survey Lapangan' => '#0D9488',
            'Pengecekan Akhir' => '#1D63DC',
            'Approval Kabid' => '#1D63DC',
            'Menunggu Tanda Tangan Kepala Dinas' => '#0F2A4A',
            'Verifikasi Administrasi' => '#F59E0B',
            'Perlu Revisi Dokumen' => '#DC2626',
            'Ditolak' => '#DC2626',
            default => '#64748B',
        };
    };
    $badgeClass = function ($s) {
        return match($s) {
            'Izin Terbit','Terbit' => 'st-terbit',
            'Survei Lapangan','Survey Lapangan' => 'st-survey',
            'Pengecekan Akhir' => 'st-kabid',
            'Approval Kabid' => 'st-kabid',
            'Menunggu Tanda Tangan Kepala Dinas' => 'st-kadis',
            'Verifikasi Administrasi' => 'st-verif',
            'Perlu Revisi Dokumen' => 'st-revisi',
            'Ditolak' => 'st-tolak',
            default => 'st-default',
        };
    };
    $initials = function ($name) {
        $n = trim($name ?? '?');
        $p = preg_split('/\s+/', $n);
        return strtoupper(substr($p[0] ?? '?',0,1) . (isset($p[1]) ? substr($p[1],0,1) : ''));
    };
    $donutLabels = $statusBreakdown->map(fn($s) => $s->status)->values();
    $donutSeries = $statusBreakdown->map(fn($s) => (int) $s->total)->values();
    $donutColors = $statusBreakdown->map(fn($s) => $statusColor($s->status))->values();
@endphp

<div class="db-wrap">

    {{-- ===== HERO ===== --}}
    <div class="db-hero">
        <div class="db-hero-in">
            <div>
                <span class="db-hero-role">
                    <i class="bi bi-person-badge-fill"></i>
                    {{ $roleName }}
                </span>
                <h1>Overview <span class="name">{{ $user->name }}</span></h1>
                <p>{{ $isPemohon ? 'Ringkasan status permohonan izin Anda.' : 'Ringkasan permohonan izin yang tercatat di '.$systemSettings->app_name.'.' }}</p>
            </div>
            <div class="db-hero-btns">
                @if ($isPemohon)
                    <a href="{{ route('permohonan.create') }}" class="db-hbtn db-hbtn-primary">
                        <i class="bi bi-file-earmark-plus"></i> Ajukan Izin Baru
                    </a>
                    <a href="{{ route('permohonan.index') }}" class="db-hbtn db-hbtn-ghost">
                        <i class="bi bi-folder2-open"></i> Riwayat Permohonan
                    </a>
                @else
                    <a href="{{ route('permohonan.index') }}" class="db-hbtn db-hbtn-primary">
                        <i class="bi bi-folder2-open"></i> Lihat Permohonan
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- ===== STAT CARDS ===== --}}
    <div class="db-stats">
        <div class="db-stat s1">
            <div class="ic"><i class="bi bi-folder-check"></i></div>
            <div class="num">{{ number_format($totalPermohonan, 0, ',', '.') }}</div>
            <div class="lbl">Total Permohonan</div>
            <div class="sub">Semua yang tercatat</div>
        </div>
        <div class="db-stat s2">
            <div class="ic"><i class="bi bi-hourglass-split"></i></div>
            <div class="num">{{ number_format($menungguVerifikasi, 0, ',', '.') }}</div>
            <div class="lbl">Menunggu Verifikasi</div>
            <div class="sub">Diajukan / diperiksa</div>
        </div>
        <div class="db-stat s3">
            <div class="ic"><i class="bi bi-geo-alt"></i></div>
            <div class="num">{{ number_format($dalamSurvey, 0, ',', '.') }}</div>
            <div class="lbl">Survei Lapangan</div>
            <div class="sub">Pada tahap survei</div>
        </div>
        <div class="db-stat s4">
            <div class="ic"><i class="bi bi-patch-check"></i></div>
            <div class="num">{{ number_format($izinTerbit, 0, ',', '.') }}</div>
            <div class="lbl">Izin Terbit</div>
            <div class="sub">Telah diterbitkan</div>
        </div>
    </div>

    {{-- ===== MAIN GRID: TABLE + DONUT ===== --}}
    <div class="db-grid">

        {{-- Permohonan Terbaru --}}
        <div class="db-card">
            <div class="db-card-head">
                <div>
                    <h2>Permohonan Terbaru</h2>
                    <p>{{ $isPemohon ? 'Enam pengajuan terakhir milik Anda.' : 'Enam permohonan terakhir dari data sistem.' }}</p>
                </div>
                <a href="{{ route('permohonan.index') }}" class="db-link">Lihat semua <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="db-table">
                    <thead>
                        <tr>
                            <th>No. Registrasi</th>
                            <th>{{ $isPemohon ? 'Usaha' : 'Pemohon / Usaha' }}</th>
                            <th>Jenis Izin</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPermohonan as $permohonan)
                            <tr wire:key="dashboard-permohonan-{{ $permohonan->id }}">
                                <td class="db-reg">{{ $permohonan->no_registrasi }}</td>
                                <td>
                                    <div class="db-user">
                                        <span class="db-avatar">{{ $initials($permohonan->user?->name ?? $permohonan->nama_usaha) }}</span>
                                        <div>
                                            @unless ($isPemohon)
                                                <div class="nm">{{ $permohonan->user?->name ?? 'Pengguna dihapus' }}</div>
                                            @endunless
                                            <div class="us">{{ $permohonan->nama_usaha }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $permohonan->jenisIzin?->nama ?? 'Jenis izin dihapus' }}</td>
                                <td>
                                    <span class="db-badge {{ $badgeClass($permohonan->status) }}">
                                        <i class="bi bi-circle-fill"></i>{{ $permohonan->status }}
                                    </span>
                                </td>
                                <td class="db-date">{{ ($permohonan->tanggal_pengajuan ?? $permohonan->created_at)?->format('d/m/Y') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="db-empty">
                                    <i class="bi bi-inbox"></i>
                                    Belum ada permohonan izin.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Sebaran Status (Donut) --}}
        <div class="db-card">
            <div class="db-card-head">
                <div>
                    <h2>Sebaran Status</h2>
                    <p>Jumlah permohonan per status.</p>
                </div>
            </div>
            <div class="db-donut-body">
                @if ($statusBreakdown->isEmpty())
                    <p class="text-center text-muted py-4 mb-0">Belum ada data status permohonan.</p>
                @else
                    <div id="dbStatusChart" wire:ignore style="min-height:240px;"></div>
                    <div class="db-legend">
                        @foreach ($statusBreakdown as $status)
                            @php $pct = $totalPermohonan > 0 ? round(($status->total / $totalPermohonan) * 100) : 0; @endphp
                            <div class="db-legend-row">
                                <span class="l"><span class="dot" style="background:{{ $statusColor($status->status) }};"></span>{{ $status->status }}</span>
                                <span class="v">{{ number_format($status->total, 0, ',', '.') }} <small>({{ $pct }}%)</small></span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ===== ADMIN / OPD EXTRA ===== --}}
    @unless ($isPemohon)
        <div class="db-admin">
            <div class="db-stat s1">
                <div class="ic"><i class="bi bi-file-earmark-medical"></i></div>
                <div class="num">{{ number_format($totalJenisIzin, 0, ',', '.') }}</div>
                <div class="lbl">Jenis Izin</div>
                <div class="sub">{{ $isOpd ? 'Dikelola OPD Anda' : 'Terdaftar di '.$systemSettings->app_name }}</div>
            </div>
            @if ($totalOpd !== null)
                <div class="db-stat s3">
                    <div class="ic"><i class="bi bi-buildings"></i></div>
                    <div class="num">{{ number_format($totalOpd, 0, ',', '.') }}</div>
                    <div class="lbl">OPD</div>
                    <div class="sub">Organisasi perangkat daerah</div>
                </div>
                <div class="db-stat s4">
                    <div class="ic"><i class="bi bi-people"></i></div>
                    <div class="num">{{ number_format($totalUsers, 0, ',', '.') }}</div>
                    <div class="lbl">Pengguna</div>
                    <div class="sub">Akun terdaftar</div>
                </div>
            @endif
        </div>
    @endunless

</div>

{{-- ===================== APEXCHARTS INIT ===================== --}}
@if ($statusBreakdown->isNotEmpty())
<script>
(function () {
    function initDbChart() {
        if (!window.ApexCharts) { setTimeout(initDbChart, 120); return; }
        const el = document.getElementById('dbStatusChart');
        if (!el) return;
        el.innerHTML = '';
        const chart = new ApexCharts(el, {
            chart: { type: 'donut', height: 240, fontFamily: 'Manrope, sans-serif', toolbar: { show: false } },
            series: @json($donutSeries),
            labels: @json($donutLabels),
            colors: @json($donutColors),
            stroke: { width: 0 },
            dataLabels: { enabled: false },
            legend: { show: false },
            plotOptions: {
                pie: {
                    donut: {
                        size: '72%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'TOTAL',
                                fontSize: '13px',
                                fontWeight: 800,
                                color: '#64748B',
                                formatter: function () { return {{ $totalPermohonan }}; }
                            },
                            value: { fontSize: '22px', fontWeight: 800, color: '#0F2A4A', offsetY: -6 }
                        }
                    }
                }
            },
            tooltip: { y: { formatter: function (v) { return v + ' permohonan'; } } },
            responsive: [{ breakpoint: 480, options: { chart: { height: 200 } } }]
        });
        chart.render();
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDbChart);
    } else {
        initDbChart();
    }
})();
</script>
@endif