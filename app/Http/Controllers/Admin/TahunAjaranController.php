<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TahunAjaranController extends Controller
{
    public function index(Request $request)
    {
        $academicYears = TahunAjaran::withCount('temas')
            ->when($request->search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('nama_kurikulum', 'like', "%{$search}%");
            })
            ->orderBy('nama', $request->sort === 'asc' ? 'asc' : 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/TahunAjaran/Index', [
            'academicYears' => $academicYears,
            'filters' => $request->only(['search', 'sort'])
        ]);
    }

    /**
     * Menyimpan data tahun ajaran baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nama_kurikulum' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        $this->ensureSingleActiveYear($validated['is_active'] ?? false);

        TahunAjaran::create($validated);

        return back()->with('success', 'Tahun Ajaran berhasil ditambahkan.');
    }

    /**
     * Memperbarui data tahun ajaran yang sudah ada.
     */
    public function update(Request $request, TahunAjaran $tahun_ajaran)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nama_kurikulum' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        $this->ensureSingleActiveYear($validated['is_active'] ?? false, $tahun_ajaran->id);

        $tahun_ajaran->update($validated);

        return back()->with('success', 'Tahun Ajaran berhasil diperbarui.');
    }

    /**
     * Menghapus tahun ajaran beserta data terkaitnya.
     */
    public function destroy(TahunAjaran $tahun_ajaran)
    {
        $tahun_ajaran->delete();

        return back()->with('success', 'Tahun Ajaran berhasil dihapus.');
    }

    /**
     * Mengaktifkan atau menonaktifkan tahun ajaran secara cepat.
     */
    public function toggleActive(TahunAjaran $tahun_ajaran)
    {
        if (!$tahun_ajaran->is_active) {
            $this->ensureSingleActiveYear(true, $tahun_ajaran->id);
        }

        $tahun_ajaran->update(['is_active' => !$tahun_ajaran->is_active]);

        return back()->with('success', 'Status tahun ajaran berhasil diubah.');
    }

    /**
     * Helper Method: Menjaga agar maksimal hanya ada satu tahun ajaran yang aktif.
     * Jika ada tahun ajaran lain yang diset aktif, maka tahun ajaran lainnya akan dinonaktifkan.
     */
    private function ensureSingleActiveYear(bool $isActive, $excludeId = null)
    {
        if ($isActive) {
            $query = TahunAjaran::query();
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
            $query->update(['is_active' => false]);
        }
    }
}


