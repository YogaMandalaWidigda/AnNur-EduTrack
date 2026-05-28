<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel raport menyimpan rekap akhir semester per siswa per kelas per tahun ajaran.
     * Data diisi otomatis dari summary penilaian bulanan, tapi bisa diedit manual oleh guru/admin.
     */
    public function up(): void
    {
        Schema::create('raport', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran')->nullOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();

            // Rekap penilaian semester: {elemenNama: {tujuanDeskripsi: nilai}}
            $table->json('data_nilai')->nullable();

            // Narasi yang ditampilkan per tujuan (bisa diedit manual): {tujuanId: "narasi teks"}
            $table->json('narasi_per_tujuan')->nullable();

            // Catatan umum guru untuk raport
            $table->text('catatan_guru')->nullable();

            // Rekap presensi semester
            $table->integer('total_hadir')->default(0);
            $table->integer('total_sakit')->default(0);
            $table->integer('total_izin')->default(0);
            $table->integer('total_alpha')->default(0);

            // Status: draft / final / published
            $table->enum('status', ['draft', 'final', 'published'])->default('draft');

            // Foto dokumentasi raport (array path)
            $table->json('fotos')->nullable();

            $table->timestamps();

            $table->unique(['siswa_id', 'kelas_id', 'tahun_ajaran_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raport');
    }
};
