<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'tracking_code',
        'user_id',
        'title',
        'author_name',
        'synopsis',
        'category',
        'manuscript_path',
        'cover_draft_path',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isbnTracking()
    {
        return $this->hasOne(IsbnTracking::class);
    }
}
