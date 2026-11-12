<div class="landing-page">
    <!-- ==========================================
         START: Top Modern Glass Navbar
         ========================================== -->
    <header class="landing-navbar-wrapper" id="landing-navbar">
        <div class="container">
            <div class="landing-nav-container">
                <!-- Brand Logo & Identity -->
                <a href="#hero" class="landing-brand">
                    <div class="landing-brand-emblem">
                        <img src="{{ $systemSettings->logoUrl() }}" alt="Logo {{ $systemSettings->app_name }}">
                    </div>
                    <div class="landing-brand-text">
                        <span class="landing-brand-title">{{ $systemSettings->app_name }}</span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <ul class="landing-nav-links d-none d-lg-flex">
                    <li><a href="#hero" class="landing-nav-link">Beranda</a></li>
                    <li><a href="#alur-layanan" class="landing-nav-link">Alur Layanan</a></li>
                    <li><a href="#direktori-opd" class="landing-nav-link">OPD</a></li>
                    <li><a href="#faq" class="landing-nav-link">FAQ</a></li>
                </ul>

                <!-- Auth / Action Buttons -->
                <div class="landing-nav-actions">
                    @auth
                        <a href="{{ auth()->user()->isPemohon() ? route('permohonan.create') : route('dashboard') }}" class="btn-nav-primary d-none d-sm-inline-flex">
                            <i class="{{ auth()->user()->isPemohon() ? 'bi bi-file-earmark-plus' : 'bi bi-grid-fill' }}"></i>
                            <span>{{ auth()->user()->isPemohon() ? 'Ajukan Izin' : 'Dashboard' }}</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-nav-primary d-none d-sm-inline-flex">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>Ajukan Izin</span>
                        </a>
                    @endauth

                    <!-- Mobile Menu Offcanvas Trigger -->
                    <button class="btn btn-outline-light border-0 d-lg-none fs-4 p-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="Menu">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25 py-3">
            <h5 class="offcanvas-title d-flex align-items-center gap-2" id="mobileMenuLabel">
                <img src="{{ $systemSettings->logoUrl() }}" alt="" width="30" height="32">
                <span class="fw-bold">{{ $systemSettings->app_name }} Solok Selatan</span>
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <ul class="nav flex-column gap-2">
                <li class="nav-item"><a href="#hero" class="nav-link text-white py-2" data-bs-dismiss="offcanvas"><i class="bi bi-house me-2"></i> Beranda</a></li>
                <li class="nav-item"><a href="#tracking-section" class="nav-link text-white py-2" data-bs-dismiss="offcanvas"><i class="bi bi-search me-2"></i> Lacak Status Permohonan</a></li>
                <li class="nav-item"><a href="#alur-layanan" class="nav-link text-white py-2" data-bs-dismiss="offcanvas"><i class="bi bi-diagram-3 me-2"></i> Alur Layanan</a></li>
                <li class="nav-item"><a href="#keunggulan" class="nav-link text-white py-2" data-bs-dismiss="offcanvas"><i class="bi bi-shield-check me-2"></i> Keunggulan Layanan</a></li>
                <li class="nav-item"><a href="#direktori-opd" class="nav-link text-white py-2" data-bs-dismiss="offcanvas"><i class="bi bi-building me-2"></i> Direktori OPD Teknis</a></li>
                <li class="nav-item"><a href="#faq" class="nav-link text-white py-2" data-bs-dismiss="offcanvas"><i class="bi bi-question-circle me-2"></i> Tanya Jawab (FAQ)</a></li>
            </ul>

            <div class="pt-4 border-top border-secondary border-opacity-25 d-grid gap-2">
                @auth
                    <a href="{{ auth()->user()->isPemohon() ? route('permohonan.index') : route('dashboard') }}" class="btn btn-success py-2 fw-bold">
                        <i class="bi bi-grid-fill me-2"></i> Menuju Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk ke Akun
                    </a>
                @endauth
            </div>
        </div>
    </div>
    <!-- END: Top Modern Glass Navbar -->


    <!-- ==========================================
         START: Hero Section
         ========================================== -->
    <section class="landing-hero-section" id="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <!-- Left Hero Column -->
                <div class="col-lg-7">
                    <!-- Main Headline -->
                    <h1 class="landing-hero-title">
                        Perizinan Solok Selatan, <span class="highlight-lime">lebih mudah</span> dari satu portal
                    </h1>

                    <!-- Hero Subtitle -->
                    <p class="landing-hero-lead">
                        Ajukan izin, unggah persyaratan, dan pantau prosesnya secara online melalui {{ $systemSettings->app_name }} DPMPTSP Kabupaten Solok Selatan.
                    </p>

                    <!-- Hero Action Buttons -->
                    <div class="landing-hero-btns">
                        @auth
                            <a href="{{ auth()->user()->isPemohon() ? route('permohonan.create') : route('dashboard') }}" class="btn-hero-primary">
                                <span>{{ auth()->user()->isPemohon() ? 'Ajukan Permohonan Baru' : 'Buka Dashboard '.$systemSettings->app_name }}</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-hero-primary">
                                <span>Mulai Ajukan Izin Sekarang</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        @endauth
                        <a href="#tracking-section" class="btn-hero-secondary">
                            <i class="bi bi-search"></i>
                            <span>Lacak Permohonan</span>
                        </a>
                    </div>

                    <!-- Key Trust Indicators -->
                    <div class="landing-hero-highlights">
                        <div class="landing-highlight-item">
                            <i class="bi bi-file-earmark-check-fill"></i>
                            <span>Penerbitan SK Izin Resmi</span>
                        </div>
                        <div class="landing-highlight-item">
                            <i class="bi bi-buildings-fill"></i>
                            <span>{{ number_format($totalOpd, 0, ',', '.') }} OPD Teknis Terhubung</span>
                        </div>
                    </div>
                </div>

                <!-- Right Hero Column (Visual Card & Floating Badges) -->
                <div class="col-lg-5">
                    <div class="landing-hero-visual">
                        <div class="landing-hero-main-card">
                            <div class="hero-card-header">
                                <div class="hero-card-title">
                                    <span class="hero-card-emblem"><img src="{{ $systemSettings->logoUrl() }}" alt=""></span>
                                    <span>Pelayanan Perizinan Terpadu</span>
                                </div>
                                <span class="hero-card-status"><i class="bi bi-circle-fill"></i> Portal resmi</span>
                            </div>
                            <div class="hero-card-overview">
                                <div class="hero-card-copy">
                                    <span class="hero-card-kicker">{{ $systemSettings->app_name }} · DPMPTSP</span>
                                    <strong>Semua proses izin, dalam satu alur.</strong>
                                    <span>Mulai dari pengajuan hingga surat keputusan terbit.</span>
                                </div>
                                <div class="hero-card-metric">
                                    <strong>{{ number_format($totalJenisIzin, 0, ',', '.') }}</strong>
                                    <span>jenis layanan</span>
                                </div>
                            </div>
                            <div class="hero-card-flow" aria-label="Alur permohonan: ajukan, verifikasi, rekomendasi, dan izin terbit">
                                <div><span><i class="bi bi-file-earmark-plus"></i></span><small>Ajukan</small></div>
                                <i class="bi bi-arrow-right flow-arrow"></i>
                                <div><span><i class="bi bi-check2-square"></i></span><small>Verifikasi</small></div>
                                <i class="bi bi-arrow-right flow-arrow"></i>
                                <div><span><i class="bi bi-buildings"></i></span><small>OPD</small></div>
                                <i class="bi bi-arrow-right flow-arrow"></i>
                                <div><span><i class="bi bi-patch-check"></i></span><small>Izin terbit</small></div>
                            </div>
                            <div class="hero-card-footer">
                                <span><i class="bi bi-file-earmark-check"></i> SK Izin Sah & Terverifikasi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END: Hero Section -->


    <!-- ==========================================
         START: Realtime Statistics Section
         ========================================== -->
    <section class="landing-stats-section">
        <div class="container">
            <div class="landing-stats-grid">
                <!-- Stat 1: Total Permohonan -->
                <div class="landing-stat-card">
                    <div class="stat-icon-wrap">
                        <i class="bi bi-folder-check"></i>
                    </div>
                    <div>
                        <div class="stat-number">{{ number_format($totalPermohonan, 0, ',', '.') }}</div>
                        <div class="stat-label">Permohonan Terdaftar</div>
                    </div>
                </div>

                <!-- Stat 2: Izin Terbit -->
                <div class="landing-stat-card">
                    <div class="stat-icon-wrap">
                        <i class="bi bi-patch-check"></i>
                    </div>
                    <div>
                        <div class="stat-number">{{ number_format($totalIzinTerbit, 0, ',', '.') }}</div>
                        <div class="stat-label">Izin Resmi Terbit</div>
                    </div>
                </div>

                <!-- Stat 3: OPD Terintegrasi -->
                <div class="landing-stat-card">
                    <div class="stat-icon-wrap">
                        <i class="bi bi-building-check"></i>
                    </div>
                    <div>
                        <div class="stat-number">{{ number_format($totalOpd, 0, ',', '.') }}</div>
                        <div class="stat-label">OPD Terdaftar</div>
                    </div>
                </div>

                <!-- Stat 4: Jenis Izin Aktif -->
                <div class="landing-stat-card">
                    <div class="stat-icon-wrap">
                        <i class="bi bi-file-earmark-medical"></i>
                    </div>
                    <div>
                        <div class="stat-number">{{ number_format($totalJenisIzin, 0, ',', '.') }}</div>
                        <div class="stat-label">Layanan Perizinan Online</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END: Realtime Statistics Section -->


    <!-- ==========================================
         START: Live Permit Tracking Section
         ========================================== -->
    <section class="landing-section" id="tracking-section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">
                    <i class="bi bi-compass"></i> Transparansi Publik
                </span>
                <h2 class="section-title">Lacak Status Permohonan Anda</h2>
                <p class="section-subtitle">
                    Ketahui posisi dan tahapan berkas izin Anda secara transparan kapan saja tanpa perlu datang ke kantor dinas.
                </p>
            </div>

            <!-- Tracking Input Box -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="landing-tracker-box">
                        <form wire:submit="trackPermohonan">
                            <div class="tracker-search-group">
                                <i class="bi bi-search text-muted me-2 fs-5"></i>
                                <input type="text"
                                       wire:model="trackingQuery"
                                       class="tracker-search-input"
                                       placeholder="Masukkan Nomor Registrasi (Contoh: REG-202610-0001)..."
                                       aria-label="Nomor Registrasi Permohonan">
                                <button type="submit" class="btn-tracker-submit" wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="trackPermohonan">
                                        <i class="bi bi-search me-1"></i> Lacak Sekarang
                                    </span>
                                    <span wire:loading wire:target="trackPermohonan">
                                        <span class="spinner-border spinner-border-sm me-1" role="status"></span> Mencari...
                                    </span>
                                </button>
                            </div>
                        </form>

                        <!-- Tracking Error Notice -->
                        @if($trackingError)
                            <div class="alert alert-warning mt-3 mb-0 rounded-3 d-flex align-items-center gap-3">
                                <i class="bi bi-exclamation-triangle-fill fs-4 text-warning"></i>
                                <div class="small">{{ $trackingError }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tracking Result Details (Display when found) -->
            @if($trackedPermohonan)
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="tracking-result-panel">
                            <!-- Header with Registration and Status -->
                            <div class="tracking-result-header">
                                <div>
                                    <div class="text-white-50 fs-xs text-uppercase fw-bold">Nomor Registrasi Permohonan</div>
                                    <div class="tracking-reg-number">{{ $trackedPermohonan['no_registrasi'] }}</div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    @php
                                        $statusClass = match($trackedPermohonan['status']) {
                                            'Izin Terbit', 'Terbit' => 'bg-success text-white',
                                            'Survei Lapangan', 'Survey Lapangan' => 'bg-info text-dark',
                                            'Pengecekan Akhir' => 'bg-primary text-white',
                                            'Approval Kabid' => 'bg-info text-dark',
                                            'Perlu Revisi Dokumen', 'Ditolak' => 'bg-danger text-white',
                                            default => 'bg-warning text-dark'
                                        };
                                    @endphp
                                    <span class="tracking-status-pill {{ $statusClass }}">
                                        <i class="bi bi-record-circle-fill"></i>
                                        <span>{{ $trackedPermohonan['status'] === 'Approval Kabid' ? 'Persetujuan Kepala Bidang' : $trackedPermohonan['status'] }}</span>
                                    </span>
                                    <button type="button" wire:click="resetTracking" class="btn btn-sm btn-outline-light rounded-pill px-3 ms-2" title="Tutup">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Permohonan Metadata Grid -->
                            <div class="p-4 border-bottom bg-light bg-opacity-50">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <span class="fs-xs text-muted text-uppercase fw-bold d-block">Nama Usaha / Kegiatan</span>
                                        <strong class="text-dark">{{ $trackedPermohonan['nama_usaha'] }}</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="fs-xs text-muted text-uppercase fw-bold d-block">Jenis Izin</span>
                                        <strong class="text-dark">{{ $trackedPermohonan['jenis_izin_nama'] }}</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="fs-xs text-muted text-uppercase fw-bold d-block">OPD Teknis Pembina</span>
                                        <strong class="text-dark">{{ $trackedPermohonan['opd_nama'] }}</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="fs-xs text-muted text-uppercase fw-bold d-block">Tanggal Pengajuan</span>
                                        <span class="text-dark">{{ $trackedPermohonan['tanggal_pengajuan'] }} WIB</span>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="fs-xs text-muted text-uppercase fw-bold d-block">Lokasi Usaha / Izin</span>
                                        <span class="text-dark text-truncate d-block">{{ $trackedPermohonan['lokasi_izin'] }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="fs-xs text-muted text-uppercase fw-bold d-block">Klasifikasi Workflow</span>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                            {{ $trackedPermohonan['klasifikasi'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Stepper Progression Visualizer -->
                            @php
                                $status = $trackedPermohonan['status'];
                                $isCompleted1 = true; // Diajukan
                                $isCompleted2 = in_array($status, ['Survei Lapangan', 'Survey Lapangan', 'Pengecekan Akhir', 'Approval Kabid', 'Menunggu Tanda Tangan Kepala Dinas', 'Izin Terbit', 'Terbit']);
                                $isCompleted3 = in_array($status, ['Pengecekan Akhir', 'Approval Kabid', 'Menunggu Tanda Tangan Kepala Dinas', 'Izin Terbit', 'Terbit']);
                                $isCompleted4 = in_array($status, ['Menunggu Tanda Tangan Kepala Dinas', 'Izin Terbit', 'Terbit']);
                                $isCompleted5 = in_array($status, ['Izin Terbit', 'Terbit']);

                                $stepProgress = 16;
                                if ($isCompleted2) $stepProgress = 32;
                                if ($isCompleted3) $stepProgress = 50;
                                if ($status === 'Approval Kabid') $stepProgress = 67;
                                if ($isCompleted4) $stepProgress = 83;
                                if ($isCompleted5) $stepProgress = 100;
                            @endphp

                            <div class="tracking-stepper">
                                <div class="stepper-progress-bar" style="width: {{ $stepProgress }}%;"></div>

                                <!-- Node 1 -->
                                <div class="stepper-node {{ $isCompleted1 ? 'completed' : '' }}">
                                    <div class="stepper-circle">
                                        <i class="bi bi-file-earmark-check-fill"></i>
                                    </div>
                                    <div class="stepper-label">1. Diajukan Pemohon</div>
                                </div>

                                <!-- Node 2 -->
                                <div class="stepper-node {{ $isCompleted2 ? 'completed' : ($status == 'Verifikasi Administrasi' ? 'active' : '') }}">
                                    <div class="stepper-circle">
                                        <i class="bi bi-person-check-fill"></i>
                                    </div>
                                    <div class="stepper-label">2. Verifikasi Berkas DPMPTSP</div>
                                </div>

                                <!-- Node 3 -->
                                <div class="stepper-node {{ $isCompleted3 ? 'completed' : (in_array($status, ['Survei Lapangan', 'Survey Lapangan']) ? 'active' : '') }}">
                                    <div class="stepper-circle">
                                        <i class="bi bi-geo-alt-fill"></i>
                                    </div>
                                    <div class="stepper-label">3. Survei & Rekomendasi Teknis OPD</div>
                                </div>

                                <!-- Node 4 -->
                                <div class="stepper-node {{ $isCompleted4 ? 'completed' : ($status === 'Approval Kabid' ? 'active' : '') }}">
                                    <div class="stepper-circle">
                                        <i class="bi bi-person-check-fill"></i>
                                    </div>
                                    <div class="stepper-label">4. Persetujuan Kepala Bidang</div>
                                </div>

                                <!-- Node 5 -->
                                <div class="stepper-node {{ $isCompleted5 ? 'completed' : ($status === 'Menunggu Tanda Tangan Kepala Dinas' ? 'active' : '') }}">
                                    <div class="stepper-circle">
                                        <i class="bi bi-pen-fill"></i>
                                    </div>
                                    <div class="stepper-label">5. TTD Kepala Dinas</div>
                                </div>

                                <!-- Node 6 -->
                                <div class="stepper-node {{ $isCompleted5 ? 'completed' : '' }}">
                                    <div class="stepper-circle">
                                        <i class="bi bi-patch-check-fill"></i>
                                    </div>
                                    <div class="stepper-label">6. Izin Terbit Resmi</div>
                                </div>
                            </div>

                            <!-- Audit Trail History List -->
                            <div class="p-4 border-top">
                                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                    <i class="bi bi-clock-history text-success"></i>
                                    <span>Riwayat Jejak Audit & Catatan Petugas</span>
                                </h6>
                                <div class="list-group list-group-flush rounded-3 border">
                                    @forelse($trackedPermohonan['riwayat'] as $history)
                                        <div class="list-group-item p-3">
                                            <div class="d-flex justify-content-between align-items-start mb-1">
                                                <span class="badge bg-success-subtle text-success-emphasis fw-bold">
                                                    {{ $history['status'] }}
                                                </span>
                                                <span class="fs-xs text-muted">
                                                    {{ $history['created_at'] }} WIB
                                                </span>
                                            </div>
                                            <p class="mb-0 text-secondary small">{{ $history['catatan'] }}</p>
                                        </div>
                                    @empty
                                        <div class="list-group-item p-3 text-muted text-center small">
                                            Belum ada catatan riwayat tambahan untuk berkas ini.
                                        </div>
                                    @endforelse
                                </div>

                                @if($isCompleted5)
                                    <div class="mt-4 p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <div class="d-flex align-items-center gap-2 text-success">
                                            <i class="bi bi-patch-check-fill fs-3"></i>
                                            <div>
                                                <div class="fw-bold">Dokumen Izin Resmi Telah Terbit!</div>
                                                <div class="small">Surat Keputusan Izin telah resmi ditandatangani oleh Kepala Dinas DPMPTSP.</div>
                                            </div>
                                        </div>
                                        @auth
                                            <a href="{{ route('permohonan.index') }}" class="btn btn-success btn-sm px-3 fw-bold">
                                                <i class="bi bi-cloud-arrow-down-fill me-1"></i> Buka & Unduh Izin
                                            </a>
                                        @else
                                            <a href="{{ route('login') }}" class="btn btn-success btn-sm px-3 fw-bold">
                                                <i class="bi bi-box-arrow-in-right me-1"></i> Login Untuk Mengunduh
                                            </a>
                                        @endauth
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
    <!-- END: Live Permit Tracking Section -->


    <section class="landing-section bg-white" id="alur-layanan">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">
                    <i class="bi bi-diagram-3-fill"></i> Prosedur Pelayanan
                </span>
                <h2 class="section-title">4 Langkah Mudah Pengurusan Izin</h2>
                <p class="section-subtitle">
                    Mengurus perizinan di Solok Selatan kini lebih sederhana, tanpa perlu antre di loket dan tanpa berkas kertas menumpuk.
                </p>
            </div>

            <div class="workflow-grid">
                <!-- Step 1 -->
                <div class="workflow-card">
                    <div class="workflow-step-num">01</div>
                    <div class="workflow-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <h3 class="workflow-title">Daftar Akun & Login</h3>
                    <p class="workflow-desc">
                        Pemohon membuat akun secara online dengan mengisi NIK KTP, nama lengkap, nomor WhatsApp, dan alamat email aktif.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="workflow-card">
                    <div class="workflow-step-num">02</div>
                    <div class="workflow-icon">
                        <i class="bi bi-cloud-arrow-up-fill"></i>
                    </div>
                    <h3 class="workflow-title">Pilih Izin & Unggah Berkas</h3>
                    <p class="workflow-desc">
                        Pilih jenis perizinan yang dibutuhkan, tandai titik koordinat lokasi di peta digital, lalu unggah dokumen persyaratan dalam format PDF/Gambar.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="workflow-card">
                    <div class="workflow-step-num">03</div>
                    <div class="workflow-icon">
                        <i class="bi bi-building-check"></i>
                    </div>
                    <h3 class="workflow-title">Verifikasi & Rekomendasi</h3>
                    <p class="workflow-desc">
                        Petugas DPMPTSP memeriksa administrasi. Jika diperlukan, tim teknis OPD melakukan survei lapangan dan menerbitkan surat rekomendasi teknis.
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="workflow-card">
                    <div class="workflow-step-num">04</div>
                    <div class="workflow-icon">
                        <i class="bi bi-file-earmark-check"></i>
                    </div>
                    <h3 class="workflow-title">Terbit SK Izin Resmi</h3>
                    <p class="workflow-desc">
                        Kepala Dinas menandatangani Surat Keputusan Izin. Pemohon menerima notifikasi dan dapat langsung mengunduh serta mencetak dokumen resmi.
                    </p>
                </div>
            </div>
        </div>
    </section>


    <!-- ==========================================
         START: Core Features & Values Section
         ========================================== -->
    <section class="landing-section landing-features-section" id="keunggulan">
        <div class="container">
            <div class="section-header">
                <span class="section-tag bg-white bg-opacity-10 text-white border border-white border-opacity-25">
                    <i class="bi bi-stars text-warning"></i> Keunggulan Layanan
                </span>
                <h2 class="section-title">Mengapa Memilih Portal {{ $systemSettings->app_name }}?</h2>
                <p class="section-subtitle">
                    Inovasi transformasi digital perizinan Pemerintah Kabupaten Solok Selatan untuk pelayanan publik yang cepat, akuntabel, dan bebas pungutan liar.
                </p>
            </div>

            <div class="features-grid">
                <!-- Feature 1 -->
                <div class="feature-box">
                    <div class="feature-icon-wrap">
                        <i class="bi bi-file-earmark-check-fill"></i>
                    </div>
                    <h3 class="feature-box-title">SK Izin Setelah Verifikasi</h3>
                    <p class="feature-box-desc">
                        Pemohon dapat mengunduh Surat Keputusan setelah Kepala Dinas membubuhkan tanda tangan dan menerbitkan izin.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-box">
                    <div class="feature-icon-wrap">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <h3 class="feature-box-title">Proses Perizinan Transparan</h3>
                    <p class="feature-box-desc">
                        Pantau tahapan verifikasi dan tindak lanjut permohonan secara online melalui akun SIPANDU.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-box">
                    <div class="feature-icon-wrap">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h3 class="feature-box-title">Integrasi Peta Geospasial</h3>
                    <p class="feature-box-desc">
                        Dilengkapi fitur pemetaan titik koordinat lokasi usaha & lokasi izin secara interaktif untuk mempermudah identifikasi tata ruang wilayah.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="feature-box">
                    <div class="feature-icon-wrap">
                        <i class="bi bi-buildings"></i>
                    </div>
                    <h3 class="feature-box-title">Kolaborasi Lintas OPD</h3>
                    <p class="feature-box-desc">
                        Kajian teknis dan penerbitan surat rekomendasi dilakukan secara online antar instansi tanpa pemohon harus bolak-balik antar kantor dinas.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="feature-box">
                    <div class="feature-icon-wrap">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                    <h3 class="feature-box-title">Pelacakan Realtime</h3>
                    <p class="feature-box-desc">
                        Pemohon dapat memantau setiap detik perkembangan permohonan melalui nomor registrasi dan melihat catatan perbaikan berkas secara jelas.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="feature-box">
                    <div class="feature-icon-wrap">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h3 class="feature-box-title">Helpdesk Responsif</h3>
                    <p class="feature-box-desc">
                        Layanan konsultasi dan pendampingan teknis via WhatsApp dan tatap muka di Kantor DPMPTSP Solok Selatan dengan petugas yang ramah dan siap membantu.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- END: Core Features & Values Section -->


    <section class="landing-section bg-white" id="direktori-opd">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">
                    <i class="bi bi-building"></i> Sinergi Pemerintahan
                </span>
                <h2 class="section-title">Direktori OPD Teknis Terintegrasi</h2>
                <p class="section-subtitle">
                    Dinas dan instansi Pemerintah Kabupaten Solok Selatan yang terhubung langsung dalam sistem rekomendasi perizinan {{ $systemSettings->app_name }}.
                </p>
            </div>

            <div class="opd-directory-grid">
                @forelse($opdList as $opd)
                    <div class="opd-card">
                        <div>
                            <div class="opd-icon-badge">
                                <i class="bi bi-bank2"></i>
                            </div>
                            <h3 class="opd-card-name">{{ $opd->nama }}</h3>
                            <span class="opd-card-alias">{{ $opd->singkatan ?? 'OPD' }}</span>
                        </div>
                        <div class="opd-card-contact border-top pt-3 mt-2">
                            <div class="opd-contact-item" title="{{ $opd->alamat }}">
                                <i class="bi bi-geo-alt text-success"></i>
                                <span>{{ Str::limit($opd->alamat ?? 'Komplek Perkantoran Solok Selatan', 30) }}</span>
                            </div>
                            <div class="opd-contact-item">
                                <i class="bi bi-telephone text-primary"></i>
                                <span>{{ $opd->telepon ?? $systemSettings->office_phone }}</span>
                            </div>
                            <div class="opd-contact-item" title="{{ $opd->email }}">
                                <i class="bi bi-envelope text-warning"></i>
                                <span>{{ $opd->email ?? 'opd@solselkab.go.id' }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">Data OPD Teknis sedang dimuat.</div>
                @endforelse
            </div>
        </div>
    </section>


    <section class="landing-section" id="faq">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">
                    <i class="bi bi-question-circle-fill"></i> Pusat Bantuan
                </span>
                <h2 class="section-title">Pertanyaan yang Sering Diajukan (FAQ)</h2>
                <p class="section-subtitle">
                    Temukan jawaban cepat untuk pertanyaan umum seputar prosedur perizinan online di Kabupaten Solok Selatan.
                </p>
            </div>

            <div class="faq-accordion-wrap">
                <div class="accordion" id="faqAccordion">
                    <!-- FAQ 1 -->
                    <div class="accordion-item landing-accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button landing-accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <i class="bi bi-question-circle text-success me-2"></i>
                                Bagaimana cara memantau proses perizinan melalui {{ $systemSettings->app_name }}?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                            <div class="accordion-body landing-accordion-body">
                                Masuk ke akun pemohon, buka menu <strong>Riwayat Permohonan</strong>, lalu pilih detail permohonan untuk melihat tahap pemeriksaan sampai izin diterbitkan. Status terbaru juga dapat dilihat dari dashboard akun Anda.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="accordion-item landing-accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button landing-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                <i class="bi bi-question-circle text-success me-2"></i>
                                Kapan SK izin bisa diunduh?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                            <div class="accordion-body landing-accordion-body">
                                Surat Keputusan diterbitkan setelah proses pemeriksaan selesai dan dibubuhi tanda tangan Kepala Dinas. Pemohon dapat mengunduh dokumen melalui akun {{ $systemSettings->app_name }}.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="accordion-item landing-accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button landing-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                <i class="bi bi-question-circle text-success me-2"></i>
                                Bagaimana jika berkas dokumen yang saya unggah dinyatakan belum lengkap?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                            <div class="accordion-body landing-accordion-body">
                                Permohonan Anda tidak akan langsung digugurkan. Petugas verifikator akan mengubah status menjadi <em>"Perlu Revisi Dokumen"</em> disertai catatan kekurangan yang spesifik. Anda dapat login dan mengunggah kembali dokumen perbaikan dengan mudah.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="accordion-item landing-accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button landing-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                <i class="bi bi-question-circle text-success me-2"></i>
                                Berapa lama estimasi waktu penerbitan izin?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                            <div class="accordion-body landing-accordion-body">
                                Estimasi penyelesaian mengikuti ketentuan pada setiap jenis izin dan dapat mencakup waktu pemeriksaan oleh OPD teknis. Perkiraan proses akan ditampilkan pada detail permohonan Anda.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="accordion-item landing-accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button landing-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                <i class="bi bi-question-circle text-success me-2"></i>
                                Apakah saya harus datang langsung ke kantor dinas untuk mengambil surat izin?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                            <div class="accordion-body landing-accordion-body">
                                <strong>Tidak perlu.</strong> Dokumen izin berbentuk PDF digital resmi yang dapat diunduh langsung dari akun pemohon dan dicetak secara mandiri kapan saja.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END: Informasi Layanan Section -->

    <!-- ==========================================
         START: Comprehensive Modern Footer
         ========================================== -->
    <footer class="landing-footer">
        <div class="container">
            <div class="row g-4 justify-content-between">
                <!-- Col 1: Brand & Office -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand-title">
                        <img src="{{ $systemSettings->logoUrl() }}" alt="Logo {{ $systemSettings->app_name }}">
                        <span>{{ strtoupper($systemSettings->app_name) }} SOLOK SELATAN</span>
                    </div>
                    <p class="footer-desc">
                        Sistem Informasi Perizinan Terpadu {{ $systemSettings->app_name }} DPMPTSP Kabupaten Solok Selatan. Pelayanan izin online transparan, akuntabel, dan terpadu resmi Pemerintah Kabupaten Solok Selatan.
                    </p>
                    <div class="d-flex align-items-center gap-3">
                        @foreach($systemSettings->social_links ?? [] as $socialLink)
                            @php
                                $socialIcon = match (strtolower($socialLink['platform'] ?? '')) {
                                    'facebook' => 'bi-facebook',
                                    'instagram' => 'bi-instagram',
                                    'youtube' => 'bi-youtube',
                                    'tiktok' => 'bi-tiktok',
                                    'whatsapp' => 'bi-whatsapp',
                                    'x' => 'bi-twitter-x',
                                    default => 'bi-globe',
                                };
                            @endphp
                            <a href="{{ $socialLink['url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm rounded-circle p-2" aria-label="{{ $socialLink['platform'] }}">
                                <i class="bi {{ $socialIcon }}" aria-hidden="true"></i>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Col 2: Navigasi Cepat -->
                <div class="col-lg-2 col-md-6">
                    <h3 class="footer-heading">Navigasi</h3>
                    <ul class="footer-links-list">
                        <li><a href="#hero" class="footer-link"><i class="bi bi-chevron-right"></i> Beranda</a></li>
                        <li><a href="#tracking-section" class="footer-link"><i class="bi bi-chevron-right"></i> Lacak Status</a></li>
                        <li><a href="#alur-layanan" class="footer-link"><i class="bi bi-chevron-right"></i> Alur Prosedur</a></li>
                        <li><a href="#direktori-opd" class="footer-link"><i class="bi bi-chevron-right"></i> Direktori OPD</a></li>
                    </ul>
                </div>

                <!-- Col 4: Kontak & Kantor -->
                <div class="col-lg-3 col-md-6">
                    <h3 class="footer-heading">Kantor DPMPTSP</h3>
                    <ul class="footer-links-list">
                        <li class="footer-link">
                            <i class="bi bi-geo-alt-fill text-warning"></i>
                            <span>{{ $systemSettings->office_location }}</span>
                        </li>
                        <li class="footer-link">
                            <i class="bi bi-telephone-fill text-success"></i>
                            <a class="text-white text-decoration-none" href="{{ $systemSettings->officePhoneHref() }}">{{ $systemSettings->office_phone }}</a>
                        </li>
                        <li class="footer-link">
                            <i class="bi bi-envelope-fill text-primary"></i>
                            <a class="text-white text-decoration-none" href="mailto:{{ $systemSettings->office_email }}">{{ $systemSettings->office_email }}</a>
                        </li>
                        <li class="footer-link">
                            <i class="bi bi-clock-fill text-info"></i>
                            <span>{{ $systemSettings->office_hours }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div>
                    &copy; {{ date('Y') }} <strong>{{ $systemSettings->app_name }} · DPMPTSP Kabupaten Solok Selatan</strong>. Hak Cipta Dilindungi Undang-Undang.
                </div>
                <div>
                    Pemerintah Kabupaten Solok Selatan &bull; SPBE Solok Selatan
                </div>
            </div>
            <div class="footer-wordmark" aria-hidden="true">{{ strtoupper($systemSettings->app_name) }}</div>
        </div>
    </footer>
    <!-- END: Comprehensive Modern Footer -->


    <!-- ==========================================
         START: Floating Action Buttons
         ========================================== -->
    <!-- WhatsApp Helpdesk Floating Button -->
    <a href="{{ $systemSettings->officePhoneHref() }}"
       class="floating-hotline-btn"
       aria-label="Telepon Kantor DPMPTSP"
       title="Telepon Kantor DPMPTSP">
        <i class="bi bi-telephone-fill"></i>
    </a>

    <!-- Back to Top Button -->
    <a href="#hero" class="floating-back-top" id="back-to-top" aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="bi bi-arrow-up"></i>
    </a>
</div>
