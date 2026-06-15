<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\Penilaian;
use App\Models\PenilaianArsip;
use App\Models\NarasiPenilaian;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Services\PenilaianService;

class PenilaianController extends Controller
{
    protected PenilaianService $penilaianService;

    public function __construct(PenilaianService $penilaianService)
    {
        $this->penilaianService = $penilaianService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $activeYear = TahunAjaran::where('is_active', true)->first();
        $selectedYearId = $request->get('tahun_ajaran_id', $activeYear?->id);
        
        $years = TahunAjaran::orderBy('nama', 'desc')->get();
        $selectedYear = TahunAjaran::find($selectedYearId) ?? $activeYear;

        $jenis = $request->get('jenis', 'Mingguan');

        // Mingguan: hitung tanggal dari bulan + minggu ke-
        $bulan = $request->get('bulan', now()->format('Y-m'));
        $minggu = (int) $request->get('minggu', $this->getCurrentWeekNumber());

        if ($jenis === 'Mingguan') {
            [$tanggal, $tanggalAkhir] = $this->getWeekRange($bulan, $minggu);
        } else {
            $tanggalInput = $request->get('tanggal', now()->format('Y-m'));
            $tanggal = \Carbon\Carbon::parse($tanggalInput)->startOfMonth()->toDateString();
            $tanggalAkhir = null;
        }

        // Ambil kelas berdasarkan tahun ajaran yang dipilih
        $kelasList = Kelas::where(function ($q) use ($user) {
            $q->where('guru_id', $user->id)
              ->orWhere('guru_pendamping_id', $user->id);
        })
        ->where('tahun_ajaran_id', $selectedYear?->id)
        ->with('tahun_ajaran')
        ->get();

        $kelasId = $request->get('kelas_id');
        $validKelasIds = $kelasList->pluck('id')->toArray();
        if (!$kelasId || !in_array($kelasId, $validKelasIds)) {
            $kelasId = $kelasList->first()?->id;
        }

        $siswas = collect();
        $penilaianData = collect();
        $kelas = null;
        $curriculumItems = collect();
        $narasiMap = [];

        if ($kelasId) {
            // Hapus data rusak (tanggal null, bukan Semester) dari versi lama
            Penilaian::whereNull('tanggal')->where('jenis', '!=', 'Semester')->delete();

            $kelas = Kelas::with(['tahun_ajaran'])->findOrFail($kelasId);
            $search = $request->get('search');
            
            $siswas = $kelas->siswas()
                ->when($search, function($q) use ($search) {
                    $q->where(function($sub) use ($search) {
                        $sub->where('nama_lengkap', 'like', '%' . $search . '%')
                            ->orWhere('nomor_induk', 'like', '%' . $search . '%');
                    });
                })
                ->paginate(10)->withQueryString();

            $penilaianQuery = Penilaian::where('kelas_id', $kelasId)
                ->where('tahun_ajaran_id', $selectedYear?->id)
                ->where('jenis', $jenis);

            if ($jenis === 'Mingguan') {
                $penilaianQuery->where('tanggal', $tanggal)->where('tanggal_akhir', $tanggalAkhir);
            } elseif ($jenis === 'Bulanan') {
                $penilaianQuery->where('tanggal', $tanggal);
            }
            // Semester: tanpa filter tanggal (satu per siswa per semester)

            $penilaianData = $penilaianQuery->get()->keyBy('siswa_id');

            // Hitung progres penilaian per siswa (untuk indikator status di UI)
            $arsipCounts = [];
            if ($jenis === 'Bulanan') {
                $bulanMulai = \Carbon\Carbon::parse($tanggal)->startOfMonth()->toDateString();
                $bulanAkhir  = \Carbon\Carbon::parse($tanggal)->endOfMonth()->toDateString();
                foreach ($siswas as $siswa) {
                    $arsipCounts[$siswa->id] = [
                        'mingguan_bulan_ini' => Penilaian::where('siswa_id', $siswa->id)
                            ->where('kelas_id', $kelasId)
                            ->where('tahun_ajaran_id', $selectedYear?->id)
                            ->where('jenis', 'Mingguan')
                            ->whereBetween('tanggal', [$bulanMulai, $bulanAkhir])
                            ->count(),
                    ];
                }
            } elseif ($jenis === 'Semester') {
                foreach ($siswas as $siswa) {
                    $arsipCounts[$siswa->id] = [
                        'mingguan' => Penilaian::where('siswa_id', $siswa->id)
                            ->where('kelas_id', $kelasId)
                            ->where('tahun_ajaran_id', $selectedYear?->id)
                            ->where('jenis', 'Mingguan')
                            ->count(),
                        'bulanan' => Penilaian::where('siswa_id', $siswa->id)
                            ->where('kelas_id', $kelasId)
                            ->where('tahun_ajaran_id', $selectedYear?->id)
                            ->where('jenis', 'Bulanan')
                            ->count(),
                    ];
                }
            }

            // Ambil CP/Tujuan Pembelajaran berdasarkan kelas atau global
            $tujuanList = \App\Models\TujuanPembelajaran::where(function($q) use ($kelasId) {
                    $q->where('kelas_id', $kelasId)
                      ->orWhereNull('kelas_id');
                })
                ->with(['elemen', 'narasis'])
                ->get();

            $curriculumItems = $tujuanList
                ->groupBy(function($item) {
                    return $item->elemen->nama ?? 'Umum';
                })
                ->map(function($group) {
                    return $group->map(function($item) {
                        return [
                            'id'      => $item->id,
                            'tujuan'  => $item->deskripsi,
                            'narasis' => $item->narasis->keyBy('nilai')->map(fn($n) => $n->narasi),
                        ];
                    })->values();
                });

            // Buat map narasi yang mudah diakses: tujuan_pembelajaran_id => [nilai => narasi]
            foreach ($tujuanList as $tp) {
                $narasiMap[$tp->id] = $tp->narasis->keyBy('nilai')->map(fn($n) => $n->narasi);
            }
        }

        // Hitung jumlah minggu dalam bulan yang dipilih
        $totalMinggu = $this->getTotalWeeksInMonth($bulan);

        return Inertia::render('Guru/Penilaian/Index', [
            'kelasList'       => $kelasList,
            'kelas'           => $kelas,
            'kelasId'         => (int) $kelasId,
            'tahunAjaran'     => $selectedYear,
            'activeYear'      => $activeYear,
            'years'           => $years,
            'siswas'          => $siswas,
            'penilaianData'   => $penilaianData,
            'curriculumItems' => $curriculumItems,
            'narasiMap'       => $narasiMap,
            'arsipCounts'     => $arsipCounts ?? [],
            'totalMinggu'     => $totalMinggu,
            'weekRangeLabel'  => ($jenis === 'Mingguan') ? 
                                    \Carbon\Carbon::parse($tanggal)->translatedFormat('d') . ' - ' . 
                                    \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d F Y') : '',
            'filters'         => array_merge(
                $request->only(['kelas_id', 'tahun_ajaran_id', 'jenis']),
                [
                    'bulan' => $bulan, 
                    'minggu' => $minggu,
                    'tanggal' => $tanggal,
                    'tanggal_akhir' => $tanggalAkhir
                ]
            ),
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'siswa_id'     => 'required|exists:siswa,id',
            'kelas_id'     => 'required|exists:kelas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'jenis'        => 'required|in:Mingguan,Bulanan,Semester',
            'tanggal'      => 'nullable|date',
            'tanggal_akhir' => 'nullable|date',
            'data_nilai'   => 'nullable|array',
            'narasi_per_tujuan' => 'nullable|array',
            'catatan'      => 'nullable|string',
            'fotos'        => 'nullable|array',
            'fotos.*'      => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Validasi: pastikan guru benar-benar mengajar kelas ini
        Kelas::where(function ($q) use ($user) {
            $q->where('guru_id', $user->id)
              ->orWhere('guru_pendamping_id', $user->id);
        })->findOrFail($request->kelas_id);

        $fotoPaths = [];
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                $path = $foto->store('penilaian/fotos', 'public');
                $fotoPaths[] = $path;
            }
        }

        // Cari penilaian existing
        $matchCriteria = [
            'siswa_id'        => $request->siswa_id,
            'kelas_id'        => $request->kelas_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'jenis'           => $request->jenis,
        ];

        // Tambahan filter tanggal sesuai jenis (Normalisasi)
        $tanggal      = $request->tanggal;
        $tanggalAkhir = $request->tanggal_akhir;

        if ($request->jenis === 'Mingguan') {
            $matchCriteria['tanggal']       = \Carbon\Carbon::parse($tanggal)->toDateString();
            $matchCriteria['tanggal_akhir'] = \Carbon\Carbon::parse($tanggalAkhir)->toDateString();
        } elseif ($request->jenis === 'Bulanan') {
            $matchCriteria['tanggal'] = \Carbon\Carbon::parse($tanggal)->startOfMonth()->toDateString();
            $tanggal = $matchCriteria['tanggal']; // Update for create/update
            $tanggalAkhir = null;
        }

        // Sinkronkan variabel tanggal untuk Mingguan
        if ($request->jenis === 'Mingguan') {
            $tanggal      = $matchCriteria['tanggal'];
            $tanggalAkhir = $matchCriteria['tanggal_akhir'];
        }

        $existing = Penilaian::where($matchCriteria)->first();
        $isBaru = false;

        if ($existing) {
            // Arsipkan state lama sebelum update (Mingguan & Bulanan)
            if (in_array($request->jenis, ['Mingguan', 'Bulanan'])) {
                $existing->archiveCurrentState();
            }

            $existingFotos = $existing->fotos ?? [];
            $allFotos = array_merge($existingFotos, $fotoPaths);

            if ($request->jenis === 'Mingguan') {
                $existing->update([
                    'guru_id'           => $user->id,
                    'data_nilai'        => $request->data_nilai,
                    'narasi_per_tujuan' => $request->narasi_per_tujuan,
                    'catatan'           => $request->catatan,
                    'fotos'             => count($allFotos) ? $allFotos : null,
                ]);
            } else {
                // Bulanan/Semester: hanya narasi & catatan bisa diedit
                $existing->update([
                    'guru_id'           => $user->id,
                    'narasi_per_tujuan' => $request->narasi_per_tujuan,
                    'catatan'           => $request->catatan,
                    'fotos'             => count($allFotos) ? $allFotos : null,
                ]);
            }
        } else {
            // Buat penilaian baru (Mingguan saja yang bisa dibuat manual)
            Penilaian::create([
                'siswa_id'          => $request->siswa_id,
                'kelas_id'          => $request->kelas_id,
                'tahun_ajaran_id'   => $request->tahun_ajaran_id,
                'guru_id'           => $user->id,
                'jenis'             => $request->jenis,
                'tanggal'           => $tanggal,
                'tanggal_akhir'     => $tanggalAkhir,
                'data_nilai'        => $request->data_nilai,
                'narasi_per_tujuan' => $request->narasi_per_tujuan,
                'catatan'           => $request->catatan,
                'fotos'             => count($fotoPaths) ? $fotoPaths : null,
            ]);
            $isBaru = true;
        }

        // Rekap otomatis ke Bulanan (setiap simpan Mingguan)
        if ($request->jenis === 'Mingguan') {
            $this->penilaianService->rekapBulanan(
                $request->siswa_id,
                $request->kelas_id,
                $request->tahun_ajaran_id,
                $user->id,
                $tanggal
            );
        }

        // Rekap otomatis ke Semester (setiap simpan Mingguan atau Bulanan)
        if (in_array($request->jenis, ['Mingguan', 'Bulanan'])) {
            $this->penilaianService->rekapSemester(
                $request->siswa_id,
                $request->kelas_id,
                $request->tahun_ajaran_id,
                $user->id
            );
        }

        if ($request->jenis === 'Mingguan' && $isBaru) {
            $siswa = \App\Models\Siswa::find($request->siswa_id);
            if ($siswa && $siswa->no_hp) {
                $pesan = "Halo Ayah/Bunda,\n\nPenilaian mingguan mengenai anak anda *{$siswa->nama_lengkap}* sudah diunggah oleh guru kelas. Silakan cek aplikasi An Nur EduTrack untuk melihat rincian perkembangan ananda.\n\nTerima kasih.";
                $this->sendFonnteNotification($siswa->no_hp, $pesan);
            }
        }

        // Redirect dengan parameter filter agar state terjaga
        return redirect()->route('guru.penilaian.index', [
            'kelas_id'        => $request->kelas_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'jenis'           => $request->jenis,
            'bulan'           => $request->bulan,
            'minggu'          => $request->minggu,
            'tanggal'         => $tanggal,
        ])->with('success', 'Penilaian berhasil disimpan.');
    }

    public function deleteFoto(Request $request, $penilaianId)
    {
        $user = Auth::user();
        $penilaian = Penilaian::findOrFail($penilaianId);

        // Pastikan guru berhak
        Kelas::where(function ($q) use ($user) {
            $q->where('guru_id', $user->id)
              ->orWhere('guru_pendamping_id', $user->id);
        })->findOrFail($penilaian->kelas_id);

        $request->validate(['foto_path' => 'required|string']);

        $fotos = $penilaian->fotos ?? [];
        $fotos = array_filter($fotos, fn($f) => $f !== $request->foto_path);

        // Hapus file fisik
        Storage::disk('public')->delete($request->foto_path);

        $penilaian->update(['fotos' => array_values($fotos)]);

        return response()->json(['success' => true]);
    }

  
    public function arsip(Request $request, $penilaianId)
    {
        $penilaian = Penilaian::with('arsips')->findOrFail($penilaianId);

        return response()->json([
            'current' => $penilaian,
            'arsips'  => $penilaian->arsips,
        ]);
    }


    private function getCurrentWeekNumber(): int
    {
        $day = now()->day;
        if ($day <= 7) return 1;
        if ($day <= 14) return 2;
        if ($day <= 21) return 3;
        if ($day <= 28) return 4;
        return 5;
    }

    private function getWeekRange(string $bulan, int $minggu): array
    {
        $startOfMonth = \Carbon\Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        
        $startDay = ($minggu - 1) * 7 + 1;
        $startDate = $startOfMonth->copy()->day(min($startDay, $endOfMonth->day));
        
        $endDate = $startDate->copy()->addDays(6);
        if ($endDate->gt($endOfMonth)) {
            $endDate = $endOfMonth->copy();
        }
        
        return [
            $startDate->toDateString(),
            $endDate->toDateString()
        ];
    }

        private function getTotalWeeksInMonth(string $bulan): int
    {
        $endOfMonth = \Carbon\Carbon::createFromFormat('Y-m', $bulan)->endOfMonth();
        return $endOfMonth->day > 28 ? 5 : 4;
    }

    private function sendFonnteNotification(string $target, string $message): void
    {
        $token = trim(env('FONTE_TOKEN'));
        $url = env('FONTE_URL', 'https://api.fonnte.com/send');

        if (!$token) {
            \Illuminate\Support\Facades\Log::warning("Fonnte token is not set. Cannot send notification to {$target}");
            return;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post($url, [
                'target'  => $target,
                'message' => $message,
            ]);

            $responseData = $response->json();
            if (!$response->successful() || (isset($responseData['status']) && $responseData['status'] !== true)) {
                $reason = $responseData['reason'] ?? $response->body();
                \Illuminate\Support\Facades\Log::error("Failed to send notification via Fonnte: " . $reason);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Error sending notification via Fonnte: " . $e->getMessage());
        }
    }
}
