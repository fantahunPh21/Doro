<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PoultryVaccinationScheduleTemplate extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function breed(): BelongsTo
    {
        return $this->belongsTo(PoultryBreed::class, 'breed_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PoultryVaccinationScheduleItem::class, 'template_id');
    }
}
