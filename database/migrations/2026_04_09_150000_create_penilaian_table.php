<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran')->nullOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();

            // --- Periode Penilaian ---
            $table->enum('jenis', ['Mingguan', 'Bulanan', 'Semester'])->default('Mingguan');
            $table->date('tanggal')->nullable();                    
            $table->date('tanggal_akhir')->nullable();               

            // --- Data Nilai & Narasi ---
            $table->json('data_nilai')->nullable();                  
            $table->json('narasi_per_tujuan')->nullable();          
            $table->text('catatan')->nullable();
            $table->json('fotos')->nullable();                      

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
