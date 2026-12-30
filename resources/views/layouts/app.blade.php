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
            box-shadow: 0 20px 25px -5px rgba(15, 42, 74, 0.15), 0 8px 10px -6px rgba(15, 42, 74, 0.1) !important;
        }
        .swal2-title {
            font-weight: 700 !important;
            color: var(--text-main, #1E293B) !important;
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
        .swal2-container.swal2-logout-container {
            backdrop-filter: blur(5px);
        }
        .swal2-popup.swal2-logout-popup {
            position: relative;
            width: min(27rem, calc(100vw - 2rem)) !important;
            overflow: hidden;
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 22px !important;
            padding: 1.9rem 1.5rem 1.35rem !important;
            background: #fff;
            box-shadow: 0 24px 60px rgba(7, 24, 45, 0.2), 0 6px 18px rgba(15, 42, 74, 0.08) !important;
        }
        .swal2-popup.swal2-logout-popup .swal2-icon.swal2-logout-icon {
            display: grid;
            place-items: center;
            position: relative;
            isolation: isolate;
            width: 4.25rem !important;
            height: 4.25rem !important;
            margin: 0 auto 1.1rem !important;
            border: 0 !important;
            border-radius: 20px !important;
            background: linear-gradient(145deg, #eff5ff, #e4f4f1);
            box-shadow: inset 0 0 0 1px rgba(29, 99, 220, 0.1);
            color: #0f2a4a !important;
            font-size: 1.8rem;
        }
        .swal2-popup.swal2-logout-popup .swal2-icon.swal2-logout-icon::before {
            position: absolute;
            z-index: 0;
            inset: -0.7rem;
            border: 1px solid rgba(29, 99, 220, 0.11);
            border-radius: 1.25rem;
            box-shadow: 0 0 0 8px rgba(29, 99, 220, 0.02), 0 0 0 9px rgba(29, 99, 220, 0.06), 0 0 0 17px rgba(15, 42, 74, 0.015), 0 0 0 18px rgba(15, 42, 74, 0.04);
            content: "";
            transform: rotate(-10deg);
        }
        .swal2-popup.swal2-logout-popup .swal2-icon.swal2-logout-icon .bi {
            position: relative;
            z-index: 1;
        }
        .swal2-popup.swal2-logout-popup .swal2-title.swal2-logout-title {
            margin: 0 !important;
            color: #0f2a4a !important;
            font-size: 1.3rem !important;
            letter-spacing: -0.02em;
        }
        .swal2-popup.swal2-logout-popup .swal2-html-container.swal2-logout-description {
            max-width: 21rem;
            margin: 0.55rem auto 0 !important;
            color: #64748b !important;
            font-size: 0.9rem !important;
            line-height: 1.55 !important;
        }
        .swal2-popup.swal2-logout-popup .swal2-actions.swal2-logout-actions {
            width: 100%;
            gap: 0.6rem;
            margin: 1.4rem 0 0 !important;
        }
        .swal2-popup.swal2-logout-popup .swal2-actions .swal2-styled {
            width: calc(50% - 0.3rem) !important;
            min-width: 0;
            min-height: 2.7rem;
            flex: 0 0 calc(50% - 0.3rem);
            margin: 0 !important;
            border-radius: 10px !important;
            padding: 0.65rem 0.9rem !important;
            font-size: 0.85rem !important;
            font-weight: 700 !important;
            transition: transform 160ms ease, box-shadow 160ms ease, background 160ms ease;
        }
        .swal2-popup.swal2-logout-popup .swal2-confirm.swal2-logout-confirm {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: linear-gradient(120deg, #0f2a4a, #1d63dc) !important;
            box-shadow: 0 8px 18px rgba(29, 99, 220, 0.22);
            color: #fff !important;
        }
        .swal2-popup.swal2-logout-popup .swal2-cancel.swal2-logout-cancel {
            border: 1px solid #d8e0ea !important;
            background: #fff !important;
            color: #475569 !important;
            box-shadow: 0 2px 5px rgba(15, 42, 74, 0.04);
        }
        .swal2-popup.swal2-logout-popup .swal2-styled:hover {
            transform: translateY(-1px);
        }
        .swal2-popup.swal2-logout-popup .swal2-styled:focus {
            box-shadow: 0 0 0 3px rgba(29, 99, 220, 0.18) !important;
        }
        .swal2-popup.swal2-logout-popup .swal2-confirm.swal2-logout-confirm:hover {
            box-shadow: 0 11px 22px rgba(29, 99, 220, 0.3);
        }
        @media (max-width: 575.98px) {
            .swal2-popup.swal2-logout-popup {
                padding: 1.7rem 1.1rem 1.2rem !important;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .swal2-popup.swal2-logout-popup .swal2-styled {
                transition: none !important;
            }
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
    <script src="{{ asset('template/js/dashboard.js') }}" data-navigate-once></script>

    @livewireScripts

    <!-- SweetAlert2 Global Controller -->
    <script>
        (() => {
            if (!window.sipanduGlobalHandlersInitialized) {
                window.sipanduGlobalHandlersInitialized = true;

                const closeProfileDropdown = () => {
                    const toggle = document.getElementById('profile-dropdown');
                    const menu = document.getElementById('profile-menu');

                    toggle?.setAttribute('aria-expanded', 'false');
                    menu?.classList.remove('show');
                };

                document.addEventListener('click', (event) => {
                    const target = event.target instanceof Element ? event.target : null;
                    if (!target) {
                        return;
                    }

                    const toggle = target.closest('#profile-dropdown');
                    if (toggle) {
                        const menu = document.getElementById('profile-menu');
                        const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

                        toggle.setAttribute('aria-expanded', String(!isExpanded));
                        menu?.classList.toggle('show', !isExpanded);
                        return;
                    }

                    if (!target.closest('.navbar-profile-dropdown')) {
                        closeProfileDropdown();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        closeProfileDropdown();
                    }
                });

                document.addEventListener('livewire:navigated', closeProfileDropdown);

                document.addEventListener('submit', (event) => {
                    const form = event.target instanceof HTMLFormElement && event.target.matches('[data-confirm-logout]')
                        ? event.target
                        : null;

                    if (!form) {
                        return;
                    }

                    event.preventDefault();

                    const profileDropdown = form.closest('.navbar-profile-dropdown');
                    profileDropdown?.querySelector('#profile-dropdown')?.setAttribute('aria-expanded', 'false');
                    profileDropdown?.querySelector('.dropdown-menu')?.classList.remove('show');

                    Swal.fire({
                        iconHtml: '<i class="bi bi-box-arrow-right" aria-hidden="true"></i>',
                        title: @js('Keluar dari '.$systemSettings->app_name.'?'),
                        text: 'Sesi Anda akan diakhiri. Masuk kembali kapan saja untuk melanjutkan.',
                        showCancelButton: true,
                        buttonsStyling: false,
                        backdrop: 'rgba(9, 24, 44, 0.58)',
                        customClass: {
                            container: 'swal2-logout-container',
                            popup: 'swal2-logout-popup',
                            icon: 'swal2-logout-icon',
                            title: 'swal2-logout-title',
                            htmlContainer: 'swal2-logout-description',
                            actions: 'swal2-logout-actions',
                            confirmButton: 'swal2-logout-confirm',
                            cancelButton: 'swal2-logout-cancel'
                        },
                        confirmButtonText: '<i class="bi bi-box-arrow-right" aria-hidden="true"></i> Ya, keluar',
                        cancelButtonText: 'Tetap di sini',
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

                    Livewire.on('swal:toast', (eventData) => {
                        const data = Array.isArray(eventData) ? eventData[0] : eventData;
                        SparkToast.fire({
                            icon: data.icon || data.type || 'success',
                            title: data.title || 'Pemberitahuan',
                            text: data.message || ''
                        });
                    });

                    Livewire.on('swal:alert', (eventData) => {
                        const data = Array.isArray(eventData) ? eventData[0] : eventData;
                        Swal.fire({
                            icon: data.icon || data.type || 'info',
                            title: data.title || 'Informasi',
                            text: data.text || data.message || '',
                            confirmButtonColor: '#1D63DC',
                            confirmButtonText: 'Tutup'
                        });
                    });
                });
            }

            let flashMessageShown = false;
            const showFlashMessages = () => {
                if (flashMessageShown) {
                    return;
                }

                flashMessageShown = true;

                @if(session()->has('success'))
                window.SparkToast.fire({
                    icon: 'success',
                    title: {!! json_encode(session('success')) !!}
                });
                @endif

                @if(session()->has('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Perhatian',
                    text: {!! json_encode(session('error')) !!},
                    confirmButtonColor: '#1D63DC',
                    confirmButtonText: 'Tutup'
                });
                @endif

                @if(session()->has('warning'))
                window.SparkToast.fire({
                    icon: 'warning',
                    title: {!! json_encode(session('warning')) !!}
                });
                @endif

                @if(session()->has('info'))
                window.SparkToast.fire({
                    icon: 'info',
                    title: {!! json_encode(session('info')) !!}
                });
                @endif
            };

            document.addEventListener('DOMContentLoaded', showFlashMessages, { once: true });
            document.addEventListener('livewire:navigated', showFlashMessages, { once: true });
        })();
    </script>
</body>
</html>
