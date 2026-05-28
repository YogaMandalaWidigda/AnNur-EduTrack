<?php

namespace App\Http\Controllers\WaliMurid;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Penilaian;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LaporanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $anakIds = Siswa::where('wali_murid_id', $user->id)->pluck('id');
        
        $laporan = Penilaian::whereIn('siswa_id', $anakIds)
            ->with(['siswa', 'kelas', 'tahun_ajaran', 'kurikulum'])
            ->latest()
            ->get();

        return Inertia::render('WaliMurid/Laporan/Index', [
            'laporan' => $laporan,
        ]);
    }
}


