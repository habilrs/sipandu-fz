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
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'tanda_tangan')) {
                $table->string('tanda_tangan')->nullable()->after('foto');
            }
        });

        Schema::table('izin_terbit', function (Blueprint $table) {
            if (! Schema::hasColumn('izin_terbit', 'tanda_tangan')) {
                $table->string('tanda_tangan')->nullable()->after('file_izin');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'tanda_tangan')) {
                $table->dropColumn('tanda_tangan');
            }
        });

        Schema::table('izin_terbit', function (Blueprint $table) {
            if (Schema::hasColumn('izin_terbit', 'tanda_tangan')) {
                $table->dropColumn('tanda_tangan');
            }
        });
    }
};
