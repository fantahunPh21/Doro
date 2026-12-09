<?php

namespace App\Models;

use App\Services\NamingSeries;
use App\Services\StockService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockEntry extends Model
{
    protected $guarded = [];

    protected $casts = [
        'posting_date' => 'date',
        'docstatus' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (StockEntry $entry): void {
            if (! $entry->name) {
                $entry->name = NamingSeries::next('stock_entries', 'MAT-STE');
            }
            if (! $entry->posting_date) {
                $entry->posting_date = now()->toDateString();
            }
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockEntryItem::class);
    }

    public function submit(): self
    {
        return StockService::submit($this);
    }

    public function cancel(): self
    {
        return StockService::cancel($this);
    }
}
