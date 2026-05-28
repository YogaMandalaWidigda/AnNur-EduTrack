<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimelinePost extends Model
{
    protected $table = 'timeline_posts';
    protected $fillable = [
        'user_id',
        'kelas_id',
        'tipe',
        'judul',
        'konten',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function media()
    {
        return $this->hasMany(TimelineMedia::class, 'timeline_post_id')->orderBy('urutan');
    }

    public function comments()
    {
        return $this->hasMany(TimelineComment::class, 'timeline_post_id')->latest();
    }

    public function approvedComments()
    {
        return $this->hasMany(TimelineComment::class, 'timeline_post_id')->where('is_approved', true)->latest();
    }
}



