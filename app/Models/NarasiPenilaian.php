<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NarasiPenilaian extends Model
{
    protected $table = 'narasi_penilaian';
    protected $fillable = ['tujuan_pembelajaran_id', 'nilai', 'narasi'];

    public function tujuan()
    {
        return $this->belongsTo(TujuanPembelajaran::class, 'tujuan_pembelajaran_id');
    }
}
