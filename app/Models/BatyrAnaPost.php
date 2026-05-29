<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatyrAnaPost extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'reading_time_minutes' => 'integer',
        'views_count' => 'integer',
        'thanks_count' => 'integer',
        'comments_count' => 'integer',
    ];

    public function comments()
    {
        return $this->hasMany(BatyrAnaComment::class);
    }

    public function approvedComments()
    {
        return $this->hasMany(BatyrAnaComment::class)->where('status', 'approved')->latest();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
