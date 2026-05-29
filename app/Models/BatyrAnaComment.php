<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatyrAnaComment extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'helpful_count' => 'integer',
        'published_at' => 'datetime',
    ];

    public function post()
    {
        return $this->belongsTo(BatyrAnaPost::class, 'batyr_ana_post_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
