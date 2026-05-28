<?php

namespace App\Http\Controllers\WaliMurid;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class BerandaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $anak = Siswa::where('wali_murid_id', $user->id)
            ->with(['kelas.tahun_ajaran'])
            ->get();

        return Inertia::render('WaliMurid/Beranda', [
            'anak' => $anak,
        ]);
    }
}


