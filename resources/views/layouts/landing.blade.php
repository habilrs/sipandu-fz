<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Title & SEO Optimization -->
    <title>{{ str_replace('SIPANDU', $systemSettings->app_name, $title ?? 'SIPANDU - Sistem Informasi Perizinan Terpadu | DPMPTSP Kabupaten Solok Selatan') }}</title>
    <meta name="description" content="Layanan perizinan terpadu {{ $systemSettings->app_name }} DPMPTSP Kabupaten Solok Selatan. Ajukan perizinan, unggah persyaratan, dan pantau proses secara online.">
    <meta name="keywords" content="{{ $systemSettings->app_name }}, DPMPTSP, Solok Selatan, Perizinan Online, PBG, Izin Usaha, Perizinan Resmi, Sumatera Barat">
    <meta name="author" content="DPMPTSP Kabupaten Solok Selatan">
    
    <!-- Open Graph Meta -->
    <meta property="og:title" content="{{ $systemSettings->app_name }} DPMPTSP Kabupaten Solok Selatan">
    <meta property="og:description" content="Portal Perizinan Terpadu dan Investasi Modern Ranah Sarantau Sasurambi. Layanan digital cepat dan transparan.">
    <meta property="og:type" content="website">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ $systemSettings->logoUrl() }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Local Third-Party Libraries (100% Offline Compatible) -->
    <link rel="stylesheet" href="{{ asset('template/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('template/libs/sweetalert2/sweetalert2.min.css') }}">
    
    <!-- SIPANDU administration design system -->
    <link rel="stylesheet" href="{{ asset('template/css/main.css') }}">
    
    <!-- SIPANDU Landing Page Custom Stylesheet & Motion Design -->
    <link rel="stylesheet" href="{{ asset('template/css/landing.css') }}">

    @livewireStyles
</head>
<body class="landing-body">

    <!-- Ambient Glowing Shapes Background -->
    <div class="landing-ambient-canvas">
        <div class="landing-blob landing-blob-1"></div>
        <div class="landing-blob landing-blob-2"></div>
        <div class="landing-blob landing-blob-3"></div>
    </div>

    <!-- Main Content Container -->
    {{ $slot }}

    <!-- Local Third-Party Scripts -->
    <script src="{{ asset('template/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/libs/sweetalert2/sweetalert2.all.min.js') }}"></script>

    @livewireScripts

    <!-- Landing Page Interactions Controller -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navbar = document.getElementById('landing-navbar');
            const backTop = document.getElementById('back-to-top');
            let previousScrollY = window.scrollY;

            // Hide the navbar while scrolling down, and reveal it while scrolling up.
            window.addEventListener('scroll', () => {
                const scrollPos = window.scrollY;

                if (navbar) {
                    if (scrollPos > 40) {
                        navbar.classList.add('scrolled');
                    } else {
                        navbar.classList.remove('scrolled');
                    }

                    if (scrollPos < 80 || scrollPos < previousScrollY - 6) {
                        navbar.classList.remove('scrolling-down');
                    } else if (scrollPos > previousScrollY + 6 && scrollPos > 120) {
                        navbar.classList.add('scrolling-down');
                    }
                }

                if (backTop) {
                    if (scrollPos > 400) {
                        backTop.classList.add('show');
                    } else {
                        backTop.classList.remove('show');
                    }
                }

                previousScrollY = scrollPos;
            });

            // Smooth Scroll for Internal Navigation Links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    if (e.defaultPrevented) {
                        return;
                    }

                    const targetId = this.getAttribute('href');
                    if (targetId && targetId !== '#') {
                        const targetElem = document.querySelector(targetId);
                        if (targetElem) {
                            e.preventDefault();
                            targetElem.scrollIntoView({
                                behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                                block: 'start'
                            });
                        }
                    }
                });
            });

            // SweetAlert Toast Notification Handler
            const Toast = Swal.mixin({
                toast: false,
                position: 'center',
                showConfirmButton: false,
                timer: 3500,
                timerProgressBar: true
            });

            window.SparkToast = Toast;

            // Livewire Dispatch Handlers
            if (window.Livewire) {
                Livewire.on('swal:toast', (eventData) => {
                    const data = Array.isArray(eventData) ? eventData[0] : eventData;
                    Toast.fire({
                        icon: data.icon || 'success',
                        title: data.title || 'Pemberitahuan',
                        text: data.message || ''
                    });
                });

                Livewire.on('scroll-to-tracker', () => {
                    const trackingSection = document.getElementById('tracking-section');
                    if (trackingSection) {
                        trackingSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
            }
        });
    </script>
</body>
</html>
