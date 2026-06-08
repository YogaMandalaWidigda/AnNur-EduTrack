<?php

namespace App\Http\Controllers\WaliMurid;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TujuanPembelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PerkembanganAnakController extends Controller
{
    public function index(Request $request)
    {
        $user     = Auth::user();
        $anakList = Siswa::where('wali_murid_id', $user->id)
            ->with(['kelas.tahun_ajaran'])
            ->get();

        if ($anakList->isEmpty()) {
            return Inertia::render('WaliMurid/PerkembanganAnak/Index', [
                'anakList'          => [],
                'selectedAnak'      => null,
                'penilaianMingguan' => [],
                'curriculumItems'   => [],
                'filters'           => [],
                'grafikData'        => [],
            ]);
        }

        $anakId      = $request->get('anak_id', session('parent_selected_anak_id'));
        $anak        = $anakId ? $anakList->firstWhere('id', $anakId) : null;

        $activeYear    = TahunAjaran::where('is_active', true)->first();
        $tahunAjaranId = $request->get('tahun_ajaran_id', $activeYear?->id);
        $kelas         = $anak?->kelas()->where('tahun_ajaran_id', $tahunAjaranId)->first();
        $bulan         = $request->get('bulan', now()->format('Y-m'));

        $penilaianMingguan = collect();
        $penilaianBulanan  = null;
        $raportSemester    = null;
        $curriculumItems   = collect();

        if ($kelas && $anak) {
            $penilaianMingguan = Penilaian::where('siswa_id', $anak->id)
                ->where('kelas_id', $kelas->id)
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->where('jenis', 'Mingguan')
                ->whereRaw("DATE_FORMAT(tanggal, '%Y-%m') = ?", [$bulan])
                ->orderBy('tanggal')
                ->get()
                ->map(function ($p) use ($kelas) {
                    $p->narasi_detail = $this->buildNarasiDetail($p->data_nilai ?? [], $kelas->id);
                    return $p;
                });

            $penilaianBulanan = Penilaian::where('siswa_id', $anak->id)
                ->where('kelas_id', $kelas->id)
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->where('jenis', 'Bulanan')
                ->whereRaw("DATE_FORMAT(tanggal, '%Y-%m') = ?", [$bulan])
                ->first();

            if ($penilaianBulanan) {
                $penilaianBulanan->narasi_detail = $this->buildNarasiDetail($penilaianBulanan->data_nilai ?? [], $kelas->id);
            }

            $raportSemester = \App\Models\Raport::where('siswa_id', $anak->id)
                ->where('kelas_id', $kelas->id)
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->where('status', 'published')
                ->first();

            $tujuanList      = $this->getTujuanList($kelas->id);
            $curriculumItems = $tujuanList
                ->groupBy(fn($t) => $t->elemen->nama ?? 'Umum')
                ->map(fn($g) => $g->map(fn($t) => [
                    'id'      => $t->id,
                    'tujuan'  => $t->deskripsi,
                    'narasis' => $t->narasis->keyBy('nilai')->map(fn($n) => $n->narasi),
                ])->values());
        }

        // Grafik perkembangan: rata-rata skor per penilaian mingguan
        $grafikData = collect();
        if ($kelas && $anak) {
            $grafikData = Penilaian::where('siswa_id', $anak->id)
                ->where('kelas_id', $kelas->id)
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->where('jenis', 'Mingguan')
                ->orderBy('tanggal')
                ->get()
                ->map(fn($p) => array_merge(
                    ['tanggal' => $p->tanggalLabel()],
                    $p->kalkulasiSkor()
                ))
                ->filter(fn($item) => $item['rata_rata'] > 0)
                ->values();
        }

        return Inertia::render('WaliMurid/PerkembanganAnak/Index', [
            'anakList'          => $anakList,
            'selectedAnak'      => $anak,
            'kelas'             => $kelas,
            'penilaianMingguan' => $penilaianMingguan,
            'penilaianBulanan'  => $penilaianBulanan,
            'raportSemester'    => $raportSemester,
            'curriculumItems'   => $curriculumItems,
            'activeYear'        => $activeYear,
            'filters'           => $request->only(['anak_id', 'tahun_ajaran_id', 'bulan']),
            'bulan'             => $bulan,
            'grafikData'        => $grafikData,
        ]);
    }

    // ── Private ───────────────────────────────────────────────────────────────

    /**
     * Ambil daftar tujuan pembelajaran untuk kelas tertentu beserta relasi elemen & narasi.
     */
    private function getTujuanList(int $kelasId)
    {
        return TujuanPembelajaran::where(fn($q) => $q->where('kelas_id', $kelasId)->orWhereNull('kelas_id'))
            ->with(['elemen', 'narasis'])
            ->get();
    }

    /**
     * Bangun detail narasi per tujuan berdasarkan nilai yang diberikan.
     */
    private function buildNarasiDetail(array $dataNilai, int $kelasId): array
    {
        $result     = [];
        $tujuanList = $this->getTujuanList($kelasId);

        foreach ($tujuanList as $tp) {
            $elemenNama = $tp->elemen->nama ?? 'Umum';
            $nilai      = $dataNilai[$elemenNama][$tp->deskripsi] ?? null;
            if ($nilai === null) continue;

            $result[$tp->id] = [
                'tujuan' => $tp->deskripsi,
                'elemen' => $elemenNama,
                'nilai'  => $nilai,
                'narasi' => $tp->narasis->firstWhere('nilai', $nilai)?->narasi,
            ];
        }

        return $result;
    }
}
