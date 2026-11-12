<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ str_replace('SIPANDU', $systemSettings->app_name, $title ?? 'Masuk - SIPANDU Kabupaten Solok Selatan') }}</title>
    
    <!-- SEO Optimization -->
    <meta name="description" content="Masuk ke layanan {{ $systemSettings->app_name }} DPMPTSP Kabupaten Solok Selatan">
    <meta name="author" content="DPMPTSP Kabupaten Solok Selatan">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ $systemSettings->logoUrl() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Local Third-Party Libraries (100% Offline Compatible) -->
    <link rel="stylesheet" href="{{ asset('template/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('template/libs/sweetalert2/sweetalert2.min.css') }}">
    
    <!-- Main Design System & Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('template/css/main.css') }}">

    @livewireStyles
</head>
<body>

    {{ $slot }}

    <!-- Local Bootstrap bundle -->
    <script src="{{ asset('template/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/libs/sweetalert2/sweetalert2.all.min.js') }}"></script>
    
    <!-- Custom Authentication interactions script -->
    <script src="{{ asset('template/js/auth.js') }}"></script>

    @livewireScripts
</body>
</html>
