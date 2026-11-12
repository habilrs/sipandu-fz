<?php

namespace Database\Seeders;

use App\Models\JenisIzin;
use App\Models\Opd;
use App\Models\Sektor;
use App\Models\SyaratDokumen;
use Illuminate\Database\Seeder;

class JenisIzinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Sektor
        $sektorPu = Sektor::firstOrCreate(
            ['slug' => 'pekerjaan-umum-dan-tata-ruang'],
            [
                'nama' => 'Pekerjaan Umum dan Penataan Ruang',
                'keterangan' => 'Sektor perizinan terkait tata ruang, gedung, dan infrastruktur.',
            ]
        );

        $sektorKesehatan = Sektor::firstOrCreate(
            ['slug' => 'kesehatan'],
            [
                'nama' => 'Kesehatan',
                'keterangan' => 'Sektor perizinan operasional fasilitas dan tenaga kesehatan.',
            ]
        );

        $sektorPerdagangan = Sektor::firstOrCreate(
            ['slug' => 'perdagangan-dan-reklame'],
            [
                'nama' => 'Perdagangan dan Reklame',
                'keterangan' => 'Sektor perizinan usaha perdagangan, reklame, dan komersial.',
            ]
        );

        $opdPu = Opd::where('nama', 'like', '%Pekerjaan Umum%')->first() ?? Opd::first();
        $opdDinkes = Opd::where('nama', 'like', '%Kesehatan%')->first() ?? Opd::first();

        // 2. Jenis Izin 1: PBG (Dengan Rekomendasi = Ya, Survey = Ya)
        $pbg = JenisIzin::firstOrCreate(
            ['slug' => 'persetujuan-bangunan-gedung-pbg'],
            [
                'sektor_id' => $sektorPu->id,
                'opd_id' => $opdPu?->id,
                'nama' => 'Persetujuan Bangunan Gedung (PBG)',
                'keterangan' => 'Izin pembangunan, perubahan, dan pemeliharaan bangunan gedung.',
                'masa_berlaku' => 'Berlaku Selamanya (Kecuali Perubahan Fungsi)',
                'masa_berlaku_jumlah' => null,
                'masa_berlaku_satuan' => null,
                'estimasi_waktu' => '14 Hari Kerja',
                'estimasi_waktu_jumlah' => 14,
                'estimasi_waktu_satuan' => 'hari',
                'biaya' => 0,
                'butuh_rekomendasi' => true,
                'butuh_survey' => true,
                'is_active' => true,
            ]
        );

        // Syarat Dokumen PBG
        $syaratPbg = [
            'KTP Pemohon / Penanggung Jawab',
            'NPWP Pemohon / Badan Usaha',
            'Sertifikat Tanah / Bukti Kepemilikan Hak',
            'Denah Bangunan & Gambar Arsitektur',
            'Dokumen Lingkungan (SPPL / UKL-UPL)',
        ];

        foreach ($syaratPbg as $index => $namaSyarat) {
            SyaratDokumen::firstOrCreate(
                [
                    'jenis_izin_id' => $pbg->id,
                    'nama' => $namaSyarat,
                ],
                [
                    'keterangan' => 'Unggah dokumen asli dalam format PDF atau gambar jelas.',
                    'is_required' => true,
                    'urutan' => $index + 1,
                ]
            );
        }

        // 3. Jenis Izin 2: Izin Reklame (Dengan Rekomendasi = Ya, Survey = Tidak)
        $reklame = JenisIzin::firstOrCreate(
            ['slug' => 'izin-penyelenggaraan-reklame'],
            [
                'sektor_id' => $sektorPerdagangan->id,
                'opd_id' => $opdPu?->id,
                'nama' => 'Izin Penyelenggaraan Reklame',
                'keterangan' => 'Izin penempatan dan pemasangan media reklame promosi komersial.',
                'masa_berlaku' => '1 Tahun',
                'masa_berlaku_jumlah' => 1,
                'masa_berlaku_satuan' => 'tahun',
                'estimasi_waktu' => '3 Hari Kerja',
                'estimasi_waktu_jumlah' => 3,
                'estimasi_waktu_satuan' => 'hari',
                'biaya' => 0,
                'butuh_rekomendasi' => true,
                'butuh_survey' => false,
                'is_active' => true,
            ]
        );

        $syaratReklame = [
            'KTP Pemohon',
            'NPWP Pemohon',
            'Desain / Naskah Reklame',
            'Surat Izin Pemilik Lahan / Lokasi',
        ];

        foreach ($syaratReklame as $index => $namaSyarat) {
            SyaratDokumen::firstOrCreate(
                [
                    'jenis_izin_id' => $reklame->id,
                    'nama' => $namaSyarat,
                ],
                [
                    'keterangan' => 'Unggah dokumen dalam format PDF atau foto jelas.',
                    'is_required' => true,
                    'urutan' => $index + 1,
                ]
            );
        }

        // 4. Jenis Izin 3: Izin Operasional Tertentu (Tanpa Rekomendasi = Tidak, Survey = Tidak)
        $operasional = JenisIzin::firstOrCreate(
            ['slug' => 'izin-operasional-usaha-tertentu'],
            [
                'sektor_id' => $sektorPerdagangan->id,
                'opd_id' => null,
                'nama' => 'Izin Operasional Usaha Tertentu',
                'keterangan' => 'Izin legalitas operasional standar tanpa membutuhkan rekomendasi dinas teknis.',
                'masa_berlaku' => '3 Tahun',
                'masa_berlaku_jumlah' => 3,
                'masa_berlaku_satuan' => 'tahun',
                'estimasi_waktu' => '1 Hari Kerja',
                'estimasi_waktu_jumlah' => 1,
                'estimasi_waktu_satuan' => 'hari',
                'biaya' => 0,
                'butuh_rekomendasi' => false,
                'butuh_survey' => false,
                'is_active' => true,
            ]
        );

        $syaratOperasional = [
            'KTP Pemohon',
            'Nomor Induk Berusaha (NIB)',
            'Surat Pernyataan Kesanggupan Pengelolaan Usaha',
        ];

        foreach ($syaratOperasional as $index => $namaSyarat) {
            SyaratDokumen::firstOrCreate(
                [
                    'jenis_izin_id' => $operasional->id,
                    'nama' => $namaSyarat,
                ],
                [
                    'keterangan' => 'Unggah dokumen pendukung usaha.',
                    'is_required' => true,
                    'urutan' => $index + 1,
                ]
            );
        }
    }
}
