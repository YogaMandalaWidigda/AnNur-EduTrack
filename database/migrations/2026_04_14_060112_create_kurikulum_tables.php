<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tema_pembelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->string('nama');
            $table->string('jenis')->default('Intrakurikuler');     
            $table->string('semester');                            
            $table->timestamps();
        });

        Schema::create('elemen_pembelajaran', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        Schema::create('tujuan_pembelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tema_pembelajaran_id')->constrained('tema_pembelajaran')->cascadeOnDelete();
            $table->foreignId('elemen_id')->nullable()->constrained('elemen_pembelajaran')->nullOnDelete();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tujuan_pembelajaran');
        Schema::dropIfExists('elemen_pembelajaran');
        Schema::dropIfExists('tema_pembelajaran');
    }
};
