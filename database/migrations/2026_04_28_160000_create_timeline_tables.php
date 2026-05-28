<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timeline_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->enum('tipe', ['sekolah', 'kelas'])->default('sekolah');
            $table->string('judul');
            $table->text('konten');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('timeline_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('timeline_post_id')->constrained('timeline_posts')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->enum('tipe', ['image', 'video'])->default('image');
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('timeline_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('timeline_post_id')->constrained('timeline_posts')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('komentar');
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timeline_comments');
        Schema::dropIfExists('timeline_media');
        Schema::dropIfExists('timeline_posts');
    }
};
