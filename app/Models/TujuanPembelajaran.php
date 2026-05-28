<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TujuanPembelajaran extends Model
{
    protected $table = 'tujuan_pembelajaran';
    protected $fillable = ['tema_pembelajaran_id', 'elemen_id', 'kelas_id', 'deskripsi'];

    public function tema()
    {
        return $this->belongsTo(TemaPembelajaran::class, 'tema_pembelajaran_id');
    }

    public function elemen()
    {
        return $this->belongsTo(ElemenPembelajaran::class, 'elemen_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function narasis()
    {
        return $this->hasMany(NarasiPenilaian::class, 'tujuan_pembelajaran_id')->orderBy('nilai');
    }
}

