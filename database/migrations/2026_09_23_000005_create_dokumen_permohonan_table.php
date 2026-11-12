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
        Schema::create('dokumen_permohonan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permohonan_id')->constrained('permohonan')->cascadeOnDelete();
            $table->foreignId('syarat_dokumen_id')->constrained('syarat_dokumen')->cascadeOnDelete();
            $table->string('nama_file');
            $table->string('file_path');
            $table->string('status')->default('Menunggu Verifikasi'); // Menunggu Verifikasi, Disetujui, Perlu Revisi, Ditolak
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen_permohonan');
    }
};
