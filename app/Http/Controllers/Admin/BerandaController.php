<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;
use App\Models\TahunAjaran;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Penilaian;
use App\Models\TimelinePost;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BerandaController extends Controller
{
    public function index()
    {
        $activeYear = TahunAjaran::where('is_active', true)->first();
        $activeYearId = $activeYear?->id ?? 0;

        // ── Statistik Utama ──────────────────────────────────────────────
        $totalSiswa  = Siswa::count();
        $totalGuru   = User::role('guru')->count();
        $totalKelas  = Kelas::where('tahun_ajaran_id', $activeYearId)->count();
        $totalWali   = User::role('wali_murid')->count();

        // ── Distribusi Jenis Kelamin Siswa ────────────────────────────────
        $genderDist = Siswa::select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->get()
            ->mapWithKeys(fn ($row) => [$row->jenis_kelamin ?? 'Tidak Diketahui' => $row->total]);

        // ── Siswa Per Kelas (Tahun Aktif) ─────────────────────────────────
        $kelasData = Kelas::where('tahun_ajaran_id', $activeYearId)
            ->withCount('siswas')
            ->get()
            ->map(fn ($k) => ['nama' => $k->nama, 'jumlah' => $k->siswas_count]);

        // ── Rekap Presensi Bulan Ini ──────────────────────────────────────
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth   = Carbon::now()->endOfMonth();

        $presensiMonth = Presensi::whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn ($r) => [ucfirst($r->status) => $r->total]);

        // ── Tren Presensi 7 Hari Terakhir ─────────────────────────────────
        $last7Days = collect(range(6, 0))->map(function ($daysBack) {
            $date = Carbon::now()->subDays($daysBack);
            $hadir = Presensi::whereDate('tanggal', $date)->where('status', 'hadir')->count();
            $alpha = Presensi::whereDate('tanggal', $date)->where('status', 'alpha')->count();
            return [
                'label' => $date->translatedFormat('D, d M'),
                'hadir' => $hadir,
                'alpha' => $alpha,
            ];
        });

        // ── Aktivitas Terbaru (Timeline Posts) ───────────────────────────
        $recentTimeline = TimelinePost::with(['user:id,name', 'kelas:id,nama'])
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($p) => [
                'id'         => $p->id,
                'judul'      => $p->judul,
                'tipe'       => $p->tipe,
                'kelas'      => $p->kelas?->nama ?? '-',
                'guru'       => $p->user?->name ?? '-',
                'created_at' => $p->created_at->diffForHumans(),
                'published'  => $p->is_published,
            ]);

        // ── Jumlah Penilaian Per Jenis ─────────────────────────────────
        $penilaianJenis = Penilaian::where('tahun_ajaran_id', $activeYearId)
            ->select('jenis', DB::raw('count(*) as total'))
            ->groupBy('jenis')
            ->get()
            ->mapWithKeys(fn ($r) => [ucfirst($r->jenis) => $r->total]);

        // ── Kelas terbaru (Shortcut) ──────────────────────────────────────
        $kelasList = Kelas::where('tahun_ajaran_id', $activeYearId)
            ->with(['guru:id,name'])
            ->withCount('siswas')
            ->get()
            ->map(fn ($k) => [
                'id'    => $k->id,
                'nama'  => $k->nama,
                'guru'  => $k->guru?->name ?? '-',
                'siswa' => $k->siswas_count,
            ]);

        return Inertia::render('Admin/Beranda', [
            'stats' => [
                'total_siswa'    => $totalSiswa,
                'total_guru'     => $totalGuru,
                'total_kelas'    => $totalKelas,
                'total_wali'     => $totalWali,
                'active_year'    => $activeYear?->nama ?? 'Tidak Ada Tahun Aktif',
                'tahun_ajaran_id'=> $activeYearId,
            ],
            'genderDist'      => $genderDist,
            'kelasData'       => $kelasData,
            'presensiMonth'   => $presensiMonth,
            'tren7Hari'       => $last7Days,
            'penilaianJenis'  => $penilaianJenis,
            'recentTimeline'  => $recentTimeline,
            'kelasList'       => $kelasList,
        ]);
    }
}
