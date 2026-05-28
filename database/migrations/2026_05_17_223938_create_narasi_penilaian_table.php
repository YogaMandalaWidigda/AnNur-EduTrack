<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel ini menyimpan template narasi output per tujuan pembelajaran
     * dan per nilai skala 1-5, yang dikonfigurasi oleh admin.
     */
    public function up(): void
    {
        Schema::create('narasi_penilaian', function (Blueprint $table) {
            $table->id();
            // Tujuan Pembelajaran yang dinilai (null = berlaku untuk semua)
            $table->foreignId('tujuan_pembelajaran_id')
                  ->constrained('tujuan_pembelajaran')
                  ->cascadeOnDelete();
            // Nilai skala 1-5
            $table->tinyInteger('nilai')->unsigned(); // 1,2,3,4,5
            // Teks narasi output untuk nilai ini
            $table->text('narasi');
            $table->timestamps();

            // Satu narasi per tujuan per nilai
            $table->unique(['tujuan_pembelajaran_id', 'nilai']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('narasi_penilaian');
    }
};
