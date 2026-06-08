<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('raport', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran')->nullOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();

            // --- Data Akademik ---
            $table->json('data_nilai')->nullable();              
            $table->json('narasi_per_tujuan')->nullable();       
            $table->text('catatan_guru')->nullable();
            $table->json('fotos')->nullable();                   

            // --- Rekap Presensi Semester ---
            $table->integer('total_hadir')->default(0);
            $table->integer('total_sakit')->default(0);
            $table->integer('total_izin')->default(0);
            $table->integer('total_alpha')->default(0);

            // --- Status Penerbitan ---
            $table->enum('status', ['draft', 'final', 'published'])->default('draft');

            $table->timestamps();

            $table->unique(['siswa_id', 'kelas_id', 'tahun_ajaran_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raport');
    }
};
