<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourRoute extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'recommendations' => 'array',
        'is_inclusive' => 'boolean',
    ];

    public function points()
    {
        return $this->hasMany(TourRoutePoint::class)->orderBy('sort_order');
    }
}
