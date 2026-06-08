<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = [
        'nama_lengkap', 'nama_panggilan', 'nisn', 'jenis_kelamin',
        'tempat_lahir', 'tanggal_lahir', 'agama', 'nomor_induk',
        'nama_ayah', 'pekerjaan_ayah', 'nama_ibu', 'pekerjaan_ibu',
        'anak_ke', 'no_hp', 'alamat_jalan', 'alamat_kecamatan',
        'alamat_kabupaten', 'alamat_provinsi', 'total_hadir', 'total_alpha',
        'total_izin', 'total_sakit', 'wali_murid_id', 'bb', 'tb', 'lk',
    ];

    protected $casts = [
        'nisn'          => 'encrypted',
        'nomor_induk'   => 'encrypted',
        'nama_ibu'      => 'encrypted',
        'tanggal_lahir' => 'date',
    ];

    // Fallback ke no_hp wali murid jika siswa tidak memiliki nomor sendiri
    public function getNoHpAttribute($value)
    {
        return $value ?? $this->wali_murid?->no_hp;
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
