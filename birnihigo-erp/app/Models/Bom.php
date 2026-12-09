<?php

namespace App\Models;

use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bom extends Model
{
    protected $guarded = [];

    protected $casts = [
        'quantity' => 'float',
        'total_cost' => 'float',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'docstatus' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Bom $bom): void {
            if (! $bom->name) {
                $bom->name = NamingSeries::next('boms', 'BOM');
            }
        });
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function uom(): BelongsTo
    {
        return $this->belongsTo(Uom::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BomItem::class);
    }
}
