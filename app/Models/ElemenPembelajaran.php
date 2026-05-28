<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ElemenPembelajaran extends Model
{
    protected $table = 'elemen_pembelajaran';
    protected $fillable = ['nama'];

    public function tujuans()
    {
        return $this->hasMany(TujuanPembelajaran::class, 'elemen_id');
    }
}

