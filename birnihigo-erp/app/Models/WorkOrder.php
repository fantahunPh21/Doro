<?php

namespace App\Models;

use App\Services\ManufacturingService;
use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkOrder extends Model
{
    protected $guarded = [];

    protected $casts = [
        'qty' => 'float',
        'produced_qty' => 'float',
        'planned_start_date' => 'datetime',
        'docstatus' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (WorkOrder $wo): void {
            if (! $wo->name) {
                $wo->name = NamingSeries::next('work_orders', 'MFG-WO');
            }
        });
    }

    public function productionItem(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'production_item_id');
    }

    public function bom(): BelongsTo
    {
        return $this->belongsTo(Bom::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function sourceWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'source_warehouse_id');
    }

    public function targetWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'target_warehouse_id');
    }

    public function complete(?float $qty = null): StockEntry
    {
        return ManufacturingService::completeWorkOrder($this, $qty);
    }
}
