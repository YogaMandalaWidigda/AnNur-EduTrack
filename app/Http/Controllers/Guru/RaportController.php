<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Raport;
use App\Models\Penilaian;
use App\Models\Presensi;
use App\Models\TahunAjaran;
use App\Models\TujuanPembelajaran;
use App\Models\NarasiPenilaian;
use App\Services\CurriculumService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RaportController extends Controller
{
    /**
     * Daftar siswa dengan status raport per kelas & tahun ajaran.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $activeYear = TahunAjaran::where('is_active', true)->first();
        $selectedYearId = $request->get('tahun_ajaran_id', $activeYear?->id);
        $years = TahunAjaran::orderBy('nama', 'desc')->get();
        $selectedYear = TahunAjaran::find($selectedYearId) ?? $activeYear;

        $kelasList = Kelas::where(function ($q) use ($user) {
            $q->where('guru_id', $user->id)->orWhere('guru_pendamping_id', $user->id);
        })->where('tahun_ajaran_id', $selectedYear?->id)->with('tahun_ajaran')->get();

        $kelasId = $request->get('kelas_id');
        $validKelasIds = $kelasList->pluck('id')->toArray();
        if (!$kelasId || !in_array($kelasId, $validKelasIds)) {
            $kelasId = $kelasList->first()?->id;
        }

        $siswas = collect();
        $raportData = collect();
        $semesterPenilaianData = [];
        $kelas = null;

        if ($kelasId) {
            $kelas = Kelas::with(['tahun_ajaran'])->findOrFail($kelasId);
            $search = $request->get('search');
            
            $siswas = $kelas->siswas()
                ->when($search, function($q) use ($search) {
                    $q->where(function($sub) use ($search) {
                        $sub->where('nama_lengkap', 'like', '%' . $search . '%')
                            ->orWhere('nomor_induk', 'like', '%' . $search . '%');
                    });
                })
                ->orderBy('nama_lengkap', $request->get('sort', 'asc'))
                ->paginate(10)->withQueryString();

            // Hanya ambil raport untuk siswa di page ini
            $siswaIds = $siswas->pluck('id')->toArray();

            $raportData = Raport::where('kelas_id', $kelasId)
                ->where('tahun_ajaran_id', $selectedYear?->id)
                ->whereIn('siswa_id', $siswaIds)
                ->get()->keyBy('siswa_id');

            // Cek apakah tiap siswa sudah punya penilaian semester
            $semesterPenilaianData = Penilaian::where('kelas_id', $kelasId)
                ->where('tahun_ajaran_id', $selectedYear?->id)
                ->where('jenis', 'Semester')
                ->pluck('id', 'siswa_id')
                ->toArray();
        }

        return Inertia::render('Guru/Raport/Index', [
            'kelasList'             => $kelasList,
            'kelas'                 => $kelas,
            'kelasId'               => (int) $kelasId,
            'tahunAjaran'           => $selectedYear,
            'activeYear'            => $activeYear,
            'years'                 => $years,
            'siswas'                => $siswas,
            'raportData'            => $raportData,
            'semesterPenilaianData' => $semesterPenilaianData,
            'filters'               => $request->only(['kelas_id', 'tahun_ajaran_id']),
        ]);
    }

    /**
     * Tampilkan/Generate raport satu siswa.
     * Auto-generate dari data penilaian semester + presensi jika belum ada.
     */
    public function show(Request $request, $siswaId)
    {
        $user = Auth::user();
        $kelasId = $request->get('kelas_id');
        $tahunAjaranId = $request->get('tahun_ajaran_id');

        $kelas = Kelas::where(function ($q) use ($user) {
            $q->where('guru_id', $user->id)->orWhere('guru_pendamping_id', $user->id);
        })->with(['tahun_ajaran', 'siswas', 'guru'])->findOrFail($kelasId);

        $siswa = $kelas->siswas->firstWhere('id', $siswaId);
        abort_if(!$siswa, 404, 'Siswa tidak ditemukan di kelas ini.');

        $tahunAjaran = TahunAjaran::findOrFail($tahunAjaranId);

        // Ambil atau generate raport
        $raport = Raport::firstOrNew([
            'siswa_id'        => $siswaId,
            'kelas_id'        => $kelasId,
            'tahun_ajaran_id' => $tahunAjaranId,
        ]);

        $curriculum = app(CurriculumService::class)->build($kelasId, $tahunAjaranId);
        $tujuanList = $curriculum['tujuanList'];
        $curriculumItems = $curriculum['flat'];
        $curriculumSections = $curriculum['sections'];

        // Jika raport belum ada atau belum ada data nilai, generate dari penilaian semester
        $semesterPenilaian = Penilaian::where('siswa_id', $siswaId)
            ->where('kelas_id', $kelasId)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->where('jenis', 'Semester')
            ->first();

        // VALIDASI: Raport hanya bisa diakses/dibuat jika nilai semester sudah ada
        if (!$raport->exists && !$semesterPenilaian) {
            return redirect()
                ->route('guru.raport.index', ['kelas_id' => $kelasId, 'tahun_ajaran_id' => $tahunAjaranId])
                ->with('error', 'Raport belum dapat dibuat karena Penilaian Semester belum diisi.');
        }

        if (!$raport->exists || empty($raport->data_nilai)) {
            $raport->data_nilai = $semesterPenilaian?->data_nilai ?? [];
            $raport->catatan_guru = $semesterPenilaian?->catatan ?? '';

            // Ambil narasi dari penilaian semester yang sudah digabung otomatis
            $narasiSemester = $semesterPenilaian?->narasi_per_tujuan ?? [];
            $raport->narasi_per_tujuan = !empty($narasiSemester)
                ? $narasiSemester
                : $this->generateNarasiPerTujuan($raport->data_nilai ?? [], $tujuanList);
        }

            $raport->curriculum_sections = $curriculumSections;

        // Rekap presensi semester
        $presensiRekap = Presensi::where('siswa_id', $siswaId)
            ->where('kelas_id', $kelasId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $raport->total_hadir = $presensiRekap['Hadir'] ?? 0;
        $raport->total_sakit = $presensiRekap['Sakit'] ?? 0;
        $raport->total_izin  = $presensiRekap['Izin'] ?? 0;
        $raport->total_alpha = $presensiRekap['Alpha'] ?? 0;

        // Ambil semua penilaian bulanan untuk riwayat
        $penilaianBulanan = Penilaian::where('siswa_id', $siswaId)
            ->where('kelas_id', $kelasId)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->where('jenis', 'Bulanan')
            ->orderBy('tanggal')
            ->get();

        // Ambil penilaian mingguan untuk tampilan riwayat
        $penilaianMingguan = Penilaian::where('siswa_id', $siswaId)
            ->where('kelas_id', $kelasId)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->where('jenis', 'Mingguan')
            ->orderBy('tanggal')
            ->get();

        return Inertia::render('Guru/Raport/Show', [
            'siswa'             => $siswa,
            'kelas'             => $kelas,
            'tahunAjaran'       => $tahunAjaran,
            'raport'            => $raport->exists ? $raport : null,
            'raportDraft'       => $raport,
            'semesterPenilaian' => $semesterPenilaian,
            'curriculumItems'   => $curriculumItems,
            'curriculumSections'=> $curriculumSections,
            'penilaianBulanan'  => $penilaianBulanan,
            'penilaianMingguan' => $penilaianMingguan,
            'presensiRekap'     => [
                'hadir' => $raport->total_hadir,
                'sakit' => $raport->total_sakit,
                'izin'  => $raport->total_izin,
                'alpha' => $raport->total_alpha,
            ],
            'filters' => $request->only(['kelas_id', 'tahun_ajaran_id']),
        ]);
    }

    /**
     * Simpan/Update raport (guru/admin bisa edit).
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'siswa_id'          => 'required|exists:siswa,id',
            'kelas_id'          => 'required|exists:kelas,id',
            'tahun_ajaran_id'   => 'required|exists:tahun_ajaran,id',
            'data_nilai'        => 'nullable|array',
            'narasi_per_tujuan' => 'nullable|array',
            'catatan_guru'      => 'nullable|string|max:2000',
            'status'            => 'nullable|in:draft,final,published',
            'fotos'             => 'nullable|array',
            'fotos.*'           => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        Kelas::where(function ($q) use ($user) {
            $q->where('guru_id', $user->id)->orWhere('guru_pendamping_id', $user->id);
        })->findOrFail($request->kelas_id);

        // Upload foto baru
        $fotoPaths = [];
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                $fotoPaths[] = $foto->store('raport/fotos', 'public');
            }
        }

        $raport = Raport::firstOrNew([
            'siswa_id'        => $request->siswa_id,
            'kelas_id'        => $request->kelas_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
        ]);

        // Rekap presensi terkini
        $presensiRekap = Presensi::where('siswa_id', $request->siswa_id)
            ->where('kelas_id', $request->kelas_id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Gabung foto lama & baru
        $existingFotos = $raport->fotos ?? [];
        $allFotos = array_merge($existingFotos, $fotoPaths);

        $raport->fill([
            'guru_id'           => $user->id,
            'data_nilai'        => $request->data_nilai,
            'narasi_per_tujuan' => $request->narasi_per_tujuan,
            'catatan_guru'      => $request->catatan_guru,
            'status'            => $request->status ?? 'draft',
            'total_hadir'       => $presensiRekap['Hadir'] ?? 0,
            'total_sakit'       => $presensiRekap['Sakit'] ?? 0,
            'total_izin'        => $presensiRekap['Izin'] ?? 0,
            'total_alpha'       => $presensiRekap['Alpha'] ?? 0,
            'fotos'             => count($allFotos) ? $allFotos : null,
        ]);
        $raport->save();

        $queryStr = '?kelas_id=' . $request->kelas_id . '&tahun_ajaran_id=' . $request->tahun_ajaran_id;
        return redirect(route('guru.raport.show', $request->siswa_id) . $queryStr)
            ->with('success', 'Raport berhasil disimpan.');
    }

    /**
     * Publish raport (ubah status menjadi published).
     */
    public function publish(Request $request, $id)
    {
        $raport = Raport::findOrFail($id);
        $raport->update(['status' => 'published']);
        return redirect()->back()->with('success', 'Raport berhasil dipublikasikan ke wali murid.');
    }

    /**
     * Generate narasi per tujuan berdasarkan data nilai semester dan tabel narasi_penilaian.
     */
    private function generateNarasiPerTujuan(array $dataNilai, $tujuanList): array
    {
        $result = [];

        foreach ($tujuanList as $tp) {
            $elemenNama = $tp->elemen->nama ?? 'Umum';
            $tujuanDeskripsi = $tp->deskripsi;
            $nilai = $dataNilai[$elemenNama][$tujuanDeskripsi] ?? null;

            if ($nilai !== null) {
                // Cari narasi dari tabel narasi_penilaian
                $narasi = $tp->narasis->firstWhere('nilai', $nilai)?->narasi;
                if ($narasi) {
                    $result[$tp->id] = $narasi;
                }
            }
        }

        return $result;
    }
}
