<?php

namespace App\Http\Controllers\WaliMurid;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Penilaian;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class BerandaController extends Controller
{
    public function index()
    {
        $user     = Auth::user();
        $anakList = Siswa::where('wali_murid_id', $user->id)
            ->with(['kelas.tahun_ajaran'])
            ->get();

        $anakData = $anakList->map(fn($siswa) => $this->buildAnakData($siswa));

        $activeYear = TahunAjaran::where('is_active', true)->first();

        return Inertia::render('WaliMurid/Beranda', [
            'anak'           => $anakData,
            'activeYearName' => $activeYear?->nama ?? '-',
        ]);
    }

    public function pilihAnak(Request $request)
    {
        $request->validate(['anak_id' => 'nullable|exists:siswa,id']);

        if ($request->anak_id === null) {
            session()->forget('parent_selected_anak_id');
        } else {
            $siswa = Siswa::where('id', $request->anak_id)
                ->where('wali_murid_id', Auth::id())
                ->firstOrFail();

            session(['parent_selected_anak_id' => $siswa->id]);
        }

        return redirect()->back();
    }

    // ── Private ───────────────────────────────────────────────────────────────

    /**
     * Bangun data lengkap satu siswa: identitas, presensi, dan riwayat perkembangan.
     */
    private function buildAnakData(Siswa $siswa): array
    {
        $activeKelas      = $siswa->kelas->first();
        $kelasNama        = $activeKelas?->nama ?? 'Belum Ada Kelas';
        $tahunAjaranNama  = $activeKelas?->tahun_ajaran?->nama ?? '-';

        // Rekap presensi
        $presensiData  = Presensi::where('siswa_id', $siswa->id)->get();
        $presensiStats = [
            'Hadir' => $presensiData->where('status', 'Hadir')->count(),
            'Sakit' => $presensiData->where('status', 'Sakit')->count(),
            'Izin'  => $presensiData->where('status', 'Izin')->count(),
            'Alpha' => $presensiData->where('status', 'Alpha')->count(),
        ];

        // Riwayat perkembangan (menggunakan helper di Model Penilaian)
        $perkembanganHistory = Penilaian::where('siswa_id', $siswa->id)
            ->orderBy('tanggal')
            ->get()
            ->map(fn($p) => array_merge(
                ['tanggal' => $p->tanggalLabel(), 'jenis' => $p->jenis],
                $p->kalkulasiSkor()
            ))
            ->filter(fn($item) => $item['rata_rata'] > 0)
            ->values()
            ->toArray();

        return [
            'id'                   => $siswa->id,
            'nama_lengkap'         => $siswa->nama_lengkap,
            'nama_panggilan'       => $siswa->nama_panggilan,
            'nomor_induk'          => $siswa->nomor_induk,
            'nisn'                 => $siswa->nisn,
            'tanggal_lahir'        => $siswa->tanggal_lahir?->format('Y-m-d'),
            'tempat_lahir'         => $siswa->tempat_lahir,
            'jenis_kelamin'        => $siswa->jenis_kelamin,
            'agama'                => $siswa->agama,
            'nama_ayah'            => $siswa->nama_ayah,
            'pekerjaan_ayah'       => $siswa->pekerjaan_ayah,
            'nama_ibu'             => $siswa->nama_ibu,
            'pekerjaan_ibu'        => $siswa->pekerjaan_ibu,
            'anak_ke'              => $siswa->anak_ke,
            'no_hp'                => $siswa->no_hp,
            'alamat_jalan'         => $siswa->alamat_jalan,
            'alamat_kecamatan'     => $siswa->alamat_kecamatan,
            'alamat_kabupaten'     => $siswa->alamat_kabupaten,
            'alamat_provinsi'      => $siswa->alamat_provinsi,
            'bb'                   => $siswa->bb,
            'tb'                   => $siswa->tb,
            'lk'                   => $siswa->lk,
            'kelas_nama'           => $kelasNama,
            'tahun_ajaran_nama'    => $tahunAjaranNama,
            'presensi_stats'       => $presensiStats,
            'perkembangan_history' => $perkembanganHistory,
        ];
    }
}
