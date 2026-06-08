<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SiswaController extends Controller
{
    /** Validation rules shared by store and update. */
    private function siswaRules(): array
    {
        return [
            'nama_lengkap'     => "required|string|regex:/^[a-zA-Z\\s\\.,\\']+$/|max:50",
            'nama_panggilan'   => "nullable|string|regex:/^[a-zA-Z\\s\\.,\\']+$/|max:50",
            'nisn'             => 'nullable|string|regex:/^[0-9]+$/|max:10',
            'nomor_induk'      => 'nullable|string|regex:/^[0-9]+$/|max:10',
            'jenis_kelamin'    => 'required|in:L,P',
            'tempat_lahir'     => 'required|string|max:50',
            'tanggal_lahir'    => 'required|date',
            'agama'            => 'required|string|max:20',
            'anak_ke'          => 'nullable|string|max:10',
            'nama_ayah'        => "nullable|string|regex:/^[a-zA-Z\\s\\.,\\']+$/|max:50",
            'pekerjaan_ayah'   => 'nullable|string|max:50',
            'nama_ibu'         => "nullable|string|regex:/^[a-zA-Z\\s\\.,\\']+$/|max:50",
            'pekerjaan_ibu'    => 'nullable|string|max:50',
            'no_hp'            => 'nullable|string|regex:/^08[0-9]+$/|max:20',
            'alamat_jalan'     => 'nullable|string|max:255',
            'alamat_kecamatan' => 'nullable|string|max:255',
            'alamat_kabupaten' => 'nullable|string|max:255',
            'alamat_provinsi'  => 'nullable|string|max:255',
            'bb'               => 'nullable|numeric',
            'tb'               => 'nullable|numeric',
            'lk'               => 'nullable|numeric',
            'total_hadir'      => 'nullable|integer',
            'total_alpha'      => 'nullable|integer',
            'total_izin'       => 'nullable|integer',
            'total_sakit'      => 'nullable|integer',
            'wali_murid_id'    => 'nullable|exists:users,id',
            'kelas_id'         => 'nullable|exists:kelas,id',
        ];
    }

    /** Custom validation messages shared by store and update. */
    private function siswaMessages(): array
    {
        return [
            'nama_lengkap.regex'     => 'Format nama harus berupa huruf.',
            'nama_panggilan.regex'   => 'Format nama harus berupa huruf.',
            'nama_ayah.regex'        => 'Format nama harus berupa huruf.',
            'nama_ibu.regex'         => 'Format nama harus berupa huruf.',
            'no_hp.regex'            => 'Format nomor handphone harus angka.',
            'nomor_induk.regex'      => 'Format nomor induk harus angka.',
            'nisn.regex'             => 'NISN harus berupa angka.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'       => 'Jenis Kelamin Tidak Boleh Kosong',
        ];
    }

    /** Returns the active academic year's class list. */
    private function activeYearClasses(): \Illuminate\Database\Eloquent\Collection
    {
        $activeYear = TahunAjaran::where('is_active', true)->first();
        return Kelas::with('tahun_ajaran')
            ->where('tahun_ajaran_id', $activeYear->id ?? null)
            ->get();
    }

    public function index(Request $request)
    {
        $query = Siswa::with(['wali_murid', 'kelas.tahun_ajaran']);

        if ($request->filled('search')) {
            $query->where(fn($q) => $q
                ->where('nama_lengkap', 'like', "%{$request->search}%")
            );
        }

        if ($request->filled('kelas_nama')) {
            if ($request->kelas_nama === 'unassigned') {
                $query->whereDoesntHave('kelas');
            } else {
                $query->whereHas('kelas', fn($q) => $q->where('kelas.nama', $request->kelas_nama));
            }
        }

        if ($request->filled('tahun_ajaran_id')) {
            $query->whereHas('kelas', fn($q) => $q->where('tahun_ajaran_id', $request->tahun_ajaran_id));
        }

        // Nama kelas unik (A1, A2, A3, B1, B2 - tanpa duplikasi dari tahun berbeda)
        $namaKelasUnik = Kelas::select('nama')->distinct()->orderBy('nama')->pluck('nama');

        return Inertia::render('Admin/Siswa/Index', [
            'students'      => $query->paginate(10)->withQueryString(),
            'guardians'     => User::role('wali_murid')->get(),
            'activeYear'    => TahunAjaran::where('is_active', true)->first(),
            'years'         => TahunAjaran::orderBy('nama', 'desc')->get(),
            'namaKelasUnik' => $namaKelasUnik,
            'filters'       => $request->only(['search', 'kelas_nama', 'tahun_ajaran_id']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Siswa/Create', [
            'guardians' => User::role('wali_murid')->get(),
            'classes'   => $this->activeYearClasses(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->siswaRules(), $this->siswaMessages());

        // kelas_id bukan field langsung tabel siswa
        $kelasId = $validated['kelas_id'] ?? null;
        unset($validated['kelas_id']);

        $siswa = Siswa::create($validated);

        if ($request->filled('no_hp') && $siswa->wali_murid_id) {
            User::where('id', $siswa->wali_murid_id)->update(['no_hp' => $validated['no_hp']]);
        }

        if ($kelasId) {
            $siswa->kelas()->sync([$kelasId]);
        }

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function duplicate($id)
    {
        return Inertia::render('Admin/Siswa/Duplicate', [
            'source'    => Siswa::with('kelas')->findOrFail($id),
            'classes'   => $this->activeYearClasses(),
            'activeYear'=> TahunAjaran::where('is_active', true)->first(),
        ]);
    }

    /** Simpan hasil duplikasi siswa ke record baru. */
    public function storeDuplicate(Request $request, $id)
    {
        $source = Siswa::with('kelas')->findOrFail($id);

        $validated = $request->validate([
            'nama_lengkap' => "required|string|regex:/^[a-zA-Z\\s\\.,\\']+$/|max:255",
            'nisn'         => 'nullable|string|regex:/^[0-9]+$/|max:20',
            'nomor_induk'  => 'nullable|string|regex:/^[0-9]+$/|max:50',
            'bb'           => 'nullable|numeric',
            'tb'           => 'nullable|numeric',
            'lk'           => 'nullable|numeric',
            'kelas_id'     => 'nullable|exists:kelas,id',
        ], [
            'nama_lengkap.regex' => 'Format nama harus berupa huruf.',
            'nisn.regex'         => 'NISN harus berupa angka.',
            'nomor_induk.regex'  => 'Nomor induk harus berupa angka.',
        ]);

        if (!empty($validated['kelas_id'])) {
            $targetKelas = \App\Models\Kelas::findOrFail($validated['kelas_id']);
            $sourceKelas = $source->kelas->first();
            
            if ($sourceKelas && $sourceKelas->tahun_ajaran_id === $targetKelas->tahun_ajaran_id) {
                return back()->withErrors(['kelas_id' => 'Siswa tidak dapat diduplikasi ke kelas pada tahun ajaran yang sama.']);
            }
        }

        // Salin data sumber, kemudian timpa dengan data baru
        $newData = array_merge(
            $source->only([
                'nama_panggilan', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
                'agama', 'anak_ke', 'nama_ayah', 'pekerjaan_ayah', 'nama_ibu', 'pekerjaan_ibu', 'no_hp',
                'alamat_jalan', 'alamat_kecamatan', 'alamat_kabupaten', 'alamat_provinsi',
                'wali_murid_id',
            ]),
            [
                'nama_lengkap'  => $validated['nama_lengkap'],
                'nisn'          => $validated['nisn']        ?? $source->nisn,
                'nomor_induk'   => $validated['nomor_induk'] ?? $source->nomor_induk,
                'bb'            => $validated['bb']          ?? null,
                'tb'            => $validated['tb']          ?? null,
                'lk'            => $validated['lk']          ?? null,
                // Reset absensi untuk tahun ajaran baru
                'total_hadir'   => 0,
                'total_alpha'   => 0,
                'total_izin'    => 0,
                'total_sakit'   => 0,
            ]
        );

        $newSiswa = Siswa::create($newData);

        if (!empty($validated['kelas_id'])) {
            $newSiswa->kelas()->sync([$validated['kelas_id']]);
        }

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diduplikasi untuk kenaikan kelas.');
    }

    public function edit($id)
    {
        return Inertia::render('Admin/Siswa/Edit', [
            'student'   => Siswa::with('kelas')->findOrFail($id),
            'guardians' => User::role('wali_murid')->get(),
            'classes'   => Kelas::with('tahun_ajaran')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $student   = Siswa::findOrFail($id);
        $validated = $request->validate($this->siswaRules(), $this->siswaMessages());

        // kelas_id bukan kolom di tabel siswa, pisahkan sebelum mass-assign
        $kelasId = $validated['kelas_id'] ?? null;
        unset($validated['kelas_id']);

        $student->update($validated);

        if ($request->filled('no_hp') && $student->wali_murid_id) {
            User::where('id', $student->wali_murid_id)->update(['no_hp' => $validated['no_hp']]);
        }

        $student->kelas()->sync($kelasId ? [$kelasId] : []);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Siswa::findOrFail($id)->delete();
        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    // ──────────────────────────────────────────────
    // Export & Cetak
    // ──────────────────────────────────────────────

    public function export(Request $request)
    {
        $query = Siswa::with(['wali_murid', 'kelas.tahun_ajaran']);

        if ($request->filled('search')) {
            $query->where(fn($q) => $q
                ->where('nama_lengkap', 'like', "%{$request->search}%")
                ->orWhere('nomor_induk', 'like', "%{$request->search}%")
            );
        }

        if ($request->filled('kelas_nama')) {
            if ($request->kelas_nama === 'unassigned') {
                $query->whereDoesntHave('kelas');
            } else {
                $query->whereHas('kelas', fn($q) => $q->where('kelas.nama', $request->kelas_nama));
            }
        }

        if ($request->filled('tahun_ajaran_id')) {
            $query->whereHas('kelas', fn($q) => $q->where('tahun_ajaran_id', $request->tahun_ajaran_id));
        }

        $students = $query->get();
        $filename = 'Data_Siswa_SIMPAUD_' . now()->format('Y-m-d_H-i') . '.xls';

        $headers = [
            'Content-Type'        => 'application/vnd.ms-excel',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        return response()->stream(function () use ($students) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, '<html xmlns:x="urn:schemas-microsoft-com:office:excel">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        table { border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11px; }
        th { background-color: #059669; color: #ffffff; font-weight: bold; border: 1px solid #047857; padding: 8px; text-align: center; }
        td { border: 1px solid #d1d5db; padding: 6px; vertical-align: top; }
        .alt { background-color: #f3f4f6; }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th style="width:40px;">No.</th>
                <th style="width:150px;">Nama Lengkap</th>
                <th style="width:120px;">Nama Panggilan</th>
                <th style="width:120px;">Nomor Induk</th>
                <th style="width:90px;">Jenis Kelamin</th>
                <th style="width:120px;">Tempat Lahir</th>
                <th style="width:90px;">Tanggal Lahir</th>
                <th style="width:90px;">Agama</th>
                <th style="width:90px;">Anak Ke</th>
                <th style="width:100px;">Kelas Saat Ini</th>
                <th style="width:100px;">Tahun Ajaran</th>
                <th style="width:150px;">Nama Akun Wali Murid</th>
                <th style="width:150px;">Nama Ayah Kandung</th>
                <th style="width:150px;">Pekerjaan Ayah</th>
                <th style="width:150px;">Nama Ibu Kandung</th>
                <th style="width:150px;">Pekerjaan Ibu</th>
                <th style="width:120px;">Nomor Telepon / WA</th>
                <th style="width:150px;">Alamat - Jalan</th>
                <th style="width:120px;">Alamat - Kecamatan</th>
                <th style="width:120px;">Alamat - Kabupaten/Kota</th>
                <th style="width:120px;">Alamat - Provinsi</th>
                <th style="width:80px;">BB (kg)</th>
                <th style="width:80px;">TB (cm)</th>
                <th style="width:80px;">LK (cm)</th>
                <th style="background-color:#F59E0B;width:80px;">Sakit (Hari)</th>
                <th style="background-color:#3B82F6;width:80px;">Izin (Hari)</th>
                <th style="background-color:#EF4444;width:80px;">Alpha (Hari)</th>
            </tr>
        </thead>
        <tbody>');

            foreach ($students as $i => $s) {
                $kelasNama   = 'Belum Masuk Kelas';
                $tahunAjaran = '-';

                if ($s->kelas && $s->kelas->isNotEmpty()) {
                    $kelasNama   = $s->kelas->first()->nama;
                    $tahunAjaran = $s->kelas->first()->tahun_ajaran?->nama ?? '-';
                }

                $alt = $i % 2 !== 0 ? ' class="alt"' : '';

                $row  = "<tr{$alt}>";
                $row .= "<td style='text-align:center;'>" . ($i + 1) . "</td>";
                $row .= "<td>" . htmlspecialchars($s->nama_lengkap   ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->nama_panggilan ?? '-') . "</td>";
                $row .= "<td style=\"mso-number-format:'\\@';\">" . htmlspecialchars($s->nomor_induk ?? 'Belum Diisi') . "</td>";
                $row .= "<td style='text-align:center;'>" . htmlspecialchars($s->jenis_kelamin ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->tempat_lahir  ?? '-') . "</td>";
                $row .= "<td style='text-align:center;'>" . ($s->tanggal_lahir ? $s->tanggal_lahir->format('d/m/Y') : '-') . "</td>";
                $row .= "<td style='text-align:center;'>" . htmlspecialchars($s->agama          ?? '-') . "</td>";
                $row .= "<td style='text-align:center;'>" . htmlspecialchars($s->anak_ke        ?? '-') . "</td>";
                $row .= "<td style='text-align:center;font-weight:bold;'>" . htmlspecialchars($kelasNama) . "</td>";
                $row .= "<td style='text-align:center;'>" . htmlspecialchars($tahunAjaran) . "</td>";
                $row .= "<td>" . htmlspecialchars($s->wali_murid?->name ?? 'Belum Ditautkan') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->nama_ayah       ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->pekerjaan_ayah  ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->nama_ibu        ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->pekerjaan_ibu   ?? '-') . "</td>";
                $row .= "<td style=\"mso-number-format:'\\@';\">" . htmlspecialchars($s->no_hp ?? 'Belum Diisi') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->alamat_jalan     ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->alamat_kecamatan ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->alamat_kabupaten ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->alamat_provinsi  ?? '-') . "</td>";
                $row .= "<td style='text-align:center;'>" . htmlspecialchars($s->bb ?? '0') . "</td>";
                $row .= "<td style='text-align:center;'>" . htmlspecialchars($s->tb ?? '0') . "</td>";
                $row .= "<td style='text-align:center;'>" . htmlspecialchars($s->lk ?? '0') . "</td>";
                $row .= "<td style='text-align:center;background-color:#FEF3C7;font-weight:bold;'>" . htmlspecialchars($s->total_sakit ?? '0') . "</td>";
                $row .= "<td style='text-align:center;background-color:#DBEAFE;font-weight:bold;'>" . htmlspecialchars($s->total_izin  ?? '0') . "</td>";
                $row .= "<td style='text-align:center;background-color:#FEE2E2;font-weight:bold;'>" . htmlspecialchars($s->total_alpha ?? '0') . "</td>";
                $row .= "</tr>";

                fwrite($handle, $row);
            }

            fwrite($handle, '</tbody></table></body></html>');
            fclose($handle);
        }, 200, $headers);
    }

    public function cetakIdentitas($id)
    {
        $s = Siswa::with(['kelas.tahun_ajaran', 'wali_murid'])->findOrFail($id);

        $kelasAktif  = ($s->kelas && $s->kelas->isNotEmpty()) ? $s->kelas->first() : null;
        $kelasNama   = $kelasAktif?->nama  ?? '-';
        $kelasGrup   = $kelasAktif?->fase  ?? '-';
        $tahunAjaran = $kelasAktif?->tahun_ajaran?->nama ?? '-';
        $semester    = $kelasAktif
            ? ($kelasAktif->semester == 2 ? 'Semester 2 (Genap)' : 'Semester 1 (Ganjil)')
            : '-';

        $bulanId  = ['','Januari','Februari','Maret','April','Mei','Juni',
                       'Juli','Agustus','September','Oktober','November','Desember'];
        $tglLahir = $s->tanggal_lahir
            ? "{$s->tanggal_lahir->day} {$bulanId[$s->tanggal_lahir->month]} {$s->tanggal_lahir->year}"
            : '-';

        $ttl   = ($s->tempat_lahir ?? '-') . ', ' . $tglLahir;
        $jk    = $s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
        $alamat = collect([$s->alamat_jalan, $s->alamat_kecamatan, $s->alamat_kabupaten, $s->alamat_provinsi])
                    ->filter()->implode(', ');

        $kepalaSekolah = 'Kepala Sekolah';

        return view('exports.cetak-identitas', compact(
            's', 'kelasNama', 'kelasGrup', 'tahunAjaran',
            'semester', 'tglLahir', 'ttl', 'jk', 'alamat', 'kepalaSekolah'
        ));
    }
}
