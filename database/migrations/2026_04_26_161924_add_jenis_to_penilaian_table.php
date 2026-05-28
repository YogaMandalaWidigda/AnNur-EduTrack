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
        Schema::table('penilaian', function (Blueprint $table) {
            $table->enum('jenis', ['Mingguan', 'Bulanan', 'Semester'])->default('Mingguan')->after('guru_id');
            $table->date('tanggal')->nullable()->after('jenis'); // Untuk bulanan (Y-m-01), mingguan (start date)
            $table->date('tanggal_akhir')->nullable()->after('tanggal'); // Khusus mingguan
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penilaian', function (Blueprint $table) {
            $table->dropColumn(['jenis', 'tanggal', 'tanggal_akhir']);
        });
    }
};
