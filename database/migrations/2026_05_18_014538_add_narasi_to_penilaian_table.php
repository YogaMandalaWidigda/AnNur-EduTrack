<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom narasi_per_tujuan ke tabel penilaian.
     * Kolom ini menyimpan narasi yang sudah digabung/diedit per tujuan pembelajaran.
     * Format: { tujuanId: "teks narasi" }
     */
    public function up(): void
    {
        Schema::table('penilaian', function (Blueprint $table) {
            $table->json('narasi_per_tujuan')->nullable()->after('data_nilai');
        });
    }

    public function down(): void
    {
        Schema::table('penilaian', function (Blueprint $table) {
            $table->dropColumn('narasi_per_tujuan');
        });
    }
};
