<?php

namespace App\Models;

use App\Services\NamingSeries;
use App\Services\StockService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PoultryOrganicFertilizer extends Model
{
    protected $guarded = [];

    protected $casts = [
        'collection_date' => 'date',
        'raw_litter_kg' => 'float',
        'processed_fertilizer_kg' => 'float',
        'conversion_yield_pct' => 'float',
        'moisture_pct' => 'float',
        'docstatus' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (PoultryOrganicFertilizer $fert): void {
            if (! $fert->name) {
                $fert->name = NamingSeries::next('poultry_organic_fertilizers', 'FERT');
            }
            if (! $fert->shed_id && $fert->batch_id) {
                $fert->shed_id = PoultryBatch::whereKey($fert->batch_id)->value('shed_id');
            }
        });

        static::saving(function (PoultryOrganicFertilizer $fert): void {
            if ((float) $fert->raw_litter_kg <= 0 || (float) $fert->processed_fertilizer_kg <= 0) {
                throw ValidationException::withMessages([
                    'raw_litter_kg' => 'Raw Litter and Processed Fertilizer weights must be greater than zero.',
                ]);
            }
            $fert->conversion_yield_pct = ((float) $fert->processed_fertilizer_kg / (float) $fert->raw_litter_kg) * 100.0;
        });
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(PoultryBatch::class, 'batch_id');
    }

    public function shed(): BelongsTo
    {
        return $this->belongsTo(PoultryShed::class, 'shed_id');
    }

    public function fertilizerItem(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'fertilizer_item_id');
    }

    public function targetWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'target_warehouse_id');
    }

    public function stockEntry(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class, 'stock_entry_id');
    }

    public function submit(): self
    {
        return DB::transaction(function (): self {
            if ($this->fertilizer_item_id && $this->target_warehouse_id && (float) $this->processed_fertilizer_kg > 0) {
                $companyId = Warehouse::whereKey($this->target_warehouse_id)->value('company_id');
                $se = StockEntry::create([
                    'stock_entry_type' => 'Material Receipt',
                    'company_id' => $companyId,
                    'posting_date' => Carbon::parse($this->collection_date)->toDateString(),
                    'remarks' => "Organic fertilizer receipt for {$this->name}",
                ]);
                $se->items()->create([
                    'item_id' => $this->fertilizer_item_id,
                    't_warehouse_id' => $this->target_warehouse_id,
                    'qty' => (float) $this->processed_fertilizer_kg,
                    'conversion_factor' => 1,
                    'allow_zero_valuation_rate' => true,
                ]);
                StockService::submit($se);
                $this->stock_entry_id = $se->id;
            }

            $this->docstatus = 1;
            $this->saveQuietly();

            return $this->fresh();
        });
    }

    public function cancel(): self
    {
        return DB::transaction(function (): self {
            if ($this->stock_entry_id) {
                $se = StockEntry::find($this->stock_entry_id);
                if ($se && $se->docstatus === 1) {
                    StockService::cancel($se);
                }
            }

            $this->docstatus = 2;
            $this->saveQuietly();

            return $this->fresh();
        });
    }
}
