<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\Penilaian;
use App\Models\Raport;
use App\Services\CurriculumService;
use Faker\Factory as Faker;

class PenilaianDanRaportSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');
        $curriculumService = app(CurriculumService::class);
        $kelasAll = Kelas::with('siswas')->get();

        foreach ($kelasAll as $kelas) {
            // Pilih setengah siswa di setiap kelas
            $totalSiswa = $kelas->siswas->count();
            $halfCount = (int) ceil($totalSiswa / 2);
            $siswas = $kelas->siswas->take($halfCount);

            $curriculum = $curriculumService->build($kelas->id, $kelas->tahun_ajaran_id);
            $tujuanList = $curriculum['tujuanList'];

            foreach ($siswas as $siswa) {
                $dataNilai = [];
                $narasiPerTujuan = [];
                
                foreach ($tujuanList as $tp) {
                    $elemenNama = $tp->elemen->nama ?? 'Umum';
                    $tujuanDeskripsi = $tp->deskripsi;
                    
                    // Skor acak 3 atau 4 (Mampu / Sangat Mampu)
                    $skor = rand(3, 4); 
                    
                    if (!isset($dataNilai[$elemenNama])) {
                        $dataNilai[$elemenNama] = [];
                    }
                    $dataNilai[$elemenNama][$tujuanDeskripsi] = $skor;
                    
                    $narasi = $tp->narasis->firstWhere('nilai', $skor)?->narasi;
                    if ($narasi) {
                        $narasiPerTujuan[$tp->id] = $narasi;
                    }
                }

                // 1. Buat Penilaian Semester
                $penilaian = Penilaian::create([
                    'siswa_id'        => $siswa->id,
                    'kelas_id'        => $kelas->id,
                    'tahun_ajaran_id' => $kelas->tahun_ajaran_id,
                    'guru_id'         => $kelas->guru_id,
                    'jenis'           => 'Semester',
                    'tanggal'         => null,
                    'data_nilai'      => $dataNilai,
                    'narasi_per_tujuan' => $narasiPerTujuan,
                    'catatan'         => $faker->paragraph(3),
                ]);

                // 2. Buat Raport dan tetapkan status final/published agar bisa diunduh
                Raport::create([
                    'siswa_id'        => $siswa->id,
                    'kelas_id'        => $kelas->id,
                    'tahun_ajaran_id' => $kelas->tahun_ajaran_id,
                    'guru_id'         => $kelas->guru_id,
                    'data_nilai'      => $dataNilai,
                    'narasi_per_tujuan' => $narasiPerTujuan,
                    'catatan_guru'    => $penilaian->catatan,
                    'total_hadir'     => rand(80, 100),
                    'total_sakit'     => rand(0, 5),
                    'total_izin'      => rand(0, 3),
                    'total_alpha'     => rand(0, 1),
                    'status'          => 'published',
                ]);
                
                // 3. Tambahkan beberapa Penilaian Mingguan/Bulanan
                for ($i = 1; $i <= 3; $i++) {
                    Penilaian::create([
                        'siswa_id'        => $siswa->id,
                        'kelas_id'        => $kelas->id,
                        'tahun_ajaran_id' => $kelas->tahun_ajaran_id,
                        'guru_id'         => $kelas->guru_id,
                        'jenis'           => 'Mingguan',
                        'tanggal'         => now()->subWeeks(4 - $i)->format('Y-m-d'),
                        'tanggal_akhir'   => now()->subWeeks(4 - $i)->addDays(5)->format('Y-m-d'),
                        'data_nilai'      => $dataNilai,
                        'catatan'         => 'Catatan penilaian mingguan ke-' . $i . ' untuk ' . $siswa->nama_lengkap,
                    ]);
                }
            }
        }
    }
}
