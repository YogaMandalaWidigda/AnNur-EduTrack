<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';
    protected $fillable = ['nama', 'nama_kurikulum', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }

    public function temas()
    {
        return $this->hasMany(TemaPembelajaran::class, 'tahun_ajaran_id');
    }
}

