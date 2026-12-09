<?php

namespace App\Models;

use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PoultryHatch extends Model
{
    protected $guarded = [];

    protected $casts = [
        'schedule_date' => 'date',
        'setting_date' => 'date',
        'candling_date' => 'date',
        'transfer_date' => 'date',
        'hatch_date' => 'date',
        'eggs_set' => 'integer',
        'standard_hatchability_pct' => 'float',
        'estimated_chicks' => 'integer',
        'actual_chicks' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (PoultryHatch $hatch): void {
            if (! $hatch->name) {
                $hatch->name = NamingSeries::next('poultry_hatches', 'HTCH');
            }
        });

        static::saving(function (PoultryHatch $hatch): void {
            if ($hatch->standard_hatchability_pct) {
                $hatch->estimated_chicks = (int) round(((float) $hatch->eggs_set) * ((float) $hatch->standard_hatchability_pct) / 100.0);
            } else {
                $hatch->estimated_chicks = null;
            }
        });
    }

    public function hatchery(): BelongsTo
    {
        return $this->belongsTo(PoultryHatchery::class, 'hatchery_id');
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(PoultryChickTransfer::class, 'hatch_id');
    }
}
