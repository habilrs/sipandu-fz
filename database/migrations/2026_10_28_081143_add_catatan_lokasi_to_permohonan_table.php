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
        Schema::table('permohonan', function (Blueprint $table) {
            $table->text('catatan_lokasi')->nullable()->after('longitude_izin');
        });

        DB::table('permohonan')
            ->where('status', 'Diajukan')
            ->whereNotNull('catatan')
            ->update(['catatan_lokasi' => DB::raw('catatan')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->dropColumn('catatan_lokasi');
        });
    }
};
