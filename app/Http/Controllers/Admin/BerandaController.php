<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Penilaian;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TimelinePost;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class BerandaController extends Controller
{
    public function index()
    {
        $activeYear   = TahunAjaran::where('is_active', true)->first();
        $activeYearId = $activeYear?->id ?? 0;

        // ── Statistik Utama ────────────────────────────────────────────────
        $stats = [
            'total_siswa'     => Siswa::count(),
            'total_guru'      => User::role('guru')->count(),
            'total_kelas'     => Kelas::where('tahun_ajaran_id', $activeYearId)->count(),
            'total_wali'      => User::role('wali_murid')->count(),
            'active_year'     => $activeYear?->nama ?? 'Tidak Ada Tahun Aktif',
            'tahun_ajaran_id' => $activeYearId,
            'siswa_aktif'     => Siswa::whereHas('kelas', fn($q) => $q->where('tahun_ajaran_id', $activeYearId))->count(),
        ];

        // ── Distribusi Jenis Kelamin Siswa ─────────────────────────────────
        $genderDist = Siswa::select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->get()
            ->mapWithKeys(fn($row) => [$row->jenis_kelamin ?? 'Tidak Diketahui' => $row->total]);

        // ── Siswa Per Kelas (Tahun Aktif) ──────────────────────────────────
        $kelasData = Kelas::where('tahun_ajaran_id', $activeYearId)
            ->withCount('siswas')
            ->get()
            ->map(fn($k) => ['nama' => $k->nama, 'jumlah' => $k->siswas_count]);

        // ── Rekap Presensi Bulan Ini ───────────────────────────────────────
        $presensiMonth = Presensi::whereBetween('tanggal', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn($r) => [ucfirst($r->status) => $r->total]);

        // ── Tren Presensi 7 Hari Terakhir ──────────────────────────────────
        $tren7Hari = collect(range(6, 0))->map(function ($daysBack) {
            $date = Carbon::now()->subDays($daysBack);
            return [
                'label' => $date->translatedFormat('D, d M'),
                'hadir' => Presensi::whereDate('tanggal', $date)->where('status', 'hadir')->count(),
                'alpha' => Presensi::whereDate('tanggal', $date)->where('status', 'alpha')->count(),
            ];
        });

        // ── Aktivitas Terbaru (Timeline Posts) ────────────────────────────
        $recentTimeline = TimelinePost::with(['user:id,name', 'kelas:id,nama'])
            ->latest()
            ->take(5)
            ->get()
            ->map(fn($p) => [
                'id'         => $p->id,
                'judul'      => $p->judul,
                'tipe'       => $p->tipe,
                'kelas'      => $p->kelas?->nama ?? '-',
                'guru'       => $p->user?->name  ?? '-',
                'created_at' => $p->created_at->diffForHumans(),
                'published'  => $p->is_published,
            ]);

        // ── Jumlah Penilaian Per Jenis ─────────────────────────────────────
        $penilaianJenis = Penilaian::where('tahun_ajaran_id', $activeYearId)
            ->select('jenis', DB::raw('count(*) as total'))
            ->groupBy('jenis')
            ->get()
            ->mapWithKeys(fn($r) => [ucfirst($r->jenis) => $r->total]);

        // ── Daftar Kelas (Shortcut di Dashboard) ──────────────────────────
        $kelasList = Kelas::where('tahun_ajaran_id', $activeYearId)
            ->with(['guru:id,name', 'siswas:id,nama_lengkap,nama_panggilan,total_hadir,total_sakit,total_izin,total_alpha'])
            ->withCount('siswas')
            ->get()
            ->map(fn($k) => [
                'id'    => $k->id,
                'nama'  => $k->nama,
                'guru'  => $k->guru?->name ?? '-',
                'siswa' => $k->siswas_count,
                'siswas_list' => $k->siswas->map(fn($s) => [
                    'nama_lengkap' => $s->nama_lengkap,
                    'nama_panggilan' => $s->nama_panggilan,
                    'total_hadir' => $s->total_hadir,
                    'total_sakit' => $s->total_sakit,
                    'total_izin' => $s->total_izin,
                    'total_alpha' => $s->total_alpha,
                ])
            ]);

        $jenisProgress = request('jenis_progress', 'Mingguan');
        $bulan = request('bulan', now()->format('Y-m'));
        $minggu = request('minggu', $this->getCurrentWeekNumber());

        $progressData = Kelas::where('tahun_ajaran_id', $activeYearId)
            ->with(['guru:id,name', 'siswas:id,nama_lengkap,nama_panggilan'])
            ->withCount('siswas')
            ->get()
            ->map(function ($kelas) use ($jenisProgress, $bulan, $minggu, $activeYearId) {
                if ($jenisProgress === 'Mingguan') {
                    [$tanggalMulai, $tanggalAkhir] = $this->getWeekRange($bulan, $minggu);
                    $dinilaiIds = Penilaian::where('kelas_id', $kelas->id)
                        ->where('jenis', 'Mingguan')
                        ->where('tanggal', $tanggalMulai)
                        ->where('tanggal_akhir', $tanggalAkhir)
                        ->pluck('siswa_id')
                        ->toArray();
                } elseif ($jenisProgress === 'Bulanan') {
                    $tanggalMulai = \Carbon\Carbon::parse($bulan . '-01')->startOfMonth()->toDateString();
                    $tanggalAkhir = \Carbon\Carbon::parse($bulan . '-01')->endOfMonth()->toDateString();
                    $dinilaiIds = Penilaian::where('kelas_id', $kelas->id)
                        ->where('jenis', 'Bulanan')
                        ->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])
                        ->pluck('siswa_id')
                        ->toArray();
                } else { // Raport
                    $dinilaiIds = \App\Models\Raport::where('kelas_id', $kelas->id)
                        ->where('tahun_ajaran_id', $activeYearId)
                        ->where('status', 'published')
                        ->pluck('siswa_id')
                        ->toArray();
                }

                $siswaDinilai = count($dinilaiIds);

                $detailSiswa = $kelas->siswas->map(function($s) use ($dinilaiIds) {
                    return [
                        'nama_lengkap' => $s->nama_lengkap,
                        'nama_panggilan' => $s->nama_panggilan ?? explode(' ', $s->nama_lengkap)[0],
                        'status' => in_array($s->id, $dinilaiIds) ? 'Sudah' : 'Belum'
                    ];
                })->values()->toArray();

                $totalSiswa = $kelas->siswas_count;
                $persentaseSudah = $totalSiswa > 0 ? round(($siswaDinilai / $totalSiswa) * 100, 1) : 0;
                $persentaseBelum = $totalSiswa > 0 ? 100 - $persentaseSudah : 0;

                return [
                    'id' => $kelas->id,
                    'nama_kelas' => $kelas->nama,
                    'guru' => $kelas->guru?->name ?? '-',
                    'total_siswa' => $totalSiswa,
                    'sudah_dinilai' => $siswaDinilai,
                    'belum_dinilai' => $totalSiswa - $siswaDinilai,
                    'detail_siswa' => $detailSiswa,
                    'persentase_sudah' => $persentaseSudah,
                    'persentase_belum' => $persentaseBelum,
                ];
            });

        $progress_filters = [
            'jenis_progress' => $jenisProgress,
            'bulan' => $bulan,
            'minggu' => (int) $minggu,
        ];

        return Inertia::render('Admin/Beranda', compact(
            'stats', 'genderDist', 'kelasData', 'presensiMonth',
            'tren7Hari', 'penilaianJenis', 'recentTimeline', 'kelasList', 'progressData', 'progress_filters'
        ));
    }

    /**
     * Hitung minggu ke-berapa saat ini dalam bulan (berdasarkan standard 7 hari).
     */
    private function getCurrentWeekNumber(): int
    {
        $day = now()->day;
        if ($day <= 7) return 1;
        if ($day <= 14) return 2;
        if ($day <= 21) return 3;
        if ($day <= 28) return 4;
        return 5;
    }

    /**
     * Hitung rentang tanggal dari bulan (YYYY-MM) dan minggu ke-N.
     */
    private function getWeekRange(string $bulan, int $minggu): array
    {
        $startOfMonth = \Carbon\Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        
        $startDay = ($minggu - 1) * 7 + 1;
        $startDate = $startOfMonth->copy()->day(min($startDay, $endOfMonth->day));
        
        $endDate = $startDate->copy()->addDays(6);
        if ($endDate->gt($endOfMonth)) {
            $endDate = $endOfMonth->copy();
        }
        
        return [
            $startDate->toDateString(),
            $endDate->toDateString()
        ];
    }
}
