<?php

namespace Database\Seeders;

use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        TahunAjaran::updateOrCreate(
            ['nama' => '2023/2024'],
            ['nama_kurikulum' => 'Kurikulum Merdeka PAUD', 'is_active' => false]
        );
        TahunAjaran::updateOrCreate(
            ['nama' => '2024/2025'],
            ['nama_kurikulum' => 'Kurikulum Merdeka PAUD', 'is_active' => false]
        );
        TahunAjaran::updateOrCreate(
            ['nama' => '2025/2026'],
            ['nama_kurikulum' => 'Kurikulum Merdeka PAUD', 'is_active' => true]
        );
    }
}
