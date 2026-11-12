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
        Schema::table('permohonan', function (Blueprint $table): void {
            $table->index('status');
            $table->index('tanggal_pengajuan');
        });

        Schema::table('izin_terbit', function (Blueprint $table): void {
            $table->index('tanggal_terbit');
            $table->index('ditandatangani_pada');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table): void {
            $table->dropIndex(['status']);
            $table->dropIndex(['tanggal_pengajuan']);
        });

        Schema::table('izin_terbit', function (Blueprint $table): void {
            $table->dropIndex(['tanggal_terbit']);
            $table->dropIndex(['ditandatangani_pada']);
        });
    }
};
