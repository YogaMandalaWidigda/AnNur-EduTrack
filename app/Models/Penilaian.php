<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';
    protected $fillable = [
        'siswa_id', 'kelas_id', 'tahun_ajaran_id', 'guru_id',
        'jenis', 'tanggal', 'tanggal_akhir',
        'data_nilai', 'narasi_per_tujuan', 'catatan', 'fotos',
    ];

    protected $casts = [
        'data_nilai'        => 'array',
        'narasi_per_tujuan' => 'array',
        'fotos'             => 'array',
    ];


    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function tahun_ajaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function arsips()
    {
        return $this->hasMany(PenilaianArsip::class, 'penilaian_id')->orderByDesc('archived_at');
    }

    /**
     * @return array{rata_rata: float, elemen_rata_rata: array<string, float>}
     */
    public function kalkulasiSkor(): array
    {
        $dataNilai = is_string($this->data_nilai)
            ? json_decode($this->data_nilai, true)
            : ($this->data_nilai ?? []);

        $totalScore  = 0;
        $count       = 0;
        $elemenStats = [];

        foreach ($dataNilai as $elemen => $tujuans) {
            if (!is_array($tujuans)) continue;
            $elemenStats[$elemen] ??= ['total' => 0, 'count' => 0];
            foreach ($tujuans as $score) {
                if (!is_numeric($score)) continue;
                $val = intval($score);
                $totalScore += $val;
                $count++;
                $elemenStats[$elemen]['total'] += $val;
                $elemenStats[$elemen]['count']++;
            }
        }

        $elemenRataRata = [];
        foreach ($elemenStats as $elemen => $stats) {
            $elemenRataRata[$elemen] = $stats['count'] > 0
                ? round($stats['total'] / $stats['count'], 2)
                : 0;
        }

        return [
            'rata_rata'        => $count > 0 ? round($totalScore / $count, 2) : 0,
            'elemen_rata_rata' => $elemenRataRata,
        ];
    }

    public function tanggalLabel(): string
    {
        if (!$this->tanggal) {
            return $this->jenis ?? 'Semester';
        }
        return $this->tanggal instanceof \DateTime
            ? $this->tanggal->format('Y-m-d')
            : substr($this->tanggal, 0, 10);
    }

    public function archiveCurrentState(): PenilaianArsip
    {
        return PenilaianArsip::create([
            'penilaian_id'    => $this->id,
            'siswa_id'        => $this->siswa_id,
            'kelas_id'        => $this->kelas_id,
            'tahun_ajaran_id' => $this->tahun_ajaran_id,
            'guru_id'         => $this->guru_id,
            'jenis'           => $this->jenis,
            'tanggal'         => $this->tanggal,
            'tanggal_akhir'   => $this->tanggal_akhir,
            'data_nilai'      => $this->data_nilai,
            'catatan'         => $this->catatan,
            'archived_at'     => now(),
        ]);
    }
}
