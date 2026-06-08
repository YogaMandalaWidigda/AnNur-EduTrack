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
        $tahunAjarans = TahunAjaran::all();

        if ($tahunAjarans->isNotEmpty()) {
            $gurus = User::role('guru')->get();
            
            $kelasData = [
                ['nama' => 'A1', 'guru_idx' => 0, 'pendamping_idx' => 1],
                ['nama' => 'A2', 'guru_idx' => 2, 'pendamping_idx' => 3],
                ['nama' => 'A3', 'guru_idx' => 4, 'pendamping_idx' => 5],
                ['nama' => 'B1', 'guru_idx' => 6, 'pendamping_idx' => 7],
                ['nama' => 'B2', 'guru_idx' => 8, 'pendamping_idx' => 9],
            ];

            foreach ($tahunAjarans as $ta) {
                foreach ($kelasData as $data) {
                    $guru = $gurus[$data['guru_idx']] ?? null;
                    $pendamping = $gurus[$data['pendamping_idx']] ?? null;

                    if ($guru) {
                        Kelas::updateOrCreate(
                            [
                                'nama' => $data['nama'], 
                                'tahun_ajaran_id' => $ta->id
                            ],
                            [
                                'semester' => 1,
                                'fase' => 'Fase Fondasi',
                                'guru_id' => $guru->id,
                                'guru_pendamping_id' => $pendamping ? $pendamping->id : null,
                            ]
                        );
                    }
                }
            }
        }
    }
}
