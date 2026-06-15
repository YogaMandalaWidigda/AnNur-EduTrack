<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Penilaian;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $activeYear = TahunAjaran::where('is_active', true)->first();
        $activeYearId = $activeYear?->id;

        // Ambil kelas yang diampu guru ini (bisa multiple, meski biasanya 1) pada tahun ajaran aktif
        $kelasList = $activeYearId ? Kelas::where(function ($q) use ($user) {
            $q->where('guru_id', $user->id)
              ->orWhere('guru_pendamping_id', $user->id);
        })->where('tahun_ajaran_id', $activeYearId)
          ->with(['tahun_ajaran', 'siswas.wali_murid'])->get() : collect();

        $selectedKelas = $kelasList->first();
        $siswaIds = [];
        
        if ($selectedKelas) {
            $siswaIds = $selectedKelas->siswas->pluck('id')->toArray();

            $bulanStr = now()->format('Y-m');
            $minggu = $this->getCurrentWeekNumber();
            [$tanggalMulaiMinggu, $tanggalAkhirMinggu] = $this->getWeekRange($bulanStr, $minggu);
            $awalBulan = now()->startOfMonth()->toDateString();
            $activeYearId = TahunAjaran::where('is_active', true)->first()?->id;

            $selectedKelas->siswas->transform(function ($siswa) use ($tanggalMulaiMinggu, $tanggalAkhirMinggu, $awalBulan, $activeYearId, $selectedKelas) {
                $siswa->status_mingguan = \App\Models\Penilaian::where('siswa_id', $siswa->id)
                    ->where('kelas_id', $selectedKelas->id)
                    ->where('jenis', 'Mingguan')
                    ->where('tanggal', $tanggalMulaiMinggu)
                    ->exists();

                $mingguanCount = \App\Models\Penilaian::where('siswa_id', $siswa->id)
                    ->where('kelas_id', $selectedKelas->id)
                    ->where('jenis', 'Mingguan')
                    ->whereBetween('tanggal', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
                    ->count();

                $totalMinggu = now()->endOfMonth()->day > 28 ? 5 : 4;

                $bulananExists = \App\Models\Penilaian::where('siswa_id', $siswa->id)
                    ->where('kelas_id', $selectedKelas->id)
                    ->where('jenis', 'Bulanan')
                    ->where('tanggal', $awalBulan)
                    ->exists();

                $siswa->status_bulanan = $bulananExists && ($mingguanCount >= $totalMinggu);

                $raport = \App\Models\Raport::where('siswa_id', $siswa->id)
                    ->where('kelas_id', $selectedKelas->id)
                    ->where('tahun_ajaran_id', $activeYearId)
                    ->first();
                
                $siswa->status_semester = $raport ? $raport->status : 'belum';
                
                return $siswa;
            });
        }

        // Stats
        $stats = [
            'total_siswa' => count($siswaIds),
            'presensi_hari_ini' => Presensi::whereIn('siswa_id', $siswaIds)
                ->where('tanggal', now()->toDateString())
                ->count(),
            'total_alpa_bulan_ini' => Presensi::whereIn('siswa_id', $siswaIds)
                ->where('status', 'Alpha')
                ->whereMonth('tanggal', now()->month)
                ->count(),
            'penilaian_selesai' => Penilaian::whereIn('siswa_id', $siswaIds)
                ->where('tahun_ajaran_id', TahunAjaran::where('is_active', true)->first()?->id)
                ->count(),
            'active_year' => TahunAjaran::where('is_active', true)->first()?->nama ?? '-',
            'kelas_nama' => $selectedKelas ? $selectedKelas->nama : '-',
        ];

        return Inertia::render('Guru/Beranda', [
            'stats' => $stats,
            'kelas' => $selectedKelas,
        ]);
    }

    private function getCurrentWeekNumber(): int
    {
        $day = now()->day;
        if ($day <= 7) return 1;
        if ($day <= 14) return 2;
        if ($day <= 21) return 3;
        if ($day <= 28) return 4;
        return 5;
    }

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

