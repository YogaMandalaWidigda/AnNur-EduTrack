<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $activeYear = \App\Models\TahunAjaran::where('is_active', true)->first();
        
        $kelas = $activeYear ? Kelas::with(['tahun_ajaran', 'siswas.wali_murid'])
            ->where(function ($q) use ($user) {
                $q->where('guru_id', $user->id)
                  ->orWhere('guru_pendamping_id', $user->id);
            })
            ->where('tahun_ajaran_id', $activeYear->id)
            ->get() : collect();

        return Inertia::render('Guru/Kelas/Index', [
            'kelas' => $kelas,
        ]);
    }

    public function show($id)
    {
        $user = Auth::user();

        $kelas = Kelas::with(['tahun_ajaran', 'siswas.wali_murid', 'guru', 'guru_pendamping'])
            ->where(function ($q) use ($user) {
                $q->where('guru_id', $user->id)
                  ->orWhere('guru_pendamping_id', $user->id);
            })
            ->findOrFail($id);

        return Inertia::render('Guru/Kelas/Show', [
            'kelas' => $kelas,
        ]);
    }
}


