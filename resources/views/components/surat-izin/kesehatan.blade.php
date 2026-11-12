@props(['selectedPermohonan', 'kadisUser'])

@php
    $nomorSk = $selectedPermohonan->izinTerbit?->nomor_izin 
        ?? ('446/'.str_pad((string)$selectedPermohonan->id, 4, '0', STR_PAD_LEFT).'/DPMPTSP/DPMPTSP-'.$selectedPermohonan->singkatan_sip.'/'.\Carbon\Carbon::now()->format('m/Y'));
    $tglTerbit = $selectedPermohonan->izinTerbit?->tanggal_terbit 
        ?? \Carbon\Carbon::now();
    $tglExpired = $selectedPermohonan->izinTerbit?->tanggal_expired
        ?? $selectedPermohonan->jenisIzin?->calculateTanggalExpired(\Illuminate\Support\Carbon::parse($tglTerbit));
    $profesi = $selectedPermohonan->profesi_kesehatan;
    $singkatan = $selectedPermohonan->singkatan_sip;
    $namaKadis = $kadisUser?->name ?? 'ALFIANDRI PUTRA, SE';
@endphp

<div class="surat-kesehatan-content" style="color: #000; font-family: 'Times New Roman', Times, serif;">
    <!-- Judul & Nomor Surat Izin -->
    <div style="text-align: center; margin-bottom: 24px;">
        <div style="font-size: 12.5pt; font-weight: 800; text-decoration: underline; text-transform: uppercase; letter-spacing: 0.3px; line-height: 1.3;">
            SURAT IZIN PRAKTIK {{ strtoupper($profesi) }} ({{ $singkatan }})
        </div>
        <div style="font-size: 11pt; font-weight: 700; margin-top: 4px; letter-spacing: 0.5px;">
            NOMOR: {{ $nomorSk }}
        </div>
    </div>

    <!-- Konsiderans Pembuka -->
    <p style="font-size: 11pt; text-align: justify; line-height: 1.5; margin-bottom: 22px;">
        Berdasarkan Undang-Undang Republik Indonesia Nomor 17 Tahun 2023 Tentang Kesehatan, yang bertandatangan di bawah ini, Bupati Kabupaten Solok Selatan memberikan izin praktik kepada:
    </p>

    <!-- Nama Pemohon -->
    <div style="text-align: center; margin-bottom: 24px;">
        <span style="font-size: 13.5pt; font-weight: 800; text-decoration: underline; letter-spacing: 1px; text-transform: uppercase;">
            {{ $selectedPermohonan->user->name ?? '-' }}
        </span>
    </div>

    <!-- Data Biodata Pemohon -->
    <table style="width: 100%; font-size: 11pt; line-height: 1.6; border-collapse: collapse; margin-bottom: 20px;">
        <tr>
            <td style="width: 220px; vertical-align: top; padding: 2px 0;">Tempat, Tanggal Lahir</td>
            <td style="width: 20px; vertical-align: top; padding: 2px 0;">:</td>
            <td style="vertical-align: top; padding: 2px 0;">
                {{ $selectedPermohonan->user->tempat_lahir ?? 'Talunan Kab. Solok' }}, {{ $selectedPermohonan->user->tanggal_lahir ? \Carbon\Carbon::parse($selectedPermohonan->user->tanggal_lahir)->translatedFormat('d F Y') : '5 September 2002' }}
            </td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 2px 0;">Alamat</td>
            <td style="vertical-align: top; padding: 2px 0;">:</td>
            <td style="vertical-align: top; padding: 2px 0;">
                {{ $selectedPermohonan->user->alamat ?? $selectedPermohonan->alamat_usaha ?? 'Kabupaten Solok Selatan, Provinsi Sumatera Barat' }}
            </td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 2px 0;">Nomor STR-{{ $singkatan }}</td>
            <td style="vertical-align: top; padding: 2px 0;">:</td>
            <td style="vertical-align: top; padding: 2px 0; font-weight: 700; font-family: monospace; letter-spacing: 0.5px;">
                {{ $selectedPermohonan->nomor_str ?? ('FG'.str_pad((string)($selectedPermohonan->user->nik ?? '00000311491884'), 14, '0', STR_PAD_RIGHT)) }}
            </td>
        </tr>
    </table>

    <!-- Kalimat Penugasan Tempat Praktik & Masa Berlaku -->
    <p style="font-size: 11pt; line-height: 1.5; margin-bottom: 12px; text-align: justify;">
        Untuk bekerja sebagai {{ $profesi }} di {{ $selectedPermohonan->nama_usaha ?? 'RSUD Batang Sangir' }}
    </p>
    <p style="font-size: 11pt; line-height: 1.5; margin-bottom: 28px; text-align: justify;">
        Surat Izin Praktik {{ $profesi }} ({{ $singkatan }}) ini berlaku {{ $tglExpired ? 'sampai dengan tanggal '.\Carbon\Carbon::parse($tglExpired)->translatedFormat('d F Y') : ($selectedPermohonan->jenisIzin?->masa_berlaku_jumlah ? 'selama '.$selectedPermohonan->jenisIzin->masa_berlaku_label : 'tanpa batas waktu') }}
    </p>

    <!-- Bagian Pas Photo & Tanda Tangan Kadis (TTD) -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 25px;">
        <!-- Sisi Kiri: Pas Photo 4x6 -->
        <div style="width: 45%;">
            <div style="width: 115px; height: 155px; border: 1.5px solid #000; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; font-size: 10pt; line-height: 1.3; background-color: #fafafa; margin-bottom: 15px;">
                @if($selectedPermohonan->user?->foto)
                    @php($photoDiskName = \Illuminate\Support\Facades\Storage::disk('local')->exists($selectedPermohonan->user->foto) ? 'local' : 'public')
                    @php($photoDisk = \Illuminate\Support\Facades\Storage::disk($photoDiskName))
                    @if($photoDisk->exists($selectedPermohonan->user->foto) && in_array($photoDisk->mimeType($selectedPermohonan->user->foto), ['image/jpeg', 'image/png', 'image/webp'], true))
                        <img src="data:{{ $photoDisk->mimeType($selectedPermohonan->user->foto) }};base64,{{ base64_encode($photoDisk->get($selectedPermohonan->user->foto)) }}" alt="Pas Photo" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <span style="font-weight: 600;">Pas Photo</span>
                        <span style="font-size: 9pt; color: #333;">Ukuran 4 x 6</span>
                    @endif
                @else
                    <span style="font-weight: 600;">Pas Photo</span>
                    <span style="font-size: 9pt; color: #333;">Ukuran 4 x 6</span>
                @endif
            </div>

            <!-- Tembusan -->
            <div style="font-size: 9.5pt; line-height: 1.4; color: #111;">
                <div style="text-decoration: underline; font-weight: 700; margin-bottom: 3px;">Tembusan disampaikan Kepada Yth.:</div>
                <ol style="margin: 0; padding-left: 18px;">
                    <li>Kepala Dinas Kesehatan Provinsi Sumatera Barat;</li>
                    <li>Kepala Dinas Kesehatan Kabupaten Solok Selatan;</li>
                    <li>Ketua {{ $selectedPermohonan->organisasi_profesi }} cabang Solok Selatan; dan</li>
                    <li>Pertinggal</li>
                </ol>
            </div>
        </div>

        <!-- Sisi Kanan: Lokasi, Tanggal, & Pengesahan TTD Kadis -->
        <div style="width: 50%; padding-left: 20px;">
            <table style="width: 100%; font-size: 11pt; margin-bottom: 8px;">
                <tr>
                    <td style="width: 125px;">Dikeluarkan di</td>
                    <td style="width: 12px;">:</td>
                    <td style="font-weight: 600;">Padang Aro</td>
                </tr>
                <tr>
                    <td>Pada Tanggal</td>
                    <td>:</td>
                    <td style="font-weight: 600;">{{ \Carbon\Carbon::parse($tglTerbit)->translatedFormat('d F Y') }}</td>
                </tr>
            </table>

            <div style="text-align: center; margin-top: 15px;">
                <div style="font-size: 10.5pt; font-weight: 700; text-transform: uppercase; line-height: 1.25;">
                    KEPALA DINAS PENANAMAN MODAL DAN<br>PELAYANAN TERPADU SATU PINTU<br>KABUPATEN SOLOK SELATAN
                </div>

                <div style="min-height: 75px; display: flex; align-items: center; justify-content: center; margin: 10px auto;">
                    @if($kadisUser?->tanda_tangan)
                        @php($signatureDiskName = \Illuminate\Support\Facades\Storage::disk('local')->exists($kadisUser->tanda_tangan) ? 'local' : 'public')
                        @php($signatureDisk = \Illuminate\Support\Facades\Storage::disk($signatureDiskName))
                        @if($signatureDisk->exists($kadisUser->tanda_tangan) && $signatureDisk->mimeType($kadisUser->tanda_tangan) === 'image/png')
                            <img src="data:image/png;base64,{{ base64_encode($signatureDisk->get($kadisUser->tanda_tangan)) }}" alt="Tanda Tangan Kadis" style="max-height: 75px; max-width: 200px; object-fit: contain;">
                        @else
                            <div style="height: 60px;"></div>
                        @endif
                    @else
                        <div style="height: 60px;"></div>
                    @endif
                </div>

                <div style="font-size: 11.5pt; font-weight: 800; text-decoration: underline; text-transform: uppercase; line-height: 1.2;">
                    {{ $namaKadis }}
                </div>
                <div style="font-size: 9.5pt; color: #222; margin-top: 2px;">
                    Pembina Utama Muda
                </div>
                <div style="font-size: 9.5pt; color: #222;">
                    NIP. 19750812 200003 1 002
                </div>
            </div>
        </div>
    </div>
</div>
