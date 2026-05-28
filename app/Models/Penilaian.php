<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';
    protected $fillable = [
        'siswa_id', 'kelas_id', 'tahun_ajaran_id', 'guru_id',
        'jenis', 'tanggal', 'tanggal_akhir',
        'data_nilai', 'narasi_per_tujuan', 'catatan', 'fotos'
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
     * Arsipkan state saat ini sebelum data diperbarui (untuk Mingguan/Bulanan).
     */
    public function archiveCurrentState(): PenilaianArsip
    {
        return PenilaianArsip::create([
            'penilaian_id'   => $this->id,
            'siswa_id'       => $this->siswa_id,
            'kelas_id'       => $this->kelas_id,
            'tahun_ajaran_id'=> $this->tahun_ajaran_id,
            'guru_id'        => $this->guru_id,
            'jenis'          => $this->jenis,
            'tanggal'        => $this->tanggal,
            'tanggal_akhir'  => $this->tanggal_akhir,
            'data_nilai'     => $this->data_nilai,
            'catatan'        => $this->catatan,
            'archived_at'    => now(),
        ]);
    }
}

