<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $semuaKelas = Kelas::all();
        if ($semuaKelas->isEmpty()) return;
        
        $kelasByName = $semuaKelas->groupBy('nama');
        $siswas = SeedData::students();

        foreach ($siswas as $data) {
            $waliEmail = SeedData::guardianEmail($data['wali_nama']);
            $wali    = User::where('email', $waliEmail)->first();
            
            $kelasOptions = $kelasByName->get($data['kelas']);
            $kelasId = $kelasOptions ? $kelasOptions->random()->id : null;

            if ($wali && $kelasId) {
                $siswa = Siswa::updateOrCreate(
                    [
                        'nama_lengkap'  => $data['nama'],
                        'tanggal_lahir' => $data['tgl'],
                    ],
                    [
                        'nama_panggilan'   => $data['panggilan'],
                        'nomor_induk'      => $data['ni'],
                        'nisn'             => $data['nisn'],
                        'jenis_kelamin'    => $data['jk'],
                        'tempat_lahir'     => $data['tpt'],
                        'agama'            => $data['agama'],
                        'nama_ayah'        => $data['ayah'],
                        'pekerjaan_ayah'   => $data['pekerjaan_ayah'],
                        'nama_ibu'         => $data['ibu'],
                        'pekerjaan_ibu'    => $data['pekerjaan_ibu'],
                        'anak_ke'          => $data['anak_ke'],
                        'no_hp'            => $data['no_hp'],
                        'alamat_jalan'     => $data['jalan'],
                        'alamat_kecamatan' => $data['kecamatan'],
                        'alamat_kabupaten' => $data['kabupaten'],
                        'alamat_provinsi'  => $data['provinsi'],
                        'total_hadir'      => 120 - ($data['alpha'] + $data['izin'] + $data['sakit']),
                        'total_alpha'      => $data['alpha'],
                        'total_izin'       => $data['izin'],
                        'total_sakit'      => $data['sakit'],
                        'bb'               => $data['bb'],
                        'tb'               => $data['tb'],
                        'lk'               => $data['lk'],
                        'wali_murid_id'    => $wali->id,
                    ]
                );

                DB::table('kelas_siswa')->updateOrInsert(
                    ['siswa_id' => $siswa->id, 'kelas_id' => $kelasId],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }
        }
    }
}
