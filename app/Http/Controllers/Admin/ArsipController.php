<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $query = TahunAjaran::where('is_active', false);

        if ($request->has('search') && $request->search != '') {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->has('kurikulum') && $request->kurikulum != '') {
            $query->where('nama_kurikulum', $request->kurikulum);
        }

        $years = $query->orderBy('nama', 'desc')->get();

        return Inertia::render('Admin/Arsip/Index', [
            'years' => $years,
            'filters' => $request->only(['search', 'kurikulum'])
        ]);
    }

    public function show(Request $request, $id)
    {
        $year = TahunAjaran::findOrFail($id);
        
        $classesQuery = Kelas::where('tahun_ajaran_id', $id)
            ->with(['guru', 'siswas'])
            ->withCount('siswas');

        if ($request->has('search') && $request->search != '') {
            $classesQuery->where('nama', 'like', '%' . $request->search . '%');
        }

        $classes = $classesQuery->get();

        return Inertia::render('Admin/Arsip/Show', [
            'year' => $year,
            'classes' => $classes,
            'filters' => $request->only(['search'])
        ]);
    }

    public function detailKelas(Request $request, $yearId, $kelasId)
    {
        $year = TahunAjaran::findOrFail($yearId);
        
        $kelas = Kelas::with(['guru', 'siswas' => function($q) use ($request) {
            if ($request->has('search') && $request->search != '') {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%');
            }
        }])->findOrFail($kelasId);
        
        $penilaian = \App\Models\Penilaian::where('kelas_id', $kelasId)
            ->where('tahun_ajaran_id', $yearId)
            ->get()
            ->keyBy('siswa_id');

        $raports = \App\Models\Raport::where('kelas_id', $kelasId)
            ->where('tahun_ajaran_id', $yearId)
            ->get()
            ->keyBy('siswa_id');
            
        $curriculum = app(\App\Services\CurriculumService::class)->build($kelasId, $yearId);

        return Inertia::render('Admin/Arsip/KelasDetail', [
            'year' => $year,
            'kelas' => $kelas,
            'penilaian' => $penilaian,
            'raports' => $raports,
            'curriculumItems' => $curriculum['flat'],
            'curriculumSections' => $curriculum['sections'],
            'filters' => $request->only(['search'])
        ]);
    }
}


