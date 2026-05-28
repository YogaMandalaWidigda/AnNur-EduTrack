<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NarasiPenilaian;
use App\Models\TujuanPembelajaran;
use App\Models\ElemenPembelajaran;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NarasiPenilaianController extends Controller
{
    /**
     * Tampilkan daftar narasi per tujuan per nilai 1-5.
     */
    public function index(Request $request)
    {
        // Ambil semua tujuan pembelajaran dengan elemen dan narasi-nya
        $tujuanList = TujuanPembelajaran::with(['elemen', 'narasis'])
            ->get()
            ->groupBy(function ($item) {
                return $item->elemen->nama ?? 'Umum';
            })
            ->map(function ($group) {
                return $group->map(function ($item) {
                    return [
                        'id'      => $item->id,
                        'tujuan'  => $item->deskripsi,
                        'elemen'  => $item->elemen->nama ?? 'Umum',
                        'narasis' => $item->narasis->map(fn($n) => [
                            'id'     => $n->id,
                            'nilai'  => $n->nilai,
                            'narasi' => $n->narasi,
                        ])->keyBy('nilai'),
                    ];
                })->values();
            });

        return Inertia::render('Admin/NarasiPenilaian/Index', [
            'tujuanList' => $tujuanList,
        ]);
    }

    /**
     * Simpan atau update narasi untuk satu tujuan + nilai.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tujuan_pembelajaran_id' => 'required|exists:tujuan_pembelajaran,id',
            'nilai'                  => 'required|integer|min:1|max:5',
            'narasi'                 => 'required|string|max:1000',
        ]);

        NarasiPenilaian::updateOrCreate(
            [
                'tujuan_pembelajaran_id' => $request->tujuan_pembelajaran_id,
                'nilai'                  => $request->nilai,
            ],
            ['narasi' => $request->narasi]
        );

        return redirect()->back()->with('success', 'Narasi penilaian berhasil disimpan.');
    }

    /**
     * Update narasi yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $narasi = NarasiPenilaian::findOrFail($id);

        $request->validate([
            'narasi' => 'required|string|max:1000',
        ]);

        $narasi->update(['narasi' => $request->narasi]);

        return redirect()->back()->with('success', 'Narasi penilaian berhasil diperbarui.');
    }

    /**
     * Hapus narasi.
     */
    public function destroy($id)
    {
        NarasiPenilaian::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Narasi penilaian berhasil dihapus.');
    }
}
