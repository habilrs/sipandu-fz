<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('jenis_izin', function (Blueprint $table) {
            $table->unsignedInteger('estimasi_waktu_jumlah')->nullable();
            $table->string('estimasi_waktu_satuan', 10)->nullable();
            $table->unsignedInteger('masa_berlaku_jumlah')->nullable();
            $table->string('masa_berlaku_satuan', 10)->nullable();
        });

        foreach (DB::table('jenis_izin')->select('id', 'estimasi_waktu', 'masa_berlaku')->get() as $jenisIzin) {
            $estimasi = $this->parseDuration($jenisIzin->estimasi_waktu);
            $masaBerlaku = $this->parseDuration($jenisIzin->masa_berlaku);

            DB::table('jenis_izin')
                ->where('id', $jenisIzin->id)
                ->update([
                    'estimasi_waktu_jumlah' => $estimasi['amount'] ?? null,
                    'estimasi_waktu_satuan' => $estimasi['unit'] ?? null,
                    'masa_berlaku_jumlah' => $masaBerlaku['amount'] ?? null,
                    'masa_berlaku_satuan' => $masaBerlaku['unit'] ?? null,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jenis_izin', function (Blueprint $table) {
            $table->dropColumn([
                'estimasi_waktu_jumlah',
                'estimasi_waktu_satuan',
                'masa_berlaku_jumlah',
                'masa_berlaku_satuan',
            ]);
        });
    }

    /**
     * @return array{amount: int, unit: string}|null
     */
    private function parseDuration(?string $value): ?array
    {
        if (! $value || preg_match('/^\s*(\d+)\s*(hari|bulan|tahun)/iu', $value, $matches) !== 1) {
            return null;
        }

        return [
            'amount' => (int) $matches[1],
            'unit' => mb_strtolower($matches[2]),
        ];
    }
};
