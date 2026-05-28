<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimelineMedia extends Model
{
    protected $table = 'timeline_media';

    protected $fillable = [
        'timeline_post_id',
        'file_path',
        'file_name',
        'tipe',
        'urutan',
    ];

    public function post()
    {
        return $this->belongsTo(TimelinePost::class, 'timeline_post_id');
    }

    public function getUrlAttribute()
    {
        return asset('storage/' . $this->file_path);
    }

    protected $appends = ['url'];
}



