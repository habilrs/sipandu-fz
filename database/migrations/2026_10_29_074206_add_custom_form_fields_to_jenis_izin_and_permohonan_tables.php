<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('jenis_izin', function (Blueprint $table) {
            $table->json('field_definitions')->nullable()->after('is_active');
        });

        Schema::table('permohonan', function (Blueprint $table) {
            $table->json('data_input')->nullable()->after('catatan_lokasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->dropColumn('data_input');
        });

        Schema::table('jenis_izin', function (Blueprint $table) {
            $table->dropColumn('field_definitions');
        });
    }
};
