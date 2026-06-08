<?php

namespace Database\Seeders;

use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        TahunAjaran::updateOrCreate(
            ['nama' => '2022/2023'],
            ['nama_kurikulum' => 'Kurikulum K13 PAUD', 'is_active' => false]
        );
        TahunAjaran::updateOrCreate(
            ['nama' => '2023/2024'],
            ['nama_kurikulum' => 'Kurikulum Merdeka', 'is_active' => false]
        );
        TahunAjaran::updateOrCreate(
            ['nama' => '2024/2025'],
            ['nama_kurikulum' => 'Kurikulum Merdeka', 'is_active' => true]
        );
    }
}
