<?php

namespace App\Http\Controllers\WaliMurid;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Penilaian;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\TujuanPembelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PenilaianController extends Controller
{
    /**
     * Wali murid melihat penilaian mingguan anak beserta narasi.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Ambil semua anak dari wali murid ini
        $anakList = Siswa::where('wali_murid_id', $user->id)
            ->with(['kelas.tahun_ajaran'])
            ->get();

        if ($anakList->isEmpty()) {
            return Inertia::render('WaliMurid/Penilaian/Index', [
                'anakList'          => [],
                'selectedAnak'      => null,
                'penilaianMingguan' => [],
                'curriculumItems'   => [],
                'filters'           => [],
            ]);
        }

        $anakId = $request->get('anak_id', $anakList->first()->id);
        $anak = $anakList->firstWhere('id', $anakId);

        $activeYear = TahunAjaran::where('is_active', true)->first();
        $tahunAjaranId = $request->get('tahun_ajaran_id', $activeYear?->id);

        // Ambil kelas aktif siswa
        $kelas = $anak?->kelas()->where('tahun_ajaran_id', $tahunAjaranId)->first();

        // Ambil semua penilaian mingguan anak ini
        $penilaianMingguan = collect();
        $curriculumItems = collect();
        $bulan = $request->get('bulan', now()->format('Y-m'));

        if ($kelas && $anak) {
            $penilaianMingguan = Penilaian::where('siswa_id', $anak->id)
                ->where('kelas_id', $kelas->id)
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->where('jenis', 'Mingguan')
                ->whereRaw("DATE_FORMAT(tanggal, '%Y-%m') = ?", [$bulan])
                ->orderBy('tanggal')
                ->get()
                ->map(function ($p) use ($kelas) {
                    // Attach narasi per tujuan ke setiap penilaian
                    $p->narasi_detail = $this->buildNarasiDetail($p->data_nilai ?? [], $kelas->id);
                    return $p;
                });

            // Tujuan pembelajaran
            $tujuanList = TujuanPembelajaran::where(function($q) use ($kelas) {
                $q->where('kelas_id', $kelas->id)->orWhereNull('kelas_id');
            })->with(['elemen', 'narasis'])->get();

            $curriculumItems = $tujuanList->groupBy(fn($t) => $t->elemen->nama ?? 'Umum')
                ->map(fn($g) => $g->map(fn($t) => [
                    'id'      => $t->id,
                    'tujuan'  => $t->deskripsi,
                    'narasis' => $t->narasis->keyBy('nilai')->map(fn($n) => $n->narasi),
                ])->values());
        }

        return Inertia::render('WaliMurid/Penilaian/Index', [
            'anakList'          => $anakList,
            'selectedAnak'      => $anak,
            'kelas'             => $kelas,
            'penilaianMingguan' => $penilaianMingguan,
            'curriculumItems'   => $curriculumItems,
            'activeYear'        => $activeYear,
            'filters'           => $request->only(['anak_id', 'tahun_ajaran_id', 'bulan']),
            'bulan'             => $bulan,
        ]);
    }

    /**
     * Bangun detail narasi per tujuan berdasarkan nilai yang diberikan.
     */
    private function buildNarasiDetail(array $dataNilai, int $kelasId): array
    {
        $result = [];
        $tujuanList = TujuanPembelajaran::where(function($q) use ($kelasId) {
            $q->where('kelas_id', $kelasId)->orWhereNull('kelas_id');
        })->with(['elemen', 'narasis'])->get();

        foreach ($tujuanList as $tp) {
            $elemenNama = $tp->elemen->nama ?? 'Umum';
            $nilai = $dataNilai[$elemenNama][$tp->deskripsi] ?? null;
            if ($nilai !== null) {
                $narasi = $tp->narasis->firstWhere('nilai', $nilai)?->narasi;
                $result[$tp->id] = [
                    'tujuan' => $tp->deskripsi,
                    'elemen' => $elemenNama,
                    'nilai'  => $nilai,
                    'narasi' => $narasi,
                ];
            }
        }

        return $result;
    }
}
