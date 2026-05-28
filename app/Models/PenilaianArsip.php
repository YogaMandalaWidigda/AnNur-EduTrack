<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianArsip extends Model
{
    protected $table = 'penilaian_arsip';
    protected $fillable = [
        'penilaian_id', 'siswa_id', 'kelas_id', 'tahun_ajaran_id', 'guru_id',
        'jenis', 'tanggal', 'tanggal_akhir',
        'data_nilai', 'catatan', 'archived_at'
    ];

    protected $casts = [
        'data_nilai'  => 'array',
        'archived_at' => 'datetime',
    ];

    public function penilaian()
    {
        return $this->belongsTo(Penilaian::class, 'penilaian_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
}

