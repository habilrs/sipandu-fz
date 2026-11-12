<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ str_replace('SIPANDU', $systemSettings->app_name, $title ?? 'SIPANDU - DPMPTSP Kabupaten Solok Selatan') }}</title>
    <!-- SEO Optimization -->
    <meta name="description" content="Sistem Informasi Perizinan Terpadu {{ $systemSettings->app_name }} DPMPTSP Kabupaten Solok Selatan">
    <meta name="author" content="DPMPTSP Kabupaten Solok Selatan">
    @vite('resources/js/app.js')
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ $systemSettings->logoUrl() }}">
    <!-- Local Third-Party Libraries (100% Offline Compatible) -->
    <link rel="stylesheet" href="{{ asset('template/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('template/libs/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('template/libs/flatpickr/flatpickr.min.css') }}">
    <!-- Leaflet.js Interactive Free Map -->
    <link rel="stylesheet" href="{{ asset('template/libs/leaflet/leaflet.css') }}">
    <!-- SweetAlert2 (100% Offline Compatible) -->
    <link rel="stylesheet" href="{{ asset('template/libs/sweetalert2/sweetalert2.min.css') }}">
    <!-- Main Design System & Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('template/css/main.css') }}">

    <style>
        /* SweetAlert2 SIPANDU theme customization */
        .swal2-popup.swal2-toast {
            border-radius: var(--radius-lg, 12px) !important;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
            font-family: inherit !important;
            padding: 0.85rem 1.15rem !important;
        }
        .swal2-popup.swal2-modal {
            border-radius: var(--radius-xl, 16px) !important;
            font-family: inherit !important;
            padding: 1.75rem !important;
            box-shadow: 0 20px 25px -5px rgba(7, 47, 31, 0.15), 0 8px 10px -6px rgba(7, 47, 31, 0.1) !important;
        }
        .swal2-title {
            font-weight: 700 !important;
            color: var(--text-main, #072F1F) !important;
            font-size: 1.25rem !important;
        }
        .swal2-html-container {
            font-size: 0.9rem !important;
            color: var(--text-muted-green, #4A5568) !important;
            line-height: 1.5 !important;
        }
        .swal2-confirm,
        .swal2-deny,
        .swal2-cancel {
            border-radius: var(--radius-md, 8px) !important;
            font-weight: 600 !important;
            font-size: 0.875rem !important;
            padding: 0.6rem 1.25rem !important;
        }
    </style>

    @livewireStyles
</head>
<body>

    <!-- Sidebar Component -->
    <x-sidebar />

    <!-- Main Content Area -->
    <div class="main-wrapper">
        <!-- Top Navbar Component -->
        <x-navbar />

        <!-- Main Dynamic Content Slot -->
        {{ $slot }}

        <!-- Footer Component -->
        <x-footer />
    </div>

    <!-- Local Third-Party Libraries Script dependencies -->
    <script src="{{ asset('template/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('template/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('template/libs/leaflet/leaflet.js') }}"></script>
    <script src="{{ asset('template/libs/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <!-- Local dashboard interactions controller -->
    <script src="{{ asset('template/js/dashboard.js') }}"></script>

    @livewireScripts

    <!-- SweetAlert2 Global Controller -->
    <script>
        document.addEventListener('submit', (event) => {
            const form = event.target instanceof HTMLFormElement && event.target.matches('[data-confirm-logout]')
                ? event.target
                : null;

            if (!form) {
                return;
            }

            event.preventDefault();

            Swal.fire({
                icon: 'question',
                title: @js('Keluar dari '.$systemSettings->app_name.'?'),
                text: 'Anda perlu masuk kembali untuk mengakses akun.',
                showCancelButton: true,
                confirmButtonColor: '#072F1F',
                cancelButtonColor: '#6C757D',
                confirmButtonText: 'Ya, keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        const SparkToast = Swal.mixin({
            toast: false,
            position: 'center',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (alert) => {
                alert.onmouseenter = Swal.stopTimer;
                alert.onmouseleave = Swal.resumeTimer;
            }
        });

        window.SparkToast = SparkToast;

        document.addEventListener('livewire:init', () => {
            Livewire.on('template-delete-confirmation-requested', (eventData) => {
                const data = Array.isArray(eventData) ? eventData[0] : eventData;

                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus template surat?',
                    text: 'Template yang dihapus tidak dapat dipulihkan.',
                    showCancelButton: true,
                    confirmButtonColor: '#B42332',
                    cancelButtonColor: '#6C757D',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    focusCancel: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.dispatch('template-delete-confirmed', { id: data.id });
                    }
                });
            });

            // Livewire event: swal:toast
            Livewire.on('swal:toast', (eventData) => {
                const data = Array.isArray(eventData) ? eventData[0] : eventData;
                SparkToast.fire({
                    icon: data.icon || data.type || 'success',
                    title: data.title || 'Pemberitahuan',
                    text: data.message || ''
                });
            });

            // Livewire event: swal:alert
            Livewire.on('swal:alert', (eventData) => {
                const data = Array.isArray(eventData) ? eventData[0] : eventData;
                Swal.fire({
                    icon: data.icon || data.type || 'info',
                    title: data.title || 'Informasi',
                    text: data.text || data.message || '',
                    confirmButtonColor: '#072F1F',
                    confirmButtonText: 'Tutup'
                });
            });
        });

        // Trigger SweetAlert for standard session flash
        document.addEventListener('DOMContentLoaded', () => {
            @if(session()->has('success'))
                SparkToast.fire({
                    icon: 'success',
                    title: {!! json_encode(session('success')) !!}
                });
            @endif

            @if(session()->has('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Perhatian',
                    text: {!! json_encode(session('error')) !!},
                    confirmButtonColor: '#072F1F',
                    confirmButtonText: 'Tutup'
                });
            @endif

            @if(session()->has('warning'))
                SparkToast.fire({
                    icon: 'warning',
                    title: {!! json_encode(session('warning')) !!}
                });
            @endif

            @if(session()->has('info'))
                SparkToast.fire({
                    icon: 'info',
                    title: {!! json_encode(session('info')) !!}
                });
            @endif
        });
    </script>
</body>
</html>
