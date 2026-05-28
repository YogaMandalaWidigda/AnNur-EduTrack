<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = [
        'nama_lengkap',
        'nama_panggilan',
        'nisn',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'nomor_induk',
        'nama_ayah',
        'nama_ibu',
        'no_hp',
        'alamat_jalan',
        'alamat_kecamatan',
        'alamat_kabupaten',
        'alamat_provinsi',
        'total_alpha',
        'total_izin',
        'total_sakit',
        'wali_murid_id',
        'bb',
        'tb',
        'lk'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'nama_ayah' => 'encrypted',
        'nama_ibu' => 'encrypted',
        'tanggal_lahir' => 'date',
    ];

    public function getNoHpAttribute($value)
    {
        if ($value) {
            return $value;
        }

        return $this->wali_murid ? $this->wali_murid->no_hp : null;
    }

    public function wali_murid()
    {
        return $this->belongsTo(User::class, 'wali_murid_id');
    }

    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_siswa', 'siswa_id', 'kelas_id');
    }
}

