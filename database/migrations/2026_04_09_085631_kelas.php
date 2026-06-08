<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->tinyInteger('semester')->default(1)->comment('1 = Semester 1, 2 = Semester 2');
            $table->string('fase')->nullable()->default('Fase Fondasi')->comment('Fase kurikulum, misal: Fase Fondasi');
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete()->comment('Guru Utama');
            $table->foreignId('guru_pendamping_id')->nullable()->constrained('users')->nullOnDelete()->comment('Guru Pendamping');

            $table->unique(['nama', 'tahun_ajaran_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
