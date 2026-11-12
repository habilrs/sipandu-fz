<?php

namespace Database\Factories;

use App\Models\JenisIzin;
use App\Models\TemplateSurat;
use Illuminate\Database\Eloquent\Factories\Factory;
use LogicException;

/**
 * @extends Factory<TemplateSurat>
 */
class TemplateSuratFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenisIzinId = JenisIzin::query()->value('id');
        if (! $jenisIzinId) {
            throw new LogicException('Buat setidaknya satu jenis izin sebelum membuat factory template surat.');
        }

        return [
            'jenis_izin_id' => $jenisIzinId,
            'nama_template' => 'Contoh Template Surat Izin',
            'isi_template' => TemplateSurat::sampleContent(),
        ];
    }
}
