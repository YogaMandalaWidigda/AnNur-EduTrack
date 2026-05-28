<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimelineComment extends Model
{
    protected $table = 'timeline_comments';
    protected $fillable = [
        'timeline_post_id',
        'user_id',
        'komentar',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    public function post()
    {
        return $this->belongsTo(TimelinePost::class, 'timeline_post_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}




