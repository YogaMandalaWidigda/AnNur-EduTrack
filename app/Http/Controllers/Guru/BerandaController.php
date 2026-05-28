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
        
        // Ambil kelas yang diampu guru ini (bisa multiple, meski biasanya 1)
        $kelasList = Kelas::where(function ($q) use ($user) {
            $q->where('guru_id', $user->id)
              ->orWhere('guru_pendamping_id', $user->id);
        })->with(['tahun_ajaran', 'siswas'])->get();

        $selectedKelas = $kelasList->first();
        $siswaIds = [];
        
        if ($selectedKelas) {
            $siswaIds = $selectedKelas->siswas->pluck('id')->toArray();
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
        ];

        return Inertia::render('Guru/Beranda', [
            'stats' => $stats,
            'kelas' => $selectedKelas,
        ]);
    }
}


