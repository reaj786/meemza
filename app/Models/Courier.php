<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    protected $fillable = [
        'name',
        'cities_available',
        'zones_available',
        'charge',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}