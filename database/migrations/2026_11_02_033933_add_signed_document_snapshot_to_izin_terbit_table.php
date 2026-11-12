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
        Schema::table('izin_terbit', function (Blueprint $table) {
            $table->longText('isi_surat_terbit')->nullable();
            $table->timestamp('ditandatangani_pada')->nullable();
        });

        DB::table('permohonan')->where('status', 'Menunggu TTE Kepala Dinas')->update(['status' => 'Menunggu Tanda Tangan Kepala Dinas']);

        if (Schema::hasTable('riwayat_permohonan')) {
            DB::table('riwayat_permohonan')->where('status', 'Menunggu TTE Kepala Dinas')->update(['status' => 'Menunggu Tanda Tangan Kepala Dinas']);
            DB::table('riwayat_permohonan')
                ->whereIn('status', ['Menunggu Tanda Tangan Kepala Dinas', 'Izin Terbit', 'Terbit'])
                ->where(function ($query): void {
                    $query->where('catatan', 'like', '%TTE%')
                        ->orWhere('catatan', 'like', '%BSrE%')
                        ->orWhere('catatan', 'like', '%elektronik%');
                })
                ->update(['catatan' => 'Permohonan menunggu tanda tangan Kepala Dinas pada Surat Keputusan.']);
        }

        $legacyIds = DB::table('permohonan')
            ->whereIn('status', ['Izin Terbit', 'Terbit'])
            ->whereIn('id', DB::table('izin_terbit')->select('permohonan_id'))
            ->pluck('id');

        if ($legacyIds->isNotEmpty()) {
            DB::table('permohonan')->whereIn('id', $legacyIds)->update([
                'status' => 'Menunggu Tanda Tangan Kepala Dinas',
                'tanggal_selesai' => null,
            ]);

            if (Schema::hasTable('riwayat_permohonan')) {
                DB::table('riwayat_permohonan')
                    ->whereIn('permohonan_id', $legacyIds)
                    ->whereIn('status', ['Izin Terbit', 'Terbit'])
                    ->update([
                        'status' => 'Menunggu Tanda Tangan Kepala Dinas',
                        'catatan' => 'SK simulasi lama perlu ditandatangani ulang oleh Kepala Dinas melalui menu TTD.',
                    ]);
            }
        }

        Schema::table('izin_terbit', function (Blueprint $table) {
            $table->dropColumn(['qr_code', 'tanda_tangan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('izin_terbit', function (Blueprint $table) {
            $table->dropColumn(['isi_surat_terbit', 'ditandatangani_pada']);
        });

        DB::table('permohonan')->where('status', 'Menunggu Tanda Tangan Kepala Dinas')->update(['status' => 'Menunggu TTE Kepala Dinas']);

        if (Schema::hasTable('riwayat_permohonan')) {
            DB::table('riwayat_permohonan')->where('status', 'Menunggu Tanda Tangan Kepala Dinas')->update(['status' => 'Menunggu TTE Kepala Dinas']);
        }

        Schema::table('izin_terbit', function (Blueprint $table) {
            $table->string('qr_code')->nullable();
            $table->string('tanda_tangan')->nullable();
        });
    }
};
