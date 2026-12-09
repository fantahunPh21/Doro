<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoultryHatchery extends Model
{
    protected $guarded = [];

    protected $casts = [
        'capacity_eggs' => 'integer',
        'is_active' => 'boolean',
    ];
}
