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
use Illuminate\Support\Facades\Storage;

class PenilaianController extends Controller
{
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
            // Pembersihan otomatis data rusak (tanggal null) dari versi sebelumnya
            Penilaian::whereNull('tanggal')->where('jenis', '!=', 'Semester')->delete();

            $kelas = Kelas::with(['siswas', 'tahun_ajaran'])->findOrFail($kelasId);
            $siswas = $kelas->siswas;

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

            // Untuk Semester, hitung juga jumlah arsip mingguan & bulanan per siswa
            $arsipCounts = [];
            if ($jenis === 'Semester') {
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

        // Keamanan Ketat: Pastikan guru benar-benar mengajar kelas ini
        Kelas::where(function ($q) use ($user) {
            $q->where('guru_id', $user->id)
              ->orWhere('guru_pendamping_id', $user->id);
        })->findOrFail($request->kelas_id);

        // Upload foto-foto baru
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

        // Pastikan variabel tanggal untuk create/update juga sinkron
        if ($request->jenis === 'Mingguan') {
            $tanggal = $matchCriteria['tanggal'];
            $tanggalAkhir = $matchCriteria['tanggal_akhir'];
        }

        $existing = Penilaian::where($matchCriteria)->first();

        if ($existing) {
            // Arsipkan data lama sebelum di-update (Mingguan & Bulanan)
            if (in_array($request->jenis, ['Mingguan', 'Bulanan'])) {
                $existing->archiveCurrentState();
            }

            // Gabung foto lama dengan foto baru (jika ada)
            $existingFotos = $existing->fotos ?? [];
            $allFotos = array_merge($existingFotos, $fotoPaths);

            // Untuk Bulanan & Semester: hanya narasi & catatan yang bisa diubah manual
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
        }

        // Jika Mingguan, otomatis rekap ke Bulanan
        if ($request->jenis === 'Mingguan') {
            $this->rekapBulanan(
                $request->siswa_id,
                $request->kelas_id,
                $request->tahun_ajaran_id,
                $user->id,
                $tanggal // tanggal minggu → ambil bulannya
            );
        }

        // Jika Mingguan atau Bulanan, otomatis rekap ke Semester
        if (in_array($request->jenis, ['Mingguan', 'Bulanan'])) {
            $this->rekapSemester(
                $request->siswa_id,
                $request->kelas_id,
                $request->tahun_ajaran_id,
                $user->id
            );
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

    /**
     * Hapus foto dari penilaian
     */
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

    /**
     * Rekap nilai bulanan berdasarkan semua penilaian mingguan dalam bulan tsb.
     * Rata-rata setiap tujuan → Bulanan (dibulatkan).
     */
    private function rekapBulanan(int $siswaId, int $kelasId, int $tahunAjaranId, int $guruId, string $tanggalMinggu): void
    {
        // Ambil bulan dari tanggal minggu
        $bulanMulai = \Carbon\Carbon::parse($tanggalMinggu)->startOfMonth()->toDateString();
        $bulanAkhir  = \Carbon\Carbon::parse($tanggalMinggu)->endOfMonth()->toDateString();

        // Semua penilaian mingguan dalam bulan ini
        $mingguan = Penilaian::where('siswa_id', $siswaId)
            ->where('kelas_id', $kelasId)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->where('jenis', 'Mingguan')
            ->whereBetween('tanggal', [$bulanMulai, $bulanAkhir])
            ->get();

        if ($mingguan->isEmpty()) {
            return;
        }

        // Hitung rata-rata per tujuan dalam bulan ini
        $nilaiAggregate = [];
        $nilaiCount     = [];

        foreach ($mingguan as $p) {
            $dataNilai = $p->data_nilai ?? [];
            foreach ($dataNilai as $elemen => $tujuans) {
                if (!is_array($tujuans)) continue;
                foreach ($tujuans as $tujuan => $nilai) {
                    if ($nilai === null) continue;
                    $key = $elemen . '||' . $tujuan;
                    $nilaiAggregate[$key] = ($nilaiAggregate[$key] ?? 0) + $nilai;
                    $nilaiCount[$key]     = ($nilaiCount[$key] ?? 0) + 1;
                }
            }
        }

        $bulananNilai  = [];
        $bulananNarasi = []; // { tujuanId => 'gabungan narasi' }

        foreach ($nilaiAggregate as $key => $total) {
            [$elemen, $tujuan] = explode('||', $key, 2);
            if (!isset($bulananNilai[$elemen])) $bulananNilai[$elemen] = [];
            $bulananNilai[$elemen][$tujuan] = round($total / $nilaiCount[$key]);
        }

        // Gabung narasi per tujuan dari semua mingguan dalam bulan ini
        $tujuanList = \App\Models\TujuanPembelajaran::whereHas('narasis')
            ->with(['elemen', 'narasis'])->get();

        foreach ($tujuanList as $tp) {
            $elemenNama = $tp->elemen->nama ?? 'Umum';
            $nilaiRataRata = $bulananNilai[$elemenNama][$tp->deskripsi] ?? null;
            if ($nilaiRataRata === null) continue;

            // Kumpulkan semua narasi unik dari penilaian mingguan untuk tujuan ini
            $narasiList = [];
            foreach ($mingguan as $p) {
                // Prioritas: narasi yang sudah diedit guru di mingguan
                $narasiEdit = $p->narasi_per_tujuan[$tp->id] ?? null;
                if ($narasiEdit) {
                    $narasiList[] = $narasiEdit;
                } else {
                    // Fallback: narasi default dari tabel narasi_penilaian
                    $nilaiMinggu = $p->data_nilai[$elemenNama][$tp->deskripsi] ?? null;
                    $narasiDefault = $tp->narasis->firstWhere('nilai', $nilaiMinggu)?->narasi;
                    if ($narasiDefault) $narasiList[] = $narasiDefault;
                }
            }

            // Buat paragraf gabungan yang unik (hapus duplikat, gabungkan)
            $narasiUnik = array_values(array_unique($narasiList));
            if (!empty($narasiUnik)) {
                $bulananNarasi[$tp->id] = implode(' ', $narasiUnik);
            }
        }

        // Update atau buat penilaian bulanan
        Penilaian::updateOrCreate(
            [
                'siswa_id'        => $siswaId,
                'kelas_id'        => $kelasId,
                'tahun_ajaran_id' => $tahunAjaranId,
                'jenis'           => 'Bulanan',
                'tanggal'         => $bulanMulai,
            ],
            [
                'guru_id'           => $guruId,
                'data_nilai'        => $bulananNilai,
                'narasi_per_tujuan' => $bulananNarasi,
                'catatan'           => 'Rekap otomatis dari ' . $mingguan->count() . ' penilaian mingguan bulan ' . \Carbon\Carbon::parse($bulanMulai)->translatedFormat('F Y'),
            ]
        );
    }

    /**
     * Rekap nilai semester berdasarkan rata-rata semua penilaian bulanan.
     * Rata-rata terakhir dari setiap tujuan pembelajaran → Semester.
     */
    private function rekapSemester(int $siswaId, int $kelasId, int $tahunAjaranId, int $guruId): void
    {
        // Ambil semua penilaian Bulanan
        $bulanan = Penilaian::where('siswa_id', $siswaId)
            ->where('kelas_id', $kelasId)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->where('jenis', 'Bulanan')
            ->orderBy('tanggal', 'desc')
            ->get();

        if ($bulanan->isEmpty()) {
            // Fallback: gunakan mingguan jika bulanan belum ada
            $bulanan = Penilaian::where('siswa_id', $siswaId)
                ->where('kelas_id', $kelasId)
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->where('jenis', 'Mingguan')
                ->orderBy('tanggal', 'desc')
                ->get();
        }

        if ($bulanan->isEmpty()) {
            return;
        }

        // Hitung rata-rata per elemen → tujuan
        $nilaiAggregate = [];
        $nilaiCount     = [];

        foreach ($bulanan as $p) {
            $dataNilai = $p->data_nilai ?? [];
            foreach ($dataNilai as $elemen => $tujuans) {
                if (!is_array($tujuans)) continue;
                foreach ($tujuans as $tujuan => $nilai) {
                    if ($nilai === null) continue;
                    $key = $elemen . '||' . $tujuan;
                    $nilaiAggregate[$key] = ($nilaiAggregate[$key] ?? 0) + $nilai;
                    $nilaiCount[$key]     = ($nilaiCount[$key] ?? 0) + 1;
                }
            }
        }

        // Bangun data_nilai semester (rata-rata dibulatkan)
        $semesterNilai  = [];
        $semesterNarasi = []; // { tujuanId => 'gabungan narasi semester' }

        foreach ($nilaiAggregate as $key => $total) {
            [$elemen, $tujuan] = explode('||', $key, 2);
            if (!isset($semesterNilai[$elemen])) $semesterNilai[$elemen] = [];
            $semesterNilai[$elemen][$tujuan] = round($total / $nilaiCount[$key]);
        }

        // Gabung narasi per tujuan dari semua penilaian bulanan
        $tujuanList = \App\Models\TujuanPembelajaran::whereHas('narasis')
            ->with(['elemen', 'narasis'])->get();

        foreach ($tujuanList as $tp) {
            $elemenNama    = $tp->elemen->nama ?? 'Umum';
            $nilaiSemester = $semesterNilai[$elemenNama][$tp->deskripsi] ?? null;
            if ($nilaiSemester === null) continue;

            $narasiList = [];
            foreach ($bulanan as $p) {
                // Prioritas: narasi yang sudah diedit guru di bulanan
                $narasiEdit = $p->narasi_per_tujuan[$tp->id] ?? null;
                if ($narasiEdit) {
                    $narasiList[] = $narasiEdit;
                } else {
                    $nilaiB = $p->data_nilai[$elemenNama][$tp->deskripsi] ?? null;
                    $narasiDefault = $tp->narasis->firstWhere('nilai', $nilaiB)?->narasi;
                    if ($narasiDefault) $narasiList[] = $narasiDefault;
                }
            }

            // Satu narasi final yang sudah digabung, duplikat dihapus
            $narasiUnik = array_values(array_unique($narasiList));
            if (!empty($narasiUnik)) {
                // Untuk semester: gunakan narasi dari nilai rata-rata semester sebagai paragraf utama
                $narasiSemesterDefault = $tp->narasis->firstWhere('nilai', $nilaiSemester)?->narasi;
                if ($narasiSemesterDefault) array_unshift($narasiUnik, $narasiSemesterDefault);
                $semesterNarasi[$tp->id] = implode(' ', array_values(array_unique($narasiUnik)));
            }
        }

        // Update atau buat penilaian semester
        Penilaian::updateOrCreate(
            [
                'siswa_id'        => $siswaId,
                'kelas_id'        => $kelasId,
                'tahun_ajaran_id' => $tahunAjaranId,
                'jenis'           => 'Semester',
            ],
            [
                'guru_id'           => $guruId,
                'data_nilai'        => $semesterNilai,
                'narasi_per_tujuan' => $semesterNarasi,
                'tanggal'           => null,
                'tanggal_akhir'     => null,
                'catatan'           => 'Rekap otomatis dari ' . $bulanan->count() . ' penilaian bulanan.',
            ]
        );
    }

    /**
     * Lihat arsip/riwayat penilaian per siswa per periode
     */
    public function arsip(Request $request, $penilaianId)
    {
        $penilaian = Penilaian::with('arsips')->findOrFail($penilaianId);

        return response()->json([
            'current' => $penilaian,
            'arsips'  => $penilaian->arsips,
        ]);
    }

    /**
     * Ambil daftar hari Senin dalam satu bulan tertentu.
     */
    private function getMondays(string $bulan): array
    {
        $carbon = \Carbon\Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $mondays = [];
        
        $date = $carbon->copy();
        // Jika bukan hari Senin, cari Senin pertama SETELAH tanggal 1 (atau pada tanggal 1)
        if (!$date->isMonday()) {
            $date->next(\Carbon\Carbon::MONDAY);
        }
        
        while ($date->format('Y-m') === $bulan) {
            $mondays[] = $date->copy();
            $date->addWeek();
        }
        
        return $mondays;
    }

    /**
     * Hitung minggu ke-berapa saat ini dalam bulan (berdasarkan Senin).
     */
    private function getCurrentWeekNumber(): int
    {
        $now = now();
        $bulan = $now->format('Y-m');
        $mondays = $this->getMondays($bulan);
        
        foreach ($mondays as $idx => $monday) {
            if ($now->between($monday, $monday->copy()->endOfWeek())) {
                return $idx + 1;
            }
        }
        return 1;
    }

    /**
     * Hitung rentang tanggal dari bulan (YYYY-MM) dan minggu ke-N.
     * Menggunakan sistem Senin-Minggu (7 hari penuh).
     * @return array [tanggal_mulai, tanggal_akhir]
     */
    private function getWeekRange(string $bulan, int $minggu): array
    {
        $mondays = $this->getMondays($bulan);
        // Fallback jika minggu tidak ditemukan
        $monday = $mondays[$minggu - 1] ?? ($mondays[0] ?? \Carbon\Carbon::createFromFormat('Y-m', $bulan)->startOfMonth());
        
        return [
            $monday->toDateString(),
            $monday->copy()->addDays(6)->toDateString()
        ];
    }

    /**
     * Hitung jumlah minggu (Senin) dalam sebulan.
     */
    private function getTotalWeeksInMonth(string $bulan): int
    {
        return count($this->getMondays($bulan));
    }
}
