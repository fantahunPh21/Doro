<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Warehouse extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_group' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Warehouse $warehouse): void {
            if (! $warehouse->full_name && $warehouse->company_id) {
                $abbr = Company::whereKey($warehouse->company_id)->value('abbr') ?? 'CO';
                $warehouse->full_name = "{$warehouse->warehouse_name} - {$abbr}";
            }
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_warehouse_id');
    }
}
