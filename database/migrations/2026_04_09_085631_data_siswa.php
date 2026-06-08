<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();

            // --- Identitas Siswa ---
            $table->string('nama_lengkap');
            $table->string('nama_panggilan')->nullable();
            $table->string('nomor_induk')->nullable();
            $table->string('nisn')->nullable();
            $table->string('jenis_kelamin');                   
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('agama');
            $table->string('anak_ke')->nullable();             

            // --- Orang Tua & Kontak ---
            $table->string('nama_ayah')->nullable();
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('no_hp')->nullable();

            // --- Alamat ---
            $table->string('alamat_jalan')->nullable();
            $table->string('alamat_kecamatan')->nullable();
            $table->string('alamat_kabupaten')->nullable();
            $table->string('alamat_provinsi')->nullable();

            // --- Tumbuh Kembang ---
            $table->float('bb')->nullable();                  
            $table->float('tb')->nullable();                   
            $table->float('lk')->nullable();                  

            // --- Kehadiran (akumulasi/awal) ---
            $table->integer('total_hadir')->default(0);
            $table->integer('total_sakit')->default(0);
            $table->integer('total_izin')->default(0);
            $table->integer('total_alpha')->default(0);

            $table->foreignId('wali_murid_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
