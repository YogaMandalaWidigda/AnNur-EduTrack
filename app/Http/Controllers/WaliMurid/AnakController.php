<?php

namespace App\Http\Controllers\WaliMurid;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Penilaian;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AnakController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $anak = Siswa::where('wali_murid_id', $user->id)
            ->with(['kelas.tahun_ajaran'])
            ->get();

        return Inertia::render('WaliMurid/Anak/Index', [
            'anak' => $anak,
        ]);
    }
}


