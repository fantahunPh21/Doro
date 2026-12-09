<?php

namespace App\Models;

use App\Services\NamingSeries;
use App\Services\StockService;
use App\Services\UomConversionService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PoultryDailyLog extends Model
{
    public const DAMAGED_EGG_GRADES = ['Cracked Egg', 'Waste Egg', 'Dirty Egg'];

    protected $guarded = [];

    protected $casts = [
        'log_date' => 'date',
        'mortality_count' => 'integer',
        'cull_count' => 'integer',
        'daily_mortality_pct' => 'float',
        'feed_qty' => 'float',
        'feed_consumed_kg' => 'float',
        'feed_per_bird_g' => 'float',
        'average_body_weight_g' => 'float',
        'total_eggs_produced' => 'integer',
        'hdep_percent' => 'float',
        'damage_pct' => 'float',
        'total_expenses' => 'float',
        'std_mortality_pct' => 'float',
        'std_feed_per_bird_g' => 'float',
        'std_body_weight_g' => 'float',
        'docstatus' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (PoultryDailyLog $log): void {
            if (! $log->name) {
                $log->name = NamingSeries::next('poultry_daily_logs', 'DL');
            }
        });

        static::saving(function (PoultryDailyLog $log): void {
            $log->validateRules();
        });
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(PoultryBatch::class, 'batch_id');
    }

    public function feedItem(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'feed_item_id');
    }

    public function feedUom(): BelongsTo
    {
        return $this->belongsTo(Uom::class, 'feed_uom_id');
    }

    public function stockEntry(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class, 'stock_entry_id');
    }

    public function mortalityEntries(): HasMany
    {
        return $this->hasMany(PoultryDailyLogMortalityEntry::class, 'daily_log_id');
    }

    public function eggEntries(): HasMany
    {
        return $this->hasMany(PoultryDailyLogEggEntry::class, 'daily_log_id');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(PoultryDailyLogExpense::class, 'daily_log_id');
    }

    public function validateRules(): void
    {
        $batch = PoultryBatch::findOrFail($this->batch_id);

        if ($batch->status === 'Closed') {
            throw ValidationException::withMessages([
                'batch_id' => "Batch {$batch->name} is closed and cannot receive new daily logs.",
            ]);
        }

        $duplicate = self::query()
            ->where('batch_id', $this->batch_id)
            ->whereDate('log_date', Carbon::parse($this->log_date)->toDateString())
            ->when($this->exists, fn ($q) => $q->where('id', '!=', $this->id))
            ->value('name');

        if ($duplicate) {
            throw ValidationException::withMessages([
                'log_date' => "A log for batch {$batch->name} on {$this->log_date} already exists: {$duplicate}.",
            ]);
        }

        if ($this->exists) {
            $mortalitySum = (int) $this->mortalityEntries()->sum('count');
            if ($mortalitySum > 0) {
                $this->mortality_count = $mortalitySum;
            }
            $this->total_expenses = (float) $this->expenses()->sum('amount');
        }

        $removedElsewhere = (int) self::query()
            ->where('batch_id', $this->batch_id)
            ->where('docstatus', 1)
            ->when($this->exists, fn ($q) => $q->where('id', '!=', $this->id))
            ->selectRaw('COALESCE(SUM(mortality_count) + SUM(cull_count), 0) as removed')
            ->value('removed');

        $totalRemoved = $removedElsewhere + (int) ($this->mortality_count ?? 0) + (int) ($this->cull_count ?? 0);
        if ($totalRemoved > $batch->initial_bird_count) {
            throw ValidationException::withMessages([
                'mortality_count' => "Total removed birds ({$totalRemoved}) would exceed initial bird count ({$batch->initial_bird_count}) for batch {$batch->name}.",
            ]);
        }

        $currentBirdCount = (int) $batch->current_bird_count;
        $this->daily_mortality_pct = $currentBirdCount > 0
            ? (((float) ($this->mortality_count ?? 0)) / $currentBirdCount * 100.0)
            : 0.0;

        if ($this->feed_uom_id && $this->feed_qty) {
            if (! $this->feed_item_id) {
                throw ValidationException::withMessages([
                    'feed_item_id' => 'Set a Feed Item before entering Feed Qty in an alternate unit.',
                ]);
            }
            $factor = UomConversionService::getConversionFactor($this->feed_item_id, $this->feed_uom_id);
            $this->feed_consumed_kg = (float) $this->feed_qty * $factor;
        }

        $this->feed_per_bird_g = $currentBirdCount > 0
            ? (((float) ($this->feed_consumed_kg ?? 0)) * 1000.0 / $currentBirdCount)
            : 0.0;

        if ($this->exists) {
            $this->computeEggRollup($currentBirdCount);
        }

        $this->applyBenchmarks($batch);
    }

    public function computeEggRollup(int $currentBirdCount): void
    {
        $eggsPerTray = max(1, (int) PoultrySettings::current()->eggs_per_tray);
        $total = 0;
        $damaged = 0;

        foreach ($this->eggEntries()->get() as $row) {
            $prevClosing = (int) (DB::table('poultry_daily_log_egg_entries as e')
                ->join('poultry_daily_logs as d', 'd.id', '=', 'e.daily_log_id')
                ->where('d.batch_id', $this->batch_id)
                ->where('d.docstatus', 1)
                ->whereDate('d.log_date', '<', Carbon::parse($this->log_date)->toDateString())
                ->where('e.grade', $row->grade)
                ->orderByDesc('d.log_date')
                ->value('e.closing_count') ?? 0);

            $row->update([
                'opening_count' => $prevClosing,
                'closing_count' => $prevClosing + (int) $row->production_count,
                'trays' => ((float) $row->production_count) / $eggsPerTray,
            ]);

            $total += (int) $row->production_count;
            if (in_array($row->grade, self::DAMAGED_EGG_GRADES, true)) {
                $damaged += (int) $row->production_count;
            }
        }

        $this->total_eggs_produced = $total;
        $this->hdep_percent = $currentBirdCount > 0 ? ($total / $currentBirdCount * 100.0) : 0.0;
        $this->damage_pct = $total > 0 ? ($damaged / $total * 100.0) : 0.0;
    }

    protected function applyBenchmarks(PoultryBatch $batch): void
    {
        $ageInDays = Carbon::parse($batch->start_date)->diffInDays(Carbon::parse($this->log_date), false);
        $benchmark = PoultryBenchmark::query()
            ->where('breed_id', $batch->breed_id)
            ->where('age_in_days', '<=', $ageInDays)
            ->orderByDesc('age_in_days')
            ->first();

        if (! $benchmark) {
            $this->std_mortality_pct = null;
            $this->std_feed_per_bird_g = null;
            $this->std_body_weight_g = null;

            return;
        }

        $this->std_mortality_pct = $benchmark->standard_mortality_pct;
        $this->std_feed_per_bird_g = $benchmark->standard_feed_per_bird_g;
        $this->std_body_weight_g = $benchmark->standard_body_weight_g;
    }

    public function submit(): self
    {
        return DB::transaction(function (): self {
            $this->save();

            if ((float) $this->feed_consumed_kg > 0) {
                $batch = $this->batch()->firstOrFail();
                if (! $this->feed_item_id) {
                    throw ValidationException::withMessages(['feed_item_id' => 'Set a Feed Item to log feed consumption.']);
                }
                if (! $batch->feed_warehouse_id) {
                    throw ValidationException::withMessages([
                        'batch_id' => "Set a Feed Warehouse on Poultry Batch {$batch->name} before logging feed consumption.",
                    ]);
                }

                $companyId = Warehouse::whereKey($batch->feed_warehouse_id)->value('company_id');
                $se = StockEntry::create([
                    'stock_entry_type' => 'Material Issue',
                    'company_id' => $companyId,
                    'posting_date' => Carbon::parse($this->log_date)->toDateString(),
                    'remarks' => "Feed issue for {$batch->name} ({$this->name})",
                ]);
                $se->items()->create([
                    'item_id' => $this->feed_item_id,
                    's_warehouse_id' => $batch->feed_warehouse_id,
                    'qty' => (float) $this->feed_consumed_kg,
                    'conversion_factor' => 1,
                ]);
                StockService::submit($se);
                $this->stock_entry_id = $se->id;
            }

            $this->docstatus = 1;
            $this->saveQuietly();
            $this->batch()->firstOrFail()->recalculatePerformance();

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
            $this->batch()->firstOrFail()->recalculatePerformance();

            return $this->fresh();
        });
    }
}
