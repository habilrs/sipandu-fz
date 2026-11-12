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
            $table->foreignId('sektor_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('jenis_izin')->whereNull('sektor_id')->exists()) {
            throw new RuntimeException('Tidak dapat membatalkan migrasi: terdapat jenis izin tanpa sektor.');
        }

        Schema::table('jenis_izin', function (Blueprint $table) {
            $table->foreignId('sektor_id')->nullable(false)->change();
        });
    }
};
