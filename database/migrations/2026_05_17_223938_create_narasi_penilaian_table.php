<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('narasi_penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tujuan_pembelajaran_id')
                  ->constrained('tujuan_pembelajaran')
                  ->cascadeOnDelete();
            $table->tinyInteger('nilai')->unsigned();   
            $table->text('narasi');
            $table->timestamps();

            $table->unique(['tujuan_pembelajaran_id', 'nilai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('narasi_penilaian');
    }
};
