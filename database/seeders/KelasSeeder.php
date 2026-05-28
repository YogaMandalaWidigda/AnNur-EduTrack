<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\User;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $taActive = TahunAjaran::where('is_active', true)->first();

        if ($taActive) {
            $gurus = User::role('guru')->get();
            
            $kelasData = [
                ['nama' => 'A1', 'guru_idx' => 0, 'pendamping_idx' => 1],
                ['nama' => 'A2', 'guru_idx' => 2, 'pendamping_idx' => 3],
                ['nama' => 'A3', 'guru_idx' => 4, 'pendamping_idx' => 5],
                ['nama' => 'B1', 'guru_idx' => 6, 'pendamping_idx' => 7],
                ['nama' => 'B2', 'guru_idx' => 8, 'pendamping_idx' => 9],
            ];

            foreach ($kelasData as $data) {
                $guru = $gurus[$data['guru_idx']] ?? null;
                $pendamping = $gurus[$data['pendamping_idx']] ?? null;

                if ($guru) {
                    Kelas::updateOrCreate(
                        [
                            'nama' => $data['nama'], 
                            'tahun_ajaran_id' => $taActive->id
                        ],
                        [
                            'guru_id' => $guru->id,
                            'guru_pendamping_id' => $pendamping ? $pendamping->id : null,
                        ]
                    );
                }
            }
        }
    }
}
