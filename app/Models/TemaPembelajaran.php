<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemaPembelajaran extends Model
{
    protected $table = 'tema_pembelajaran';
    protected $fillable = ['tahun_ajaran_id', 'nama', 'jenis', 'semester'];

    public function tahun_ajaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function tujuans()
    {
        return $this->hasMany(TujuanPembelajaran::class, 'tema_pembelajaran_id');
    }
}

