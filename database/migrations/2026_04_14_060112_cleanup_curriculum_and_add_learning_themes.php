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
        // 1. Remove Kurikulum dependency from Penilaian
        if (Schema::hasTable('penilaian')) {
            Schema::table('penilaian', function (Blueprint $table) {
                if (Schema::hasColumn('penilaian', 'kurikulum_id')) {
                    // Drop foreign key first
                    $table->dropForeign(['kurikulum_id']);
                    $table->dropColumn('kurikulum_id');
                }
            });
        }

        // 2. Drop Kurikulum table
        Schema::dropIfExists('kurikulum');

        // 3. Create Tema Pembelajaran table
        Schema::create('tema_pembelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->onDelete('cascade');
            $table->string('nama');
            $table->string('semester'); // Ganjil / Genap
            $table->timestamps();
        });

        // 4. Create Tujuan Pembelajaran table
        Schema::create('tujuan_pembelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tema_pembelajaran_id')->constrained('tema_pembelajaran')->onDelete('cascade');
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tujuan_pembelajaran');
        Schema::dropIfExists('tema_pembelajaran');
        
        Schema::create('kurikulum', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->boolean('is_active')->default(false);
            $table->json('aspek_penilaian');
            $table->json('skala_penilaian');
            $table->timestamps();
        });

        Schema::table('penilaian', function (Blueprint $table) {
            $table->unsignedBigInteger('kurikulum_id')->nullable();
        });
    }
};
