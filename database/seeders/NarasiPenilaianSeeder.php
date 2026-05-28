<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TujuanPembelajaran;
use App\Models\NarasiPenilaian;

class NarasiPenilaianSeeder extends Seeder
{
    /**
     * Seeder narasi penilaian per tujuan per nilai 1-5.
     * Template narasi ini bisa diedit admin melalui menu Narasi Penilaian.
     *
     * Skala nilai:
     * 1 = Belum Berkembang (BB)
     * 2 = Mulai Berkembang (MB)
     * 3 = Berkembang Sesuai Harapan (BSH)
     * 4 = Berkembang Sangat Baik (BSB)
     * 5 = Sangat Menonjol / Melebihi Harapan
     */
    public function run(): void
    {
        $tujuans = TujuanPembelajaran::with('elemen')->get();

        if ($tujuans->isEmpty()) {
            $this->command->warn('Tidak ada tujuan pembelajaran. Jalankan seeder tujuan pembelajaran terlebih dahulu.');
            return;
        }

        foreach ($tujuans as $tp) {
            $elemen = strtolower($tp->elemen?->nama ?? 'umum');
            $templates = $this->getTemplateByElemen($elemen);

            foreach ([1, 2, 3, 4, 5] as $nilai) {
                NarasiPenilaian::updateOrCreate(
                    [
                        'tujuan_pembelajaran_id' => $tp->id,
                        'nilai' => $nilai,
                    ],
                    ['narasi' => $templates[$nilai]]
                );
            }
        }

        $this->command->info('Narasi penilaian berhasil dibuat untuk ' . $tujuans->count() . ' tujuan pembelajaran.');
    }

    /**
     * Ambil template narasi berdasarkan kategori elemen pembelajaran.
     */
    private function getTemplateByElemen(string $elemen): array
    {
        // Template untuk elemen yang mengandung kata kunci tertentu
        if (str_contains($elemen, 'nilai') || str_contains($elemen, 'agama') || str_contains($elemen, 'moral')) {
            return [
                1 => 'Ananda belum menunjukkan pemahaman dan pengamalan nilai-nilai agama dan moral dalam kegiatan sehari-hari. Membutuhkan bimbingan intensif dari guru dan orang tua.',
                2 => 'Ananda mulai menunjukkan pemahaman nilai-nilai agama dan moral dengan bimbingan guru. Perlu terus dilatih dan dikuatkan dalam praktik sehari-hari.',
                3 => 'Ananda sudah mampu menunjukkan pemahaman dan pengamalan nilai-nilai agama dan moral sesuai dengan harapan perkembangan usianya.',
                4 => 'Ananda sangat baik dalam memahami dan mengamalkan nilai-nilai agama dan moral. Seringkali menjadi contoh yang baik bagi teman-temannya.',
                5 => 'Ananda menunjukkan pemahaman dan pengamalan nilai-nilai agama dan moral yang sangat menonjol dan melebihi harapan. Menjadi teladan positif di kelas.',
            ];
        }

        if (str_contains($elemen, 'fisik') || str_contains($elemen, 'motorik')) {
            return [
                1 => 'Ananda belum menunjukkan perkembangan motorik yang optimal. Perlu latihan fisik yang lebih teratur dan bimbingan khusus dari guru.',
                2 => 'Ananda mulai menunjukkan perkembangan kemampuan motorik dengan bantuan dan dorongan dari guru.',
                3 => 'Ananda menunjukkan perkembangan fisik dan motorik yang sesuai dengan harapan perkembangan usianya.',
                4 => 'Ananda menunjukkan perkembangan fisik dan motorik yang sangat baik, aktif bergerak dan koordinasi tubuh yang baik.',
                5 => 'Ananda menunjukkan kemampuan fisik dan motorik yang sangat menonjol, terampil, dan melebihi harapan perkembangan usianya.',
            ];
        }

        if (str_contains($elemen, 'kognitif') || str_contains($elemen, 'berpikir') || str_contains($elemen, 'sains')) {
            return [
                1 => 'Ananda belum menunjukkan kemampuan berpikir kognitif yang diharapkan. Memerlukan pendekatan pembelajaran yang lebih individual dan bervariasi.',
                2 => 'Ananda mulai menunjukkan kemampuan berpikir dan kognitif dengan bimbingan guru. Perlu dirangsang lebih lanjut.',
                3 => 'Ananda menunjukkan kemampuan kognitif yang berkembang sesuai harapan, mampu berpikir dan menyelesaikan masalah sederhana.',
                4 => 'Ananda menunjukkan kemampuan berpikir kognitif yang sangat baik, aktif bertanya dan mampu menyelesaikan masalah dengan mandiri.',
                5 => 'Ananda menunjukkan kemampuan kognitif yang sangat menonjol, kreatif dalam berpikir dan mampu menghubungkan berbagai konsep dengan baik.',
            ];
        }

        if (str_contains($elemen, 'bahasa') || str_contains($elemen, 'literasi')) {
            return [
                1 => 'Ananda belum menunjukkan kemampuan berbahasa yang optimal. Perlu stimulasi bahasa yang lebih intensif di rumah dan di sekolah.',
                2 => 'Ananda mulai menunjukkan kemampuan berbahasa dan berkomunikasi dengan bantuan guru. Kosakata perlu terus dikembangkan.',
                3 => 'Ananda menunjukkan kemampuan berbahasa dan berkomunikasi yang baik sesuai dengan perkembangan usianya.',
                4 => 'Ananda menunjukkan kemampuan bahasa yang sangat baik, ekspresif dalam berkomunikasi dan memiliki kosakata yang luas.',
                5 => 'Ananda sangat menonjol dalam kemampuan bahasa dan literasi. Mampu mengekspresikan diri dengan sangat baik dan percaya diri.',
            ];
        }

        if (str_contains($elemen, 'sosial') || str_contains($elemen, 'emosional') || str_contains($elemen, 'emosi')) {
            return [
                1 => 'Ananda belum menunjukkan perkembangan sosial-emosional yang stabil. Membutuhkan bimbingan khusus dalam mengelola emosi dan berinteraksi dengan teman.',
                2 => 'Ananda mulai menunjukkan perkembangan sosial-emosional dengan bantuan guru. Perlu terus dilatih dalam berinteraksi dan mengelola emosi.',
                3 => 'Ananda menunjukkan perkembangan sosial-emosional yang baik, mampu berinteraksi dan mengelola emosi sesuai harapan.',
                4 => 'Ananda menunjukkan perkembangan sosial-emosional yang sangat baik, ramah, dan mampu bekerja sama dengan teman-temannya.',
                5 => 'Ananda menunjukkan perkembangan sosial-emosional yang sangat menonjol. Memiliki empati tinggi, mudah berteman, dan menjadi pemimpin yang baik di kelas.',
            ];
        }

        if (str_contains($elemen, 'seni') || str_contains($elemen, 'kreativitas') || str_contains($elemen, 'musik')) {
            return [
                1 => 'Ananda belum menunjukkan minat dan kemampuan dalam bidang seni. Perlu lebih banyak stimulasi dan kesempatan berekspresi.',
                2 => 'Ananda mulai menunjukkan minat dalam kegiatan seni dengan bimbingan guru. Perlu terus diberi kesempatan berkreasi.',
                3 => 'Ananda menunjukkan kemampuan dan apresiasi seni yang sesuai dengan perkembangan usianya.',
                4 => 'Ananda menunjukkan kemampuan seni yang sangat baik, ekspresif dan kreatif dalam berkarya.',
                5 => 'Ananda sangat menonjol dalam bidang seni, memiliki kreativitas tinggi dan mampu menghasilkan karya yang unik dan beragam.',
            ];
        }

        // Template umum (default)
        return [
            1 => 'Ananda belum mencapai indikator perkembangan yang diharapkan pada aspek ini. Memerlukan bimbingan dan pendampingan yang lebih intensif.',
            2 => 'Ananda mulai menunjukkan perkembangan pada aspek ini namun masih memerlukan bimbingan dan dorongan dari guru maupun orang tua.',
            3 => 'Ananda menunjukkan perkembangan yang sesuai dengan harapan pada aspek ini. Terus pertahankan dan kembangkan.',
            4 => 'Ananda menunjukkan perkembangan yang sangat baik pada aspek ini. Pertahankan dan tingkatkan terus prestasi yang sudah dicapai.',
            5 => 'Ananda sangat menonjol dan melebihi harapan pada aspek ini. Kemampuan yang luar biasa dan patut dibanggakan.',
        ];
    }
}
