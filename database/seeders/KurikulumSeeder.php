<?php

namespace Database\Seeders;

use App\Models\TemaPembelajaran;
use App\Models\ElemenPembelajaran;
use App\Models\TujuanPembelajaran;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class KurikulumSeeder extends Seeder
{
    public function run(): void
    {
        $academicYears = TahunAjaran::all();
        
        foreach ($academicYears as $ta) {
            if ($ta->nama_kurikulum === 'Kurikulum Merdeka PAUD') {
                $this->seedMerdeka($ta);
            } elseif ($ta->nama_kurikulum === 'Kurikulum K13 PAUD') {
                $this->seedK13($ta);
            }
        }
    }

    private function seedMerdeka($ta)
    {
        $themes = [
            [
                'nama' => 'Aku Sayang Bumi (Eksplorasi Lingkungan)',
                'jenis' => 'Intrakurikuler',
                'semester' => 'Ganjil',
                'objectives' => [
                    ['elemen' => 'Nilai Agama dan Budi Pekerti', 'deskripsi' => 'Mengenal dan percaya kepada Tuhan Yang Maha Esa melalui ciptaan-Nya'],
                    ['elemen' => 'Nilai Agama dan Budi Pekerti', 'deskripsi' => 'Menunjukkan sikap menyayangi sesama makhluk ciptaan Tuhan'],
                    ['elemen' => 'Jati Diri', 'deskripsi' => 'Menunjukkan kemampuan menjaga kebersihan diri dan kelestarian lingkungan sekitar'],
                    ['elemen' => 'Dasar-dasar Literasi, Matematika, Sains, Teknologi, Rekayasa, dan Seni', 'deskripsi' => 'Mengenal berbagai macam tanaman dan hewan di sekitar sekolah'],
                    ['elemen' => 'Dasar-dasar Literasi, Matematika, Sains, Teknologi, Rekayasa, dan Seni', 'deskripsi' => 'Mampu berkomunikasi dengan baik secara lisan mengekspresikan rasa kagum terhadap alam']
                ]
            ],
            [
                'nama' => 'Aku Cinta Indonesia (Kearifan Lokal)',
                'jenis' => 'Intrakurikuler',
                'semester' => 'Ganjil',
                'objectives' => [
                    ['elemen' => 'Nilai Agama dan Budi Pekerti', 'deskripsi' => 'Membiasakan diri bersikap santun dan saling menghargai perbedaan'],
                    ['elemen' => 'Jati Diri', 'deskripsi' => 'Mengenal identitas diri dan bangga akan keunikan budaya daerahnya'],
                    ['elemen' => 'Dasar-dasar Literasi, Matematika, Sains, Teknologi, Rekayasa, dan Seni', 'deskripsi' => 'Mengenal simbol-simbol negara dan lagu kebangsaan Indonesia']
                ]
            ],
            [
                'nama' => 'Kita Semua Bersaudara (Toleransi & Kebhinekaan)',
                'jenis' => 'Intrakurikuler',
                'semester' => 'Genap',
                'objectives' => [
                    ['elemen' => 'Nilai Agama dan Budi Pekerti', 'deskripsi' => 'Melakukan ibadah bersama teman dengan saling bertoleransi'],
                    ['elemen' => 'Jati Diri', 'deskripsi' => 'Membangun hubungan sosial secara sehat dan menunjukkan rasa empati kepada sesama'],
                    ['elemen' => 'Dasar-dasar Literasi, Matematika, Sains, Teknologi, Rekayasa, dan Seni', 'deskripsi' => 'Mengungkapkan gagasan, ide, dan perasaan menggunakan kosakata yang terus bertambah']
                ]
            ],
            [
                'nama' => 'Imajinasi dan Kreativitasku (Pentas Seni & Kreasi)',
                'jenis' => 'Kokurikuler',
                'semester' => 'Genap',
                'objectives' => [
                    ['elemen' => 'Jati Diri', 'deskripsi' => 'Menunjukkan sikap mandiri, percaya diri, dan pantang menyerah dalam berkarya'],
                    ['elemen' => 'Dasar-dasar Literasi, Matematika, Sains, Teknologi, Rekayasa, dan Seni', 'deskripsi' => 'Mengenal berbagai bentuk geometri, simbol angka, dan pola warna'],
                    ['elemen' => 'Dasar-dasar Literasi, Matematika, Sains, Teknologi, Rekayasa, dan Seni', 'deskripsi' => 'Mengekspresikan diri secara bebas kreatif melalui media gambar, musik, dan gerak tari']
                ]
            ]
        ];

        $this->processThemes($ta, $themes);
    }

    private function seedK13($ta)
    {
        $themes = [
            [
                'nama' => 'Diriku (Identitas Diri)',
                'jenis' => 'Intrakurikuler',
                'semester' => 'Ganjil',
                'objectives' => [
                    ['elemen' => 'Nilai Agama dan Moral', 'deskripsi' => 'Mengenal Tuhan melalui ciptaan-Nya di lingkungan rumah'],
                    ['elemen' => 'Fisik Motorik', 'deskripsi' => 'Melakukan gerakan tubuh secara terkoordinasi untuk melatih kelenturan'],
                    ['elemen' => 'Kognitif', 'deskripsi' => 'Mengenal benda-benda berdasarkan bentuk, warna, dan ukuran'],
                    ['elemen' => 'Bahasa', 'deskripsi' => 'Memahami bahasa reseptif dengan mendengarkan cerita guru'],
                    ['elemen' => 'Sosial Emosional', 'deskripsi' => 'Menunjukkan sikap mandiri dan disiplin waktu'],
                    ['elemen' => 'Seni', 'deskripsi' => 'Menunjukkan karya seni rupa sederhana menggunakan bahan alam']
                ]
            ],
            [
                'nama' => 'Keluargaku (Anggota Keluarga)',
                'jenis' => 'Intrakurikuler',
                'semester' => 'Ganjil',
                'objectives' => [
                    ['elemen' => 'Nilai Agama dan Moral', 'deskripsi' => 'Membiasakan berdoa sebelum dan sesudah melakukan kegiatan bersama keluarga'],
                    ['elemen' => 'Sosial Emosional', 'deskripsi' => 'Menunjukkan sikap kerjasama dan tolong menolong antar anggota keluarga'],
                    ['elemen' => 'Bahasa', 'deskripsi' => 'Mengungkapkan bahasa secara verbal santun kepada orang tua']
                ]
            ],
            [
                'nama' => 'Lingkunganku (Sekolah Tercinta)',
                'jenis' => 'Intrakurikuler',
                'semester' => 'Genap',
                'objectives' => [
                    ['elemen' => 'Fisik Motorik', 'deskripsi' => 'Melatih motorik halus dengan melipat, menggunting, dan menempel'],
                    ['elemen' => 'Kognitif', 'deskripsi' => 'Mampu memecahkan masalah sederhana sehari-hari di kelas'],
                    ['elemen' => 'Seni', 'deskripsi' => 'Menampilkan pertunjukan menyanyi lagu anak-anak secara berkelompok']
                ]
            ]
        ];

        $this->processThemes($ta, $themes);
    }

    private function processThemes($ta, $themes)
    {
        foreach ($themes as $themeData) {
            $tema = TemaPembelajaran::updateOrCreate(
                [
                    'tahun_ajaran_id' => $ta->id,
                    'nama' => $themeData['nama'],
                    'semester' => $themeData['semester']
                ],
                ['jenis' => $themeData['jenis']]
            );

            foreach ($themeData['objectives'] as $obj) {
                $elemen = ElemenPembelajaran::firstOrCreate(['nama' => $obj['elemen']]);
                
                TujuanPembelajaran::updateOrCreate(
                    [
                        'tema_pembelajaran_id' => $tema->id,
                        'elemen_id' => $elemen->id,
                        'deskripsi' => $obj['deskripsi'],
                    ]
                );
            }
        }
    }
}
