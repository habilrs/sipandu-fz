<!-- ==========================================
START: Footer Component
========================================== -->
<footer class="footer-custom">
    <div class="footer-left">
        <span class="footer-logo">
            <img src="{{ $systemSettings->logoUrl() }}" alt="Logo {{ $systemSettings->app_name }}">
            {{ $systemSettings->app_name }} DPMPTSP Kabupaten Solok Selatan
        </span>
        <span class="footer-separator">|</span>
        <span class="footer-copy">&copy; {{ now()->year }} {{ $systemSettings->app_name }} Kabupaten Solok Selatan</span>
    </div>
</footer>
<!-- ==========================================
END: Footer Component
========================================== -->
