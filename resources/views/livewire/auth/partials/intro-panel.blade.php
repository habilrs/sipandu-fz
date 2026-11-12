<aside class="auth-intro-panel" aria-label="Informasi layanan {{ $systemSettings->app_name }}">
    <a href="{{ route('home') }}" class="auth-panel-brand">
        <img src="{{ $systemSettings->logoUrl() }}" alt="Logo {{ $systemSettings->app_name }}">
        <span>{{ $systemSettings->app_name }}</span>
    </a>

    <div class="auth-intro-copy">
        <span class="auth-eyebrow auth-eyebrow-light">DPMPTSP KABUPATEN SOLOK SELATAN</span>
        <h2>Perizinan daerah, lebih mudah diurus.</h2>
        <p>Gunakan {{ $systemSettings->app_name }} untuk mengajukan izin dan mengikuti prosesnya secara online.</p>
    </div>

    <ol class="auth-steps-grid" aria-label="Tahapan layanan perizinan">
        <li>
            <span class="auth-step-number">01</span>
            <strong>Buat akun</strong>
            <span>Daftar sebagai pemohon {{ $systemSettings->app_name }}.</span>
        </li>
        <li>
            <span class="auth-step-number">02</span>
            <strong>Ajukan izin</strong>
            <span>Lengkapi data dan dokumen persyaratan.</span>
        </li>
        <li>
            <span class="auth-step-number">03</span>
            <strong>Pantau proses</strong>
            <span>Lihat perkembangan permohonan di akun Anda.</span>
        </li>
    </ol>

    <span class="auth-panel-footer">Pelayanan Perizinan Terpadu Satu Pintu</span>
</aside>
