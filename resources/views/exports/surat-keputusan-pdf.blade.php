<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 1.4cm 1.6cm 1.5cm; }
        body { color: #000; font-family: "Times New Roman", Times, serif; font-size: 12pt; line-height: 1.45; }
        .watermark { position: fixed; top: 36%; left: 38%; width: 5.5cm; opacity: .06; z-index: -1; }
        .watermark img { width: 100%; height: auto; }
        .kop { display: block; width: 100%; height: auto; margin-bottom: 18px; }
        .surat-template-content { position: relative; font-size: 12pt; line-height: 1.5; }
        .surat-template-content table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        .surat-template-content td, .surat-template-content th { padding: .25rem .4rem; border: 1px solid #b9b9b9; vertical-align: top; }
    </style>
</head>
<body>
    <div class="watermark"><img src="{{ $logoDataUri }}" alt=""></div>

    <img class="kop" src="{{ $kopDataUri }}" alt="Kop Surat DPMPTSP Kabupaten Solok Selatan">

    <main class="surat-template-content">{!! $content !!}</main>

</body>
</html>
