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
        Schema::create('jenis_izin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sektor_id')->constrained('sektor')->cascadeOnDelete();
            $table->foreignId('opd_id')->nullable()->constrained('opds')->nullOnDelete();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->text('keterangan')->nullable();
            $table->string('masa_berlaku')->nullable(); // dalam bulan / tahun
            $table->string('estimasi_waktu')->nullable(); // hari kerja
            $table->decimal('biaya', 15, 2)->default(0);
            $table->boolean('butuh_rekomendasi')->default(false); // toggle Ya / Tidak
            $table->boolean('butuh_survey')->default(false); // toggle Ya / Tidak
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_izin');
    }
};
