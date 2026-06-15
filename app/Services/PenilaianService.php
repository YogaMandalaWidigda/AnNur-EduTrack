<?php

namespace App\Services;

use App\Models\Penilaian;
use App\Models\TujuanPembelajaran;
use Carbon\Carbon;

class PenilaianService
{
    /**
     * Rekap nilai bulanan dari semua penilaian mingguan dalam bulan yang sama.
     * Rata-rata tiap tujuan dibulatkan ke integer.
     */
    public function rekapBulanan(int $siswaId, int $kelasId, int $tahunAjaranId, int $guruId, string $tanggalMinggu): void
    {
        $bulanMulai = Carbon::parse($tanggalMinggu)->startOfMonth()->toDateString();
        $bulanAkhir  = Carbon::parse($tanggalMinggu)->endOfMonth()->toDateString();

        $mingguan = Penilaian::where('siswa_id', $siswaId)
            ->where('kelas_id', $kelasId)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->where('jenis', 'Mingguan')
            ->whereBetween('tanggal', [$bulanMulai, $bulanAkhir])
            ->get();

        $endOfMonth = Carbon::parse($tanggalMinggu)->endOfMonth();
        $totalMinggu = $endOfMonth->day > 28 ? 5 : 4;

        if ($mingguan->count() < $totalMinggu) {
            Penilaian::where('siswa_id', $siswaId)
                ->where('kelas_id', $kelasId)
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->where('jenis', 'Bulanan')
                ->where('tanggal', $bulanMulai)
                ->delete();
            return;
        }

        if ($mingguan->isEmpty()) return;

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
        $bulananNarasi = [];

        foreach ($nilaiAggregate as $key => $total) {
            [$elemen, $tujuan] = explode('||', $key, 2);
            if (!isset($bulananNilai[$elemen])) $bulananNilai[$elemen] = [];
            $bulananNilai[$elemen][$tujuan] = round($total / $nilaiCount[$key]);
        }

        $tujuanList = TujuanPembelajaran::whereHas('narasis')
            ->with(['elemen', 'narasis'])->get();

        foreach ($tujuanList as $tp) {
            $elemenNama = $tp->elemen->nama ?? 'Umum';
            $nilaiRataRata = $bulananNilai[$elemenNama][$tp->deskripsi] ?? null;
            if ($nilaiRataRata === null) continue;

            $narasiList = [];
            foreach ($mingguan as $p) {
                $narasiEdit = $p->narasi_per_tujuan[$tp->id] ?? null;
                if ($narasiEdit) {
                    $narasiList[] = $narasiEdit;
                } else {
                    $nilaiMinggu = $p->data_nilai[$elemenNama][$tp->deskripsi] ?? null;
                    $narasiDefault = $tp->narasis->firstWhere('nilai', $nilaiMinggu)?->narasi;
                    if ($narasiDefault) $narasiList[] = $narasiDefault;
                }
            }

            $narasiUnik = array_values(array_unique($narasiList));
            if (!empty($narasiUnik)) {
                $bulananNarasi[$tp->id] = implode(' ', $narasiUnik);
            }
        }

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
                'catatan'           => 'Rekap otomatis dari ' . $mingguan->count() . ' penilaian mingguan bulan ' . Carbon::parse($bulanMulai)->translatedFormat('F Y'),
            ]
        );
    }

    /**
     * Rekap nilai semester dari rata-rata semua penilaian bulanan.
     * Jika belum ada bulanan, fallback ke mingguan.
     */
    public function rekapSemester(int $siswaId, int $kelasId, int $tahunAjaranId, int $guruId): void
    {
        $bulanan = Penilaian::where('siswa_id', $siswaId)
            ->where('kelas_id', $kelasId)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->where('jenis', 'Bulanan')
            ->orderBy('tanggal', 'desc')
            ->get();

        if ($bulanan->count() < 3) {
            Penilaian::where('siswa_id', $siswaId)
                ->where('kelas_id', $kelasId)
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->where('jenis', 'Semester')
                ->delete();
            return;
        }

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

        $semesterNilai  = [];
        $semesterNarasi = [];

        foreach ($nilaiAggregate as $key => $total) {
            [$elemen, $tujuan] = explode('||', $key, 2);
            if (!isset($semesterNilai[$elemen])) $semesterNilai[$elemen] = [];
            $semesterNilai[$elemen][$tujuan] = round($total / $nilaiCount[$key]);
        }

        $tujuanList = TujuanPembelajaran::whereHas('narasis')
            ->with(['elemen', 'narasis'])->get();

        foreach ($tujuanList as $tp) {
            $elemenNama    = $tp->elemen->nama ?? 'Umum';
            $nilaiSemester = $semesterNilai[$elemenNama][$tp->deskripsi] ?? null;
            if ($nilaiSemester === null) continue;

            $narasiList = [];
            foreach ($bulanan as $p) {
                $narasiEdit = $p->narasi_per_tujuan[$tp->id] ?? null;
                if ($narasiEdit) {
                    $narasiList[] = $narasiEdit;
                } else {
                    $nilaiB = $p->data_nilai[$elemenNama][$tp->deskripsi] ?? null;
                    $narasiDefault = $tp->narasis->firstWhere('nilai', $nilaiB)?->narasi;
                    if ($narasiDefault) $narasiList[] = $narasiDefault;
                }
            }

            $narasiUnik = array_values(array_unique($narasiList));
            if (!empty($narasiUnik)) {
                $narasiSemesterDefault = $tp->narasis->firstWhere('nilai', $nilaiSemester)?->narasi;
                if ($narasiSemesterDefault) array_unshift($narasiUnik, $narasiSemesterDefault);
                $semesterNarasi[$tp->id] = implode(' ', array_values(array_unique($narasiUnik)));
            }
        }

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
                'catatan'           => 'Rekap otomatis dari ' . $bulanan->count() . ' penilaian.',
            ]
        );
    }
}
