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
            ['is_active' => false, 'nama_kurikulum' => 'Kurikulum K13 PAUD']
        );
        
        TahunAjaran::updateOrCreate(
            ['nama' => '2024/2025'],
            ['is_active' => true, 'nama_kurikulum' => 'Kurikulum Merdeka PAUD']
        );
    }
}
