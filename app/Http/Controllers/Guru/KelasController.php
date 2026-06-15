<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $user = Auth::user();

        $activeYear = \App\Models\TahunAjaran::where('is_active', true)->first();
        
        $kelasList = $activeYear ? Kelas::with(['tahun_ajaran'])
            ->where(function ($q) use ($user) {
                $q->where('guru_id', $user->id)
                  ->orWhere('guru_pendamping_id', $user->id);
            })
            ->where('tahun_ajaran_id', $activeYear->id)
            ->get() : collect();

        $kelasId = $request->get('kelas_id');
        $validKelasIds = $kelasList->pluck('id')->toArray();
        if (!$kelasId || !in_array($kelasId, $validKelasIds)) {
            $kelasId = $kelasList->first()?->id;
        }

        $kelas = null;
        $siswas = collect();

        if ($kelasId) {
            $kelas = Kelas::with('tahun_ajaran')->findOrFail($kelasId);
            $search = $request->get('search');
            
            $siswas = $kelas->siswas()->with('wali_murid')
                ->when($search, function($q) use ($search) {
                    $q->where(function($sub) use ($search) {
                        $sub->where('nama_lengkap', 'like', '%' . $search . '%')
                            ->orWhere('nomor_induk', 'like', '%' . $search . '%');
                    });
                })
                ->orderBy('nama_lengkap', $request->get('sort', 'asc'))
                ->paginate(10)->withQueryString();
        }

        return Inertia::render('Guru/Kelas/Index', [
            'kelasList' => $kelasList,
            'kelas'     => $kelas,
            'kelasId'   => (int) $kelasId,
            'siswas'    => $siswas,
            'filters'   => [
                'search' => $request->get('search'),
                'sort' => $request->get('sort', 'asc'),
                'kelas_id' => $kelasId,
            ],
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


