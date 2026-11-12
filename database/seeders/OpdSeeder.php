<?php

namespace Database\Seeders;

use App\Models\Opd;
use Illuminate\Database\Seeder;

class OpdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $opds = [
            [
                'nama' => 'Dinas Komunikasi dan Informatika',
                'singkatan' => 'Diskominfo',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583120',
                'email' => 'diskominfo@solselkab.go.id',
            ],
            [
                'nama' => 'Badan Perencanaan Pembangunan, Riset dan Inovasi Daerah',
                'singkatan' => 'Bapperida',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583121',
                'email' => 'bapperida@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Kependudukan dan Pencatatan Sipil',
                'singkatan' => 'Disdukcapil',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583122',
                'email' => 'disdukcapil@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Pertanian',
                'singkatan' => 'Dinas Pertanian',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583123',
                'email' => 'pertanian@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Kesehatan',
                'singkatan' => 'Dinkes',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583124',
                'email' => 'dinkes@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Sosial, Pemberdayaan Masyarakat dan Desa',
                'singkatan' => 'Dinsos',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583125',
                'email' => 'dinsos@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Pariwisata dan Kebudayaan',
                'singkatan' => 'Disparbud',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583126',
                'email' => 'disparbud@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Pendidikan, Kepemudaan dan Olahraga',
                'singkatan' => 'Disdikpora',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583127',
                'email' => 'disdik@solselkab.go.id',
            ],
            [
                'nama' => 'Badan Kepegawaian dan Pengembangan Sumber Daya Manusia',
                'singkatan' => 'BKPSDM',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583128',
                'email' => 'bkpsdm@solselkab.go.id',
            ],
            [
                'nama' => 'Inspektorat Daerah',
                'singkatan' => 'Inspektorat',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583129',
                'email' => 'inspektorat@solselkab.go.id',
            ],
            [
                'nama' => 'Sekretariat Daerah',
                'singkatan' => 'Setda',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583130',
                'email' => 'setda@solselkab.go.id',
            ],
            [
                'nama' => 'Badan Kesatuan Bangsa dan Politik',
                'singkatan' => 'Kesbangpol',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583131',
                'email' => 'kesbangpol@solselkab.go.id',
            ],
            [
                'nama' => 'Sekretariat DPRD',
                'singkatan' => 'Set DPRD',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583132',
                'email' => 'setdprd@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Pekerjaan Umum, Tata Ruang dan Pertanahan',
                'singkatan' => 'Dinas PU',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583133',
                'email' => 'pu@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Perindustrian, Perdagangan, Koperasi dan UKM',
                'singkatan' => 'Disperindagkop',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583134',
                'email' => 'disperindagkop@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Tenaga Kerja dan Transmigrasi',
                'singkatan' => 'Disnakertrans',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583135',
                'email' => 'disnakertrans@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Perpustakaan dan Kearsipan',
                'singkatan' => 'Dinas Perpustakaan',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583136',
                'email' => 'perpustakaan@solselkab.go.id',
            ],
            [
                'nama' => 'Badan Pengelola Keuangan Daerah',
                'singkatan' => 'BPKD',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583137',
                'email' => 'bpkd@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Lingkungan Hidup dan Perhubungan',
                'singkatan' => 'Dinas LH',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583138',
                'email' => 'dlh@solselkab.go.id',
            ],
            [
                'nama' => 'Badan Penanggulangan Bencana Daerah',
                'singkatan' => 'BPBD',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583139',
                'email' => 'bpbd@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Pengendalian Penduduk, KB, Pemberdayaan Perempuan dan Perlindungan Anak',
                'singkatan' => 'DP2KBP3A',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583140',
                'email' => 'dp2kbp3a@solselkab.go.id',
            ],
            [
                'nama' => 'Satuan Polisi Pamong Praja dan Pemadam Kebakaran',
                'singkatan' => 'Satpol PP & Damkar',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583141',
                'email' => 'satpolppdamkar@solselkab.go.id',
            ],
            [
                'nama' => 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu',
                'singkatan' => 'DPMPTSP',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583142',
                'email' => 'dpmptsp@solselkab.go.id',
            ],
            [
                'nama' => 'UPT RSUD Solok Selatan',
                'singkatan' => 'RSUD Solsel',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583143',
                'email' => 'rsud@solselkab.go.id',
            ],
            [
                'nama' => 'UPT RSUD Batang Sangir',
                'singkatan' => 'RSUD Batang Sangir',
                'alamat' => 'Komplek Perkantoran Pemerintah Kabupaten Solok Selatan, Padang Aro',
                'telepon' => '(0755) 583144',
                'email' => 'rsudbatangsangir@solselkab.go.id',
            ],
        ];

        // Bersihkan data lama/sampah yang bukan merupakan bagian dari 25 OPD resmi
        $validNames = array_column($opds, 'nama');
        Opd::whereNotIn('nama', $validNames)->delete();

        foreach ($opds as $opd) {
            Opd::updateOrCreate(
                ['nama' => $opd['nama']],
                [
                    'singkatan' => $opd['singkatan'],
                    'alamat' => $opd['alamat'],
                    'telepon' => $opd['telepon'],
                    'email' => $opd['email'],
                ]
            );
        }
    }
}
