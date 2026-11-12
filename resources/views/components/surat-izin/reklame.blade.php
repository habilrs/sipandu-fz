@props(['selectedPermohonan', 'kadisUser'])

@php
    $nomorSk = $selectedPermohonan->izinTerbit?->nomor_izin 
        ?? ('503/'.str_pad((string)$selectedPermohonan->id, 4, '0', STR_PAD_LEFT).'/DPMPTSP-REKLAME/'.\Carbon\Carbon::now()->format('m/Y'));
    $tglTerbit = $selectedPermohonan->izinTerbit?->tanggal_terbit 
        ?? \Carbon\Carbon::now();
    $tglExpired = $selectedPermohonan->izinTerbit?->tanggal_expired
        ?? $selectedPermohonan->jenisIzin?->calculateTanggalExpired(\Illuminate\Support\Carbon::parse($tglTerbit));
    $namaKadis = $kadisUser?->name ?? 'ALFIANDRI PUTRA, SE';
@endphp

<div class="surat-reklame-content" style="color: #000; font-family: 'Times New Roman', Times, serif;">
    <!-- Judul & Nomor Izin Reklame -->
    <div style="text-align: center; margin-bottom: 22px;">
        <div style="font-size: 11.5pt; font-weight: 700; text-transform: uppercase; line-height: 1.25;">
            SURAT KEPUTUSAN KEPALA DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU<br>KABUPATEN SOLOK SELATAN
        </div>
        <div style="font-size: 13pt; font-weight: 800; text-decoration: underline; text-transform: uppercase; margin-top: 4px; letter-spacing: 0.5px;">
            IZIN PENYELENGGARAAN REKLAME
        </div>
        <div style="font-size: 11pt; font-weight: 700; margin-top: 4px; letter-spacing: 0.5px;">
            NOMOR: {{ $nomorSk }}
        </div>
    </div>

    <!-- Konsiderans Pembuka -->
    <p style="font-size: 11pt; text-align: justify; line-height: 1.5; margin-bottom: 18px;">
        Berdasarkan Peraturan Daerah Kabupaten Solok Selatan tentang Pajak Daerah dan Retribusi Daerah serta hasil verifikasi kelayakan teknis penempatan media informasi publik, dengan ini memberikan izin penyelenggaraan reklame kepada:
    </p>

    <!-- Nama Pemohon / Penyelenggara -->
    <div style="text-align: center; margin-bottom: 20px;">
        <span style="font-size: 13.5pt; font-weight: 800; text-decoration: underline; letter-spacing: 1px; text-transform: uppercase;">
            {{ $selectedPermohonan->user->name ?? '-' }}
        </span>
    </div>

    <!-- Data Objek Reklame -->
    <table style="width: 100%; font-size: 11pt; line-height: 1.6; border-collapse: collapse; margin-bottom: 20px;">
        <tr>
            <td style="width: 230px; vertical-align: top; padding: 2px 0;">NIK / Identitas Pemohon</td>
            <td style="width: 20px; vertical-align: top; padding: 2px 0;">:</td>
            <td style="vertical-align: top; padding: 2px 0;">{{ $selectedPermohonan->user->nik ?? '-' }}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 2px 0;">Alamat Pemohon</td>
            <td style="vertical-align: top; padding: 2px 0;">:</td>
            <td style="vertical-align: top; padding: 2px 0;">{{ $selectedPermohonan->user->alamat ?? $selectedPermohonan->alamat_usaha ?? 'Kabupaten Solok Selatan' }}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 2px 0;">Naskah / Tema Reklame</td>
            <td style="vertical-align: top; padding: 2px 0;">:</td>
            <td style="vertical-align: top; padding: 2px 0; font-weight: 700;">{{ $selectedPermohonan->nama_usaha }}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 2px 0;">Jenis Media Reklame</td>
            <td style="vertical-align: top; padding: 2px 0;">:</td>
            <td style="vertical-align: top; padding: 2px 0;">Reklame Papan / Billboard / Baliho / Neon Box</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 2px 0;">Lokasi Titik Pemasangan</td>
            <td style="vertical-align: top; padding: 2px 0;">:</td>
            <td style="vertical-align: top; padding: 2px 0;">{{ $selectedPermohonan->lokasi_izin }}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 2px 0;">Masa Berlaku Izin Tayang</td>
            <td style="vertical-align: top; padding: 2px 0;">:</td>
            <td style="vertical-align: top; padding: 2px 0;">{{ $tglExpired ? 'Sampai dengan '.\Carbon\Carbon::parse($tglExpired)->translatedFormat('d F Y') : 'Berlaku '.$selectedPermohonan->jenisIzin?->masa_berlaku_label }}</td>
        </tr>
    </table>

    <p style="font-size: 10.5pt; line-height: 1.45; text-align: justify; margin-bottom: 24px;">
        Penyelenggara reklame wajib menjaga kebersihan, ketertiban, keindahan kota (K3), menjamin keamanan konstruksi reklame, dan memperpanjang izin sebelum masa berlaku berakhir.
    </p>

    <!-- Bagian Tembusan & Pengesahan Kadis (TTD) -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
        <!-- Sisi Kiri: Tembusan -->
        <div style="width: 48%;">
            <div style="font-size: 9.5pt; line-height: 1.45; color: #111;">
                <div style="text-decoration: underline; font-weight: 700; margin-bottom: 3px;">Tembusan disampaikan Kepada Yth.:</div>
                <ol style="margin: 0; padding-left: 18px;">
                    <li>Kepala Badan Pendapatan Daerah Kab. Solok Selatan;</li>
                    <li>Kepala Satuan Polisi Pamong Praja Kab. Solok Selatan;</li>
                    <li>Camat setempat; dan</li>
                    <li>Pertinggal</li>
                </ol>
            </div>
        </div>

        <!-- Sisi Kanan: Lokasi & TTD Kadis -->
        <div style="width: 48%; padding-left: 10px;">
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
