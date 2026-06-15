<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $kelasList = Kelas::where(function ($q) use ($user) {
            $q->where('guru_id', $user->id)
              ->orWhere('guru_pendamping_id', $user->id);
        })->whereHas('tahun_ajaran', function($q) {
            $q->where('is_active', true);
        })->with('tahun_ajaran')->get();

        $kelasId = $request->get('kelas_id');
        
        // Verifikasi apakah kelasId tersebut miliknya, jika tidak ada atau bukan miliknya, paksa ke kelas pertama
        $validKelasIds = $kelasList->pluck('id')->toArray();
        if (!$kelasId || !in_array($kelasId, $validKelasIds)) {
            $kelasId = $kelasList->first()?->id;
        }

        $tanggal = $request->get('tanggal', now()->toDateString());
        $search = $request->get('search');

        $kelas = null;
        $siswas = collect();
        $presensiHariIni = collect();

        if ($kelasId) {
            $kelas = Kelas::findOrFail($kelasId);
            $siswas = $kelas->siswas()
                ->when($search, function($q) use ($search) {
                    $q->where('nama_lengkap', 'like', '%' . $search . '%');
                })
                ->paginate(10)->withQueryString();

            $presensiHariIni = Presensi::where('kelas_id', $kelasId)
                ->where('tanggal', $tanggal)
                ->get()
                ->keyBy('siswa_id');
        }

        return Inertia::render('Guru/Presensi/Index', [
            'kelasList'      => $kelasList,
            'selectedKelas'  => $kelas,
            'siswas'         => $siswas,
            'presensiHariIni' => $presensiHariIni,
            'tanggal'        => $tanggal,
            'kelasId'        => (int) $kelasId,
            'filters'        => $request->only(['search', 'tanggal', 'kelas_id'])
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'kelas_id'  => 'required|exists:kelas,id',
            'tanggal'   => 'required|date',
            'presensi'  => 'required|array',
            'presensi.*.siswa_id' => 'required|exists:siswa,id',
            'presensi.*.status'   => 'required|in:Hadir,Sakit,Izin,Alpha',
        ]);

        // Keamanan Ketat: Pastikan guru benar-benar mengajar kelas ini
        $kelas = Kelas::where(function ($q) use ($user) {
            $q->where('guru_id', $user->id)
              ->orWhere('guru_pendamping_id', $user->id);
        })->findOrFail($request->kelas_id);

        foreach ($request->presensi as $item) {
            Presensi::updateOrCreate(
                [
                    'siswa_id' => $item['siswa_id'],
                    'kelas_id' => $request->kelas_id,
                    'tanggal'  => $request->tanggal,
                ],
                [
                    'guru_id'     => $user->id,
                    'status'      => $item['status'],
                    'keterangan'  => $item['keterangan'] ?? null,
                ]
            );
        }

        return redirect()->back()->with('success', 'Presensi berhasil disimpan.');
    }

    public function rekap(Request $request)
    {
        $user = Auth::user();

        $kelasList = Kelas::where(function ($q) use ($user) {
            $q->where('guru_id', $user->id)
              ->orWhere('guru_pendamping_id', $user->id);
        })->whereHas('tahun_ajaran', function($q) {
            $q->where('is_active', true);
        })->with('tahun_ajaran')->get();

        $kelasId = $request->get('kelas_id');
        $validKelasIds = $kelasList->pluck('id')->toArray();
        if (!$kelasId || !in_array($kelasId, $validKelasIds)) {
            $kelasId = $kelasList->first()?->id;
        }

        $bulan   = $request->get('bulan', now()->format('Y-m'));
        $search  = $request->get('search');

        $rekap = collect();
        $siswas = collect();

        if ($kelasId) {
            $kelas = Kelas::findOrFail($kelasId);
            $siswas = $kelas->siswas()
                ->when($search, function($q) use ($search) {
                    $q->where('nama_lengkap', 'like', '%' . $search . '%');
                })
                ->paginate(10)->withQueryString();

            // Hanya ambil presensi untuk siswa yang ada di halaman ini
            $siswaIds = $siswas->pluck('id')->toArray();

            $presensi = Presensi::where('kelas_id', $kelasId)
                ->whereIn('siswa_id', $siswaIds)
                ->whereBetween('tanggal', [
                    $bulan . '-01',
                    now()->parse($bulan . '-01')->endOfMonth()->toDateString(),
                ])
                ->get();

            $rekapItems = collect($siswas->items())->map(function ($siswa) use ($presensi) {
                $data = $presensi->where('siswa_id', $siswa->id);
                return [
                    'id'         => $siswa->id,
                    'nama'       => $siswa->nama_lengkap,
                    'hadir'      => $data->where('status', 'Hadir')->count(),
                    'sakit'      => $data->where('status', 'Sakit')->count(),
                    'izin'       => $data->where('status', 'Izin')->count(),
                    'alpha'      => $data->where('status', 'Alpha')->count(),
                    'total'      => $data->count(),
                ];
            });

            // Ganti data siswas agar memuat rekap sebagai items-nya, tetap menjaga paginasi
            $rekap = $rekapItems;
        }

        return Inertia::render('Guru/Presensi/Rekap', [
            'kelasList' => $kelasList,
            'kelasId'   => (int) $kelasId,
            'bulan'     => $bulan,
            'rekap'     => $rekap,
            'siswas'    => $siswas,
            'filters'   => $request->only(['search', 'kelas_id', 'bulan']),
        ]);
    }
}


