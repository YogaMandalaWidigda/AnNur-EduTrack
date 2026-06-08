<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $query = Kelas::with(['tahun_ajaran', 'guru', 'guru_pendamping', 'siswas']);

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('tahun_ajaran_id')) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }

        $classes = $query->paginate(10)->withQueryString();
        
        $activeYear = TahunAjaran::where('is_active', true)->first();
        $academicYears = $activeYear ? collect([$activeYear]) : TahunAjaran::all();
        
        // Available Teachers (not assigned to any class in active year)
        $assignedTeacherIds = Kelas::where('tahun_ajaran_id', $activeYear->id ?? 0)
            ->get()
            ->flatMap(function($c) {
                return [$c->guru_id, $c->guru_pendamping_id];
            })
            ->filter()
            ->unique();

        $teachers = User::role('guru')
            ->whereNotIn('id', $assignedTeacherIds)
            ->get();

        // Send all students with their classes to allow frontend to filter dynamically based on the selected class's year
        $allStudents = \App\Models\Siswa::with('kelas:id,tahun_ajaran_id')->get();

        return Inertia::render('Admin/Kelas/Index', [
            'classes' => $classes,
            'academicYears' => $academicYears,
            'allAcademicYears' => TahunAjaran::all(),
            'teachers' => $teachers,
            'allStudents' => $allStudents,
            'filters' => $request->only(['search', 'tahun_ajaran_id'])
        ]);
    }

    public function assignStudent(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id'
        ]);

        $class = Kelas::findOrFail($id);
        
        // Cek apakah siswa sudah punya kelas di tahun ajaran yang sama
        $alreadyInClass = \DB::table('kelas_siswa')
            ->join('kelas', 'kelas_siswa.kelas_id', '=', 'kelas.id')
            ->where('kelas_siswa.siswa_id', $request->siswa_id)
            ->where('kelas.tahun_ajaran_id', $class->tahun_ajaran_id)
            ->exists();

        if ($alreadyInClass) {
            return back()->with('error', 'Siswa ini sudah terdaftar di kelas lain pada tahun ajaran yang sama.');
        }

        $class->siswas()->syncWithoutDetaching([$request->siswa_id]);

        return back()->with('success', 'Siswa berhasil ditambahkan ke kelas.');
    }

    public function removeStudent(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id'
        ]);

        $class = Kelas::findOrFail($id);
        $class->siswas()->detach($request->siswa_id);

        return back()->with('success', 'Siswa berhasil dikeluarkan dari kelas.');
    }

    public function store(Request $request)
    {
        // Daftar nama kelas yang diizinkan
        $allowedNama = ['A1', 'A2', 'A3', 'B1', 'B2'];

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                Rule::in($allowedNama),
                Rule::unique('kelas')->where(function ($query) use ($request) {
                    return $query->where('tahun_ajaran_id', $request->tahun_ajaran_id)
                                 ->where('semester', $request->semester);
                })
            ],
            'semester'        => 'required|integer|in:1,2',
            'fase'            => 'nullable|string|max:100',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'guru_id'            => 'nullable|exists:users,id',
            'guru_pendamping_id' => 'nullable|exists:users,id'
        ], [
            'nama.in'     => 'Nama kelas harus salah satu dari: A1, A2, A3, B1, B2.',
            'nama.unique' => 'Kelas ' . $request->nama . ' sudah ada di tahun ajaran dan semester yang dipilih.'
        ]);

        if ($request->filled('guru_id') && $request->guru_id === $request->guru_pendamping_id) {
            return back()->withErrors(['guru_pendamping_id' => 'Guru pendamping tidak boleh sama dengan guru wali.']);
        }

        Kelas::create($validated);

        return back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $class = Kelas::findOrFail($id);

        // Daftar nama kelas yang diizinkan
        $allowedNama = ['A1', 'A2', 'A3', 'B1', 'B2'];

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                Rule::in($allowedNama),
                Rule::unique('kelas')->where(function ($query) use ($request) {
                    return $query->where('tahun_ajaran_id', $request->tahun_ajaran_id)
                                 ->where('semester', $request->semester);
                })->ignore($id)
            ],
            'semester'        => 'required|integer|in:1,2',
            'fase'            => 'nullable|string|max:100',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'guru_id'            => 'nullable|exists:users,id',
            'guru_pendamping_id' => 'nullable|exists:users,id'
        ], [
            'nama.in'     => 'Nama kelas harus salah satu dari: A1, A2, A3, B1, B2.',
            'nama.unique' => 'Kelas ' . $request->nama . ' sudah ada di tahun ajaran dan semester yang dipilih.'
        ]);

        if ($request->filled('guru_id') && $request->guru_id === $request->guru_pendamping_id) {
            return back()->withErrors(['guru_pendamping_id' => 'Guru pendamping tidak boleh sama dengan guru wali.']);
        }

        $class->update($validated);

        return back()->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $class = Kelas::findOrFail($id);
        $class->delete();
        return back()->with('success', 'Kelas berhasil dihapus.');
    }
}


