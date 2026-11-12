<?php

namespace Database\Seeders;

use App\Models\JenisIzin;
use App\Models\TemplateSurat;
use Illuminate\Database\Seeder;

class TemplateSuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisIzin = JenisIzin::query()
            ->where('is_active', true)
            ->whereDoesntHave('templateSurat')
            ->orderBy('id')
            ->first();

        if (! $jenisIzin) {
            return;
        }

        TemplateSurat::firstOrCreate(
            ['jenis_izin_id' => $jenisIzin->id],
            [
                'nama_template' => 'Contoh Template Surat Izin',
                'isi_template' => TemplateSurat::sampleContent(),
            ],
        );
    }
}
