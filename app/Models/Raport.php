<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Raport extends Model
{
    protected $table = 'raport';
    protected $fillable = [
        'siswa_id', 'kelas_id', 'tahun_ajaran_id', 'guru_id',
        'data_nilai', 'narasi_per_tujuan', 'catatan_guru',
        'total_hadir', 'total_sakit', 'total_izin', 'total_alpha',
        'status', 'fotos',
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
}
