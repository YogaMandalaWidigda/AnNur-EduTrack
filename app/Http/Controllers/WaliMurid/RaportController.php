<?php

namespace App\Http\Controllers\WaliMurid;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Raport;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class RaportController extends Controller
{
    /**
     * Wali murid melihat raport anak yang sudah dipublikasikan.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $anakList = Siswa::where('wali_murid_id', $user->id)
            ->with(['kelas.tahun_ajaran'])
            ->get();

        if ($anakList->isEmpty()) {
            return Inertia::render('WaliMurid/Raport/Index', [
                'anakList'   => [],
                'raportList' => [],
            ]);
        }

        $anakId = $request->get('anak_id', $anakList->first()->id);
        $anak = $anakList->firstWhere('id', $anakId);

        // Hanya tampilkan raport yang sudah dipublikasikan
        $raportList = Raport::where('siswa_id', $anakId)
            ->where('status', 'published')
            ->with(['kelas', 'tahun_ajaran'])
            ->orderByDesc('created_at')
            ->get();

        return Inertia::render('WaliMurid/Raport/Index', [
            'anakList'   => $anakList,
            'selectedAnak' => $anak,
            'raportList' => $raportList,
            'filters'    => $request->only(['anak_id']),
        ]);
    }
}
