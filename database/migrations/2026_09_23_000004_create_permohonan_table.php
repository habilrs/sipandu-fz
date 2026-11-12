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
        Schema::create('permohonan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('jenis_izin_id')->constrained('jenis_izin')->cascadeOnDelete();
            $table->string('no_registrasi')->unique();
            $table->string('slug')->unique();
            $table->string('nama_usaha');
            $table->text('alamat_usaha');
            $table->decimal('latitude_usaha', 10, 8)->nullable();
            $table->decimal('longitude_usaha', 11, 8)->nullable();
            $table->text('lokasi_izin');
            $table->decimal('latitude_izin', 10, 8)->nullable();
            $table->decimal('longitude_izin', 11, 8)->nullable();
            $table->string('status')->default('Draft'); // Draft, Diajukan, Verifikasi Administrasi, Menunggu Rekomendasi Teknis, Menunggu Survey Lapangan, Menunggu Approval, Izin Terbit, Ditolak, Perlu Revisi Dokumen
            $table->text('catatan')->nullable();
            $table->timestamp('tanggal_pengajuan')->nullable();
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonan');
    }
};
