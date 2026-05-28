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

        // Guru melihat kelas di mana dia menjadi guru utama atau pendamping
        $kelas = Kelas::with(['tahun_ajaran', 'siswas'])
            ->where(function ($q) use ($user) {
                $q->where('guru_id', $user->id)
                  ->orWhere('guru_pendamping_id', $user->id);
            })
            ->get();

        return Inertia::render('Guru/Kelas/Index', [
            'kelas' => $kelas,
        ]);
    }

    public function show($id)
    {
        $user = Auth::user();

        $kelas = Kelas::with(['tahun_ajaran', 'siswas', 'guru', 'guru_pendamping'])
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


