<?php

namespace App\Models;

use App\Domains\ErpCore\Services\NotificationService;
use App\Services\NamingSeries;
use App\Services\StockService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PoultryProcessingBatch extends Model
{
    protected $guarded = [];

    protected $casts = [
        'processing_date' => 'date',
        'birds_processed' => 'integer',
        'live_weight_kg' => 'float',
        'total_output_kg' => 'float',
        'dressing_yield_pct' => 'float',
        'halal_certified' => 'boolean',
        'haccp_cleared' => 'boolean',
        'chill_temperature_c' => 'float',
        'docstatus' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (PoultryProcessingBatch $proc): void {
            if (! $proc->name) {
                $proc->name = NamingSeries::next('poultry_processing_batches', 'PROC');
            }
        });

        static::saving(function (PoultryProcessingBatch $proc): void {
            $proc->validateBirdsAvailable();
        });
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(PoultryBatch::class, 'batch_id');
    }

    public function stockEntry(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class, 'stock_entry_id');
    }

    public function outputs(): HasMany
    {
        return $this->hasMany(PoultryProcessingOutput::class, 'processing_batch_id');
    }

    public function coldChainCheckpoints(): HasMany
    {
        return $this->hasMany(PoultryColdChainCheckpoint::class, 'processing_batch_id');
    }

    public function validateBirdsAvailable(): void
    {
        if (($this->birds_processed ?? 0) <= 0) {
            throw ValidationException::withMessages(['birds_processed' => 'Birds Processed must be greater than zero.']);
        }

        $currentBirds = (int) (PoultryBatch::whereKey($this->batch_id)->value('current_bird_count') ?? 0);
        $processedElsewhere = (int) self::query()
            ->where('batch_id', $this->batch_id)
            ->where('docstatus', 1)
            ->when($this->exists, fn ($q) => $q->where('id', '!=', $this->id))
            ->sum('birds_processed');

        $available = $currentBirds - $processedElsewhere;
        if ($this->birds_processed > $available) {
            throw ValidationException::withMessages([
                'birds_processed' => "Cannot process {$this->birds_processed} birds: only {$available} live un-processed birds available.",
            ]);
        }
    }

    public function computeOutputTotals(): self
    {
        $totalOutputKg = (float) $this->outputs()->sum('weight_kg');
        $dressingYieldPct = ((float) $this->live_weight_kg) > 0
            ? ($totalOutputKg / (float) $this->live_weight_kg) * 100.0
            : 0.0;

        $this->total_output_kg = $totalOutputKg;
        $this->dressing_yield_pct = $dressingYieldPct;
        $this->saveQuietly();

        return $this->fresh('outputs');
    }

    public function submit(): self
    {
        return DB::transaction(function (): self {
            $this->validateBirdsAvailable();
            $this->computeOutputTotals();

            $warehouseRows = $this->outputs()
                ->whereNotNull('target_warehouse_id')
                ->where('weight_kg', '>', 0)
                ->get();

            if ($warehouseRows->isNotEmpty()) {
                $companyId = Warehouse::whereKey($warehouseRows->first()->target_warehouse_id)->value('company_id');
                $se = StockEntry::create([
                    'stock_entry_type' => 'Material Receipt',
                    'company_id' => $companyId,
                    'posting_date' => Carbon::parse($this->processing_date)->toDateString(),
                    'remarks' => "Processed meat receipt for {$this->name}",
                ]);
                foreach ($warehouseRows as $row) {
                    $se->items()->create([
                        'item_id' => $row->item_id,
                        't_warehouse_id' => $row->target_warehouse_id,
                        'qty' => (float) $row->weight_kg,
                        'conversion_factor' => 1,
                        'allow_zero_valuation_rate' => true,
                    ]);
                }
                StockService::submit($se);
                $this->stock_entry_id = $se->id;
            }

            $this->docstatus = 1;
            $this->saveQuietly();

            NotificationService::notifyRoles(
                ['System Manager', 'Poultry Manager'],
                "Processing Batch {$this->name} Submitted",
                "{$this->birds_processed} birds processed ({$this->total_output_kg} Kg dressed, {$this->dressing_yield_pct}% yield).",
                'success'
            );

            return $this->fresh('outputs');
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

            return $this->fresh('outputs');
        });
    }
}
