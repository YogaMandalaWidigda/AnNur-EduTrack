<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with(['wali_murid', 'kelas.tahun_ajaran']);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nomor_induk', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('kelas_id')) {
            if ($request->kelas_id === 'unassigned') {
                $query->whereDoesntHave('kelas');
            } else {
                $query->whereHas('kelas', function($q) use ($request) {
                    $q->where('kelas.id', $request->kelas_id);
                });
            }
        } 
        
        if ($request->filled('tahun_ajaran_id')) {
            $query->whereHas('kelas', function($q) use ($request) {
                $q->where('tahun_ajaran_id', $request->tahun_ajaran_id);
            });
        }

        $students = $query->paginate(10)->withQueryString();
        $activeYear = TahunAjaran::where('is_active', true)->first();
        $years = TahunAjaran::orderBy('nama', 'desc')->get();
        $guardians = User::role('wali_murid')->get();
        
        $selectedYearId = $request->input('tahun_ajaran_id');

        $classes = $selectedYearId
            ? Kelas::where('tahun_ajaran_id', $selectedYearId)->get()
            : Kelas::all();

        return Inertia::render('Admin/Siswa/Index', [
            'students' => $students,
            'guardians' => $guardians,
            'activeYear' => $activeYear,
            'years' => $years,
            'classes' => $classes,
            'filters' => $request->only(['search', 'kelas_id', 'tahun_ajaran_id'])
        ]);
    }

    public function create()
    {
        $guardians = User::role('wali_murid')->get();
        $activeYear = TahunAjaran::where('is_active', true)->first();
        $classes = Kelas::with('tahun_ajaran')->where('tahun_ajaran_id', $activeYear->id ?? null)->get();

        return Inertia::render('Admin/Siswa/Create', [
            'guardians' => $guardians,
            'classes' => $classes
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|regex:/^[a-zA-Z\s\.,]+$/|max:255',
            'nama_panggilan' => 'nullable|string|regex:/^[a-zA-Z\s\.,]+$/|max:255',
            'nomor_induk' => 'nullable|string|regex:/^[0-9]+$/|max:50',
            'jenis_kelamin' => 'in:L,P',
            'tempat_lahir' => 'string|max:255',
            'tanggal_lahir' => 'date',
            'agama' => 'string|max:50',
            'nama_ayah' => 'nullable|string|regex:/^[a-zA-Z\s\.,]+$/|max:255',
            'nama_ibu' => 'nullable|string|regex:/^[a-zA-Z\s\.,]+$/|max:255',
            'no_hp' => 'nullable|string|regex:/^08[0-9]+$/|max:20',
            'alamat_jalan' => 'nullable|string|max:255',
            'alamat_kecamatan' => 'nullable|string|max:255',
            'alamat_kabupaten' => 'nullable|string|max:255',
            'alamat_provinsi' => 'nullable|string|max:255',
            'bb' => 'nullable|numeric',
            'tb' => 'nullable|numeric',
            'lk' => 'nullable|numeric',
            'total_alpha' => 'nullable|integer',
            'total_izin' => 'nullable|integer',
            'total_sakit' => 'nullable|integer',
            'wali_murid_id' => 'nullable|exists:users,id',
            'kelas_id' => 'nullable|exists:kelas,id'
        ], [
            'nama_lengkap.regex' => 'Format nama harus berupa huruf.',
            'nama_panggilan.regex' => 'Format nama harus berupa huruf.',
            'nama_ayah.regex' => 'Format nama harus berupa huruf.',
            'nama_ibu.regex' => 'Format nama harus berupa huruf.',
            'no_hp.regex' => 'Format nomor handphone harus angka.',
            'nomor_induk.regex' => 'Format nomor induk harus angka.',
        ]);

        $siswa = Siswa::create($validated);

        if ($request->filled('no_hp') && $siswa->wali_murid_id) {
            User::where('id', $siswa->wali_murid_id)->update(['no_hp' => $validated['no_hp']]);
        }
        
        if ($request->filled('kelas_id')) {
            $siswa->kelas()->sync([$request->kelas_id]);
        }

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $student = Siswa::with('kelas')->findOrFail($id);
        $guardians = User::role('wali_murid')->get();
        $activeYear = TahunAjaran::where('is_active', true)->first();
        $classes = Kelas::with('tahun_ajaran')->get(); 

        return Inertia::render('Admin/Siswa/Edit', [
            'student' => $student,
            'guardians' => $guardians,
            'classes' => $classes
        ]);
    }

    public function update(Request $request, $id)
    {
        $student = Siswa::findOrFail($id);
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|regex:/^[a-zA-Z\s\.,]+$/|max:255',
            'nama_panggilan' => 'nullable|string|regex:/^[a-zA-Z\s\.,]+$/|max:255',
            'nomor_induk' => 'nullable|string|regex:/^[0-9]+$/|max:50',
            'jenis_kelamin' => 'in:L,P',
            'tempat_lahir' => 'string|max:255',
            'tanggal_lahir' => 'date',
            'agama' => 'string|max:20',
            'nama_ayah' => 'nullable|string|regex:/^[a-zA-Z\s\.,]+$/|max:255',
            'nama_ibu' => 'nullable|string|regex:/^[a-zA-Z\s\.,]+$/|max:255',
            'no_hp' => 'nullable|string|regex:/^08[0-9]+$/|max:20',
            'alamat_jalan' => 'nullable|string|max:255',
            'alamat_kecamatan' => 'nullable|string|max:255',
            'alamat_kabupaten' => 'nullable|string|max:255',
            'alamat_provinsi' => 'nullable|string|max:255',
            'bb' => 'nullable|numeric',
            'tb' => 'nullable|numeric',
            'lk' => 'nullable|numeric',
            'total_alpha' => 'nullable|integer',
            'total_izin' => 'nullable|integer',
            'total_sakit' => 'nullable|integer',
            'wali_murid_id' => 'nullable|exists:users,id',
            'kelas_id' => 'nullable|exists:kelas,id'
        ], [
            'nama_lengkap.regex' => 'Format nama harus berupa huruf.',
            'nama_panggilan.regex' => 'Format nama harus berupa huruf.',
            'nama_ayah.regex' => 'Format nama harus berupa huruf.',
            'nama_ibu.regex' => 'Format nama harus berupa huruf.',
            'no_hp.regex' => 'Format nomor handphone harus angka.',
        ]);

        $student->update($validated);

        if ($request->filled('no_hp') && $student->wali_murid_id) {
            User::where('id', $student->wali_murid_id)->update(['no_hp' => $validated['no_hp']]);
        }
        
        if ($request->has('kelas_id')) {
            $student->kelas()->sync($request->kelas_id ? [$request->kelas_id] : []);
        }

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $student = Siswa::findOrFail($id);
        $student->delete();
        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $query = Siswa::with(['wali_murid', 'kelas.tahun_ajaran']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nomor_induk', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('kelas_id')) {
            if ($request->kelas_id === 'unassigned') {
                $query->whereDoesntHave('kelas');
            } else {
                $query->whereHas('kelas', fn($q) => $q->where('kelas.id', $request->kelas_id));
            }
        }

        if ($request->filled('tahun_ajaran_id')) {
            $query->whereHas('kelas', fn($q) => $q->where('tahun_ajaran_id', $request->tahun_ajaran_id));
        }

        $students = $query->get();
        $filename = 'Data_Siswa_SIMPAUD_' . now()->format('Y-m-d_H-i') . '.xls';

        $headers = [
            'Content-Type'        => 'application/vnd.ms-excel',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($students) {
            $handle = fopen('php://output', 'w');
            
            // Tulis Header HTML untuk Excel
            $htmlHeader = '<html xmlns:x="urn:schemas-microsoft-com:office:excel">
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
                <th style="width: 40px;">No.</th>
                <th style="width: 150px;">Nama Lengkap</th>
                <th style="width: 120px;">Nama Panggilan</th>
                <th style="width: 120px;">Nomor Induk</th>
                <th style="width: 90px;">Jenis Kelamin</th>
                <th style="width: 120px;">Tempat Lahir</th>
                <th style="width: 90px;">Tanggal Lahir</th>
                <th style="width: 90px;">Agama</th>
                <th style="width: 100px;">Kelas Saat Ini</th>
                <th style="width: 100px;">Tahun Ajaran</th>
                <th style="width: 150px;">Nama Akun Wali Murid</th>
                <th style="width: 150px;">Nama Ayah Kandung</th>
                <th style="width: 150px;">Nama Ibu Kandung</th>
                <th style="width: 120px;">Nomor Telepon / WA</th>
                <th style="width: 150px;">Alamat - Jalan</th>
                <th style="width: 120px;">Alamat - Kecamatan</th>
                <th style="width: 120px;">Alamat - Kabupaten/Kota</th>
                <th style="width: 120px;">Alamat - Provinsi</th>
                <th style="width: 80px;">BB (kg)</th>
                <th style="width: 80px;">TB (cm)</th>
                <th style="width: 80px;">LK (cm)</th>
                <th style="background-color:#F59E0B; width: 80px;">Sakit (Hari)</th>
                <th style="background-color:#3B82F6; width: 80px;">Izin (Hari)</th>
                <th style="background-color:#EF4444; width: 80px;">Alpha (Hari)</th>
            </tr>
        </thead>
        <tbody>';
            fwrite($handle, $htmlHeader);

            foreach ($students as $i => $s) {
                $kelasNama = 'Belum Masuk Kelas';
                $tahunAjaran = '-';
                if ($s->kelas && $s->kelas->isNotEmpty()) {
                    $kelasNama = $s->kelas->first()->nama;
                    $tahunAjaran = $s->kelas->first()->tahun_ajaran ? $s->kelas->first()->tahun_ajaran->nama : '-';
                }

                $rowClass = $i % 2 !== 0 ? ' class="alt"' : '';
                
                $row = "<tr{$rowClass}>";
                $row .= "<td style='text-align:center;'>" . ($i + 1) . "</td>";
                $row .= "<td>" . htmlspecialchars($s->nama_lengkap ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->nama_panggilan ?? '-') . "</td>";
                $row .= "<td style=\"mso-number-format:'\@';\">" . htmlspecialchars($s->nomor_induk ?? 'Belum Diisi') . "</td>";
                $row .= "<td style='text-align:center;'>" . htmlspecialchars($s->jenis_kelamin ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->tempat_lahir ?? '-') . "</td>";
                $row .= "<td style=\"text-align:center;\">" . ($s->tanggal_lahir ? $s->tanggal_lahir->format('d/m/Y') : '-') . "</td>";
                $row .= "<td style='text-align:center;'>" . htmlspecialchars($s->agama ?? '-') . "</td>";
                $row .= "<td style=\"text-align:center; font-weight:bold;\">" . htmlspecialchars($kelasNama) . "</td>";
                $row .= "<td style=\"text-align:center;\">" . htmlspecialchars($tahunAjaran) . "</td>";
                $row .= "<td>" . htmlspecialchars($s->wali_murid ? $s->wali_murid->name : 'Belum Ditautkan') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->nama_ayah ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->nama_ibu ?? '-') . "</td>";
                $row .= "<td style=\"mso-number-format:'\@';\">" . htmlspecialchars($s->no_hp ?? 'Belum Diisi') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->alamat_jalan ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->alamat_kecamatan ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->alamat_kabupaten ?? '-') . "</td>";
                $row .= "<td>" . htmlspecialchars($s->alamat_provinsi ?? '-') . "</td>";
                $row .= "<td style=\"text-align:center;\">" . htmlspecialchars($s->bb ?? '0') . "</td>";
                $row .= "<td style=\"text-align:center;\">" . htmlspecialchars($s->tb ?? '0') . "</td>";
                $row .= "<td style=\"text-align:center;\">" . htmlspecialchars($s->lk ?? '0') . "</td>";
                $row .= "<td style=\"text-align:center; background-color:#FEF3C7; font-weight:bold;\">" . htmlspecialchars($s->total_sakit ?? '0') . "</td>";
                $row .= "<td style=\"text-align:center; background-color:#DBEAFE; font-weight:bold;\">" . htmlspecialchars($s->total_izin ?? '0') . "</td>";
                $row .= "<td style=\"text-align:center; background-color:#FEE2E2; font-weight:bold;\">" . htmlspecialchars($s->total_alpha ?? '0') . "</td>";
                $row .= "</tr>";
                
                fwrite($handle, $row);
            }

            fwrite($handle, '</tbody></table></body></html>');
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}


