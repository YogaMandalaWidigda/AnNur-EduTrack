<?php

namespace App\Http\Controllers\WaliMurid;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Raport;
use App\Models\TahunAjaran;
use App\Services\CurriculumService;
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

        $anakId = $request->get('anak_id', session('parent_selected_anak_id'));
        $anak = $anakId ? $anakList->firstWhere('id', $anakId) : null;

        // Hanya tampilkan raport yang sudah dipublikasikan
        $raportList = $anakId ? Raport::where('siswa_id', $anakId)
            ->where('status', 'published')
            ->with(['siswa', 'kelas.guru', 'tahun_ajaran'])
            ->orderByDesc('created_at')
            ->get() : [];

        if (count($raportList) > 0) {
            $curriculumService = app(CurriculumService::class);
            $raportList->each(function ($raport) use ($curriculumService) {
                $curriculum = $curriculumService->build((int) $raport->kelas_id, (int) $raport->tahun_ajaran_id);
                $raport->curriculum_sections = $curriculum['sections'];
            });
        }

        // Jika anak tidak ditemukan tetapi ada raport, gunakan siswa dari raport pertama
        if (!$anak && count($raportList) > 0) {
            $first = $raportList->first();
            if ($first && $first->siswa) {
                $anak = $first->siswa;
            }
        }

        // Normalize selected anak to an array structure similar to Beranda mapping
        $selectedAnakData = null;
        if ($anak) {
            $activeKelas = $anak->kelas->first() ?? null;
            $selectedAnakData = [
                'id' => $anak->id,
                'nama_lengkap' => $anak->nama_lengkap,
                'kelas_nama' => $activeKelas ? $activeKelas->nama : null,
                'tahun_ajaran_nama' => ($activeKelas && $activeKelas->tahun_ajaran) ? $activeKelas->tahun_ajaran->nama : null,
                'bb' => $anak->bb ?? null,
                'tb' => $anak->tb ?? null,
                'nisn' => $anak->nisn ?? null,
                'nomor_induk' => $anak->nomor_induk ?? null,
            ];
        }

        return Inertia::render('WaliMurid/Raport/Index', [
            'anakList'   => $anakList,
            'selectedAnak' => $selectedAnakData,
            'raportList' => $raportList,
            'curriculumSections' => [],
            'filters'    => $request->only(['anak_id']),
        ]);
    }
}
