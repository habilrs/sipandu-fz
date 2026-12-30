<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $gs = \App\Models\SystemSetting::current();
        $appName = $gs->app_name ?? 'SIPANDU';
        $logoUrl = $gs->logoUrl() ?? asset('template/img/logo.png');
    @endphp
    <title>{{ $title ?? 'Selamat Datang' }} — {{ $appName }}</title>
    <link rel="icon" type="image/png" href="{{ $logoUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('template/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('template/libs/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/main.css') }}">
    @livewireStyles
    <style>
        :root {
            --v-bg: #F8FAFC;
            --v-card: #FFFFFF;
            --v-dark: #0F2A4A;
            --v-dark-2: #1D63DC;
            --v-accent: #0D9488;
            --v-accent-2: #0D9488;
            --v-text: #1E293B;
            --v-muted: #475569;
            --v-border: #E2E8F0;
        }
        * { box-sizing: border-box; }
        body.v-body {
            margin: 0;
            min-height: 100vh;
            min-height: 100dvh;
            background: var(--v-bg);
            font-family: 'Manrope', system-ui, sans-serif;
            display: flex;
            align-items: stretch;
            padding: 0;
            color: var(--v-text);
        }
        a {
            transition: color .2s ease, background-color .2s ease, border-color .2s ease, transform .2s ease;
        }
        a:active { color: #0F2A4A; }
        :is(a, button, input, select, textarea):focus-visible {
            outline: 3px solid #1D63DC;
            outline-offset: 3px;
        }
        button:disabled,
        input:disabled,
        select:disabled,
        textarea:disabled {
            cursor: not-allowed;
            opacity: .6;
        }
        .v-card {
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            background: var(--v-card);
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
            overflow: hidden;
        }

        /* ===== LEFT PANEL ===== */
        .v-left {
            position: relative;
            background: linear-gradient(145deg, #0F2A4A 0%, #163B63 58%, #0B3158 100%);
            color: #fff;
            padding: clamp(2.5rem, 6vw, 6rem);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }
        .v-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.055) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.055) 1px, transparent 1px);
            background-size: 36px 36px;
            pointer-events: none;
        }
        .v-left::after {
            content: '';
            position: absolute;
            width: 480px; height: 480px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(13,148,136,.3), transparent 70%);
            top: -170px; right: -180px;
            pointer-events: none;
        }
        .v-logo {
            position: relative; z-index: 2;
            display: flex; align-items: center; gap: .8rem;
        }
        .v-logo img {
            height: 50px; width: auto;
            background: transparent;
            border-radius: 0; padding: 0;
            object-fit: contain;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,.45));
        }
        .v-logo b { font-size: 1.15rem; font-weight: 800; letter-spacing: .02em; }
        .v-headline {
            position: relative; z-index: 2;
            max-width: 560px;
            margin: 2rem 0;
        }
        .v-headline h1 {
            font-size: clamp(2rem, 3.8vw, 3.4rem);
            font-weight: 800;
            line-height: 1.15;
            margin: 0 0 1.2rem;
        }
        .v-headline h1 em {
            font-style: normal;
            color: var(--v-accent-2);
        }
        .v-headline p {
            color: rgba(255,255,255,.84);
            font-size: 1.05rem;
            line-height: 1.75;
            max-width: 420px;
            margin: 0;
        }
        .v-features {
            position: relative; z-index: 2;
            list-style: none; padding: 0; margin: 0;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .8rem;
        }
        .v-features li {
            display: flex; align-items: center; gap: .7rem;
            min-height: 62px;
            padding: .8rem;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 12px;
            background: rgba(255,255,255,.08);
            font-size: .88rem; color: rgba(255,255,255,.94);
        }
        .v-features li i {
            width: 36px; height: 36px; flex: 0 0 36px;
            display: grid; place-items: center;
            border-radius: 10px;
            background: rgba(13,148,136,.28);
            color: #99F6E4;
            font-size: .95rem;
        }
        .v-testimonial {
            position: relative; z-index: 2;
            display: flex; align-items: center; gap: .9rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,.1);
        }
        .v-avatars {
            display: flex;
        }
        .v-avatars span {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--v-accent), var(--v-accent-2));
            border: 2px solid #0F2A4A;
            display: grid; place-items: center;
            font-size: .78rem; font-weight: 800; color: #0F2A4A;
            margin-left: -8px;
        }
        .v-avatars span:first-child { margin-left: 0; }
        .v-testimonial small {
            color: rgba(255,255,255,.7);
            font-size: .82rem;
            line-height: 1.4;
        }
        .v-testimonial small b { color: #fff; display: block; }

        /* ===== RIGHT PANEL ===== */
        .v-right {
            position: relative;
            background: #FFFFFF;
            padding: clamp(2rem, 5vw, 4.5rem);
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
        }
        .v-right-inner {
            width: 100%;
            max-width: 560px;
            margin: auto;
        }
        .v-right-top {
            display: flex; justify-content: space-between; align-items: flex-start;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .v-welcome h2 {
            font-size: clamp(1.7rem, 2.8vw, 2.25rem);
            font-weight: 800;
            margin: 0 0 .3rem;
            color: var(--v-dark);
        }
        .v-welcome p {
            font-size: .92rem;
            color: var(--v-muted);
            margin: 0;
        }
        .v-welcome a {
            color: #1D63DC;
            font-weight: 700;
            text-decoration: none;
        }
        .v-welcome a:hover { color: #174FA8; text-decoration: underline; }
        .v-back {
            display: inline-flex; align-items: center; gap: .4rem;
            font-size: .82rem; color: var(--v-muted);
            text-decoration: none; font-weight: 600;
        }
        .v-back:hover { color: #1D63DC; }

        /* ===== FORM ===== */
        .v-form { display: grid; gap: 1rem; }
        .v-field { display: grid; gap: .45rem; }
        .v-field label {
            font-size: .85rem; font-weight: 700; color: var(--v-text);
        }
        .v-input {
            width: 100%;
            padding: .85rem 1rem;
            border: 1.5px solid #CBD5E1;
            border-radius: 12px;
            background: #EFF6FF;
            font-size: .95rem;
            color: var(--v-text);
            font-family: inherit;
            transition: border-color .2s, box-shadow .2s;
        }
        .v-input::placeholder { color: #64748B; opacity: 1; }
        .v-input option { background: #FFFFFF; color: var(--v-text); }
        .v-input:focus {
            outline: none;
            border-color: #1D63DC;
            background: #FFFFFF;
            box-shadow: 0 0 0 4px rgba(29,99,220,.14);
        }
        .v-input:focus-visible {
            outline: 3px solid #1D63DC;
            outline-offset: 2px;
        }
        .v-input:disabled { background: #E2E8F0; color: #64748B; }
        .v-input.is-invalid { border-color: #ef4444; }
        .v-input.is-invalid:focus { box-shadow: 0 0 0 4px rgba(239,68,68,.12); }
        .v-error {
            font-size: .78rem; color: #ef4444;
            display: flex; align-items: center; gap: .3rem;
        }
        .v-error::before {
            content: '⚠';
            font-size: .75rem;
        }
        .v-hint { font-size: .78rem; color: var(--v-muted); }

        /* Captcha */
        .v-captcha-row {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: .75rem;
            align-items: stretch;
        }
        .v-captcha-box {
            display: flex; align-items: center; gap: .5rem;
            background: #F8FAFC;
            border: 1.5px solid var(--v-border);
            border-radius: 12px;
            padding: .4rem .6rem;
        }
        .v-captcha-img { height: 44px; width: auto; border-radius: 8px; }
        .v-captcha-refresh {
            border: 0; background: #1D63DC; color: #fff;
            border-radius: 9px; width: 38px; height: 38px;
            display: grid; place-items: center; cursor: pointer;
            transition: background .2s, transform .3s;
        }
        .v-captcha-refresh:hover { background: #174FA8; }
        .v-captcha-refresh:active { transform: rotate(180deg) scale(.96); }
        .v-captcha-refresh:disabled { background: #94A3B8; }

        /* Remember + Forgot */
        .v-meta {
            display: flex; justify-content: space-between; align-items: center;
            font-size: .85rem;
        }
        .v-check {
            display: flex; align-items: center; gap: .5rem;
            cursor: pointer; color: var(--v-text);
        }
        .v-check input { width: 16px; height: 16px; accent-color: #1D63DC; cursor: pointer; }
        .v-forgot {
            color: #1D63DC; text-decoration: none; font-weight: 600;
        }
        .v-forgot:hover { color: #174FA8; text-decoration: underline; }
        .v-forgot:active { color: #0F2A4A; }

        /* Submit */
        .v-submit {
            width: 100%;
            padding: 1rem;
            border: 0; border-radius: 12px;
            background: var(--v-dark-2);
            color: #fff;
            font-size: 1rem; font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s, background .2s;
            box-shadow: 0 12px 28px rgba(29,99,220,.24);
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
        }
        .v-submit:hover {
            transform: translateY(-2px);
            background: #174FA8;
            box-shadow: 0 16px 34px rgba(29,99,220,.4);
        }
        .v-submit:active {
            background: #0F2A4A;
            box-shadow: 0 6px 16px rgba(15,42,74,.2);
            transform: translateY(0);
        }
        .v-submit:disabled { opacity: .6; cursor: wait; transform: none; box-shadow: none; }

        /* Alert warning */
        .v-alert {
            display: flex; gap: .8rem;
            padding: .9rem 1.1rem;
            background: #FFFBEB;
            border: 1px solid #FCD34D;
            border-left: 4px solid #F59E0B;
            border-radius: 12px;
            font-size: .85rem;
        }
        .v-alert i { color: #F59E0B; font-size: 1.2rem; flex-shrink: 0; margin-top: .1rem; }
        .v-alert strong { display: block; color: #92400E; margin-bottom: .2rem; }
        .v-alert ul { margin: 0; padding-left: 1.1rem; color: #A16207; font-size: .82rem; }

        /* Divider */
        .v-divider {
            display: flex; align-items: center; gap: 1rem;
            margin: 1.5rem 0;
            color: var(--v-muted);
            font-size: .82rem;
        }
        .v-divider::before, .v-divider::after {
            content: ''; flex: 1; height: 1px; background: var(--v-border);
        }

        /* Social login (optional, placeholder) */
        .v-social { display: grid; gap: .7rem; }
        .v-social-btn {
            display: flex; align-items: center; justify-content: center; gap: .6rem;
            padding: .85rem;
            border: 1.5px solid var(--v-border);
            border-radius: 12px;
            background: #FFFFFF;
            color: var(--v-dark);
            font-size: .9rem; font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background .2s, border-color .2s;
        }
        .v-social-btn:hover { background: #EFF6FF; border-color: #1D63DC; transform: translateY(-1px); }
        .v-social-btn:active { background: #DBEAFE; transform: translateY(0); }
        .v-social-btn:disabled { background: #F1F5F9; color: #64748B; }

        .v-field [data-toggle-password] {
            border-radius: 6px;
            transition: color .2s ease, background-color .2s ease;
        }
        .v-field [data-toggle-password]:hover {
            color: #1D63DC !important;
            background: #DBEAFE !important;
        }
        .v-field [data-toggle-password]:active {
            transform: translateY(-50%) scale(.94);
        }
        .v-social-btn img, .v-social-btn svg { width: 18px; height: 18px; }

        /* Password strength */
        .v-pw-meter { display: flex; gap: .3rem; margin-top: .4rem; }
        .v-pw-meter span { flex: 1; height: 4px; border-radius: 99px; background: var(--v-border); transition: background .3s; }
        .v-pw-meter.lv1 span:nth-child(1){background:#ef4444}
        .v-pw-meter.lv2 span:nth-child(-n+2){background:#f59e0b}
        .v-pw-meter.lv3 span:nth-child(-n+3){background:var(--v-accent)}
        .v-pw-meter.lv4 span{background:#16a34a}

        /* Responsive */
        @media (max-width: 900px) {
            .v-card {
                grid-template-columns: 1fr;
                align-content: start;
                min-height: 100vh;
                min-height: 100dvh;
            }
            .v-left { padding: 2rem 2.25rem; }
            .v-headline { margin: 1.5rem 0; }
            .v-headline h1 { font-size: clamp(1.8rem, 5vw, 2.5rem); }
            .v-features, .v-testimonial { display: none; }
            .v-right { padding: 2.25rem; overflow: visible; }
        }
        @media (max-width: 480px) {
            .v-left { padding: 1.5rem 1.4rem 1rem; }
            .v-logo img { height: 40px; }
            .v-headline { margin: 1.2rem 0 .5rem; }
            .v-headline h1 { font-size: 1.75rem; }
            .v-headline p { font-size: .9rem; }
            .v-right { padding: 1.5rem 1.4rem 2rem; }
            .v-right-top { margin-bottom: 1.5rem; }
            .v-captcha-row { grid-template-columns: 1fr; }
            .v-captcha-box { justify-content: space-between; }
            .v-meta { gap: .75rem; }
        }
    </style>
</head>
<body class="v-body">

    <div class="v-card">
        {{-- ===== LEFT PANEL ===== --}}
        <aside class="v-left">
            <div class="v-logo">
                <img src="{{ $logoUrl }}" alt="Logo {{ $appName }}">
                <b>{{ $appName }}</b>
            </div>

            <div class="v-headline">
                <h1>Perizinan daerah,<br><em>lebih mudah</em> diurus.</h1>
                <p>Gunakan {{ $appName }} untuk mengajukan izin dan mengikuti seluruh prosesnya secara online, transparan, dan tanpa antre.</p>
            </div>

            <ul class="v-features">
                <li><i class="bi bi-person-plus"></i> Buat akun pemohon</li>
                <li><i class="bi bi-cloud-arrow-up"></i> Ajukan izin & unggah berkas</li>
                <li><i class="bi bi-clipboard-check"></i> Pantau proses realtime</li>
                <li><i class="bi bi-file-earmark-check"></i> Unduh SK izin resmi</li>
            </ul>

            <div class="v-testimonial">
                <div class="v-avatars">
                    <span>A</span><span>B</span><span>C</span>
                </div>
                <small><b>25 OPD Terintegrasi</b>Kabupaten Solok Selatan</small>
            </div>
        </aside>

        {{-- ===== RIGHT PANEL ===== --}}
        <main class="v-right">
            {{ $slot }}
        </main>
    </div>

    <script src="{{ asset('template/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/libs/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script>
        // Toggle password visibility
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-toggle-password]');
            if (!btn) return;
            const input = document.getElementById(btn.dataset.togglePassword);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
        // Password strength meter (register)
        document.addEventListener('input', (e) => {
            const pw = e.target.closest('[data-pw-strength]');
            if (!pw) return;
            const meter = document.querySelector('[data-pw-meter]');
            if (!meter) return;
            const v = pw.value;
            let score = 0;
            if (v.length >= 8) score++;
            if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
            if (/\d/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) score++;
            meter.className = 'v-pw-meter' + (v ? ' lv' + Math.max(1, score) : '');
        });
    </script>
@livewireScripts
</body>
</html>
