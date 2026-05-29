<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourDestination extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'nearby_services' => 'array',
        'is_accessible' => 'boolean',
        'rating' => 'decimal:2',
    ];

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
}
