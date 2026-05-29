<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcoReport extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'before_photos' => 'array',
        'after_photos' => 'array',
    ];
}
