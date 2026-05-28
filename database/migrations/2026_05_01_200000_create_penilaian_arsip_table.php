<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel arsip untuk menyimpan riwayat penilaian mingguan & bulanan
     * yang di-overwrite oleh penilaian terbaru.
     */
    public function up(): void
    {
        Schema::create('penilaian_arsip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penilaian_id')->nullable()->constrained('penilaian')->nullOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran')->nullOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('jenis', ['Mingguan', 'Bulanan', 'Semester'])->default('Mingguan');
            $table->date('tanggal')->nullable();
            $table->date('tanggal_akhir')->nullable();
            $table->json('data_nilai')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamp('archived_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_arsip');
    }
};
