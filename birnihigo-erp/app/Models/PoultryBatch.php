<?php

namespace App\Models;

use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class PoultryBatch extends Model
{
    protected $guarded = [];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'initial_bird_count' => 'integer',
        'current_bird_count' => 'integer',
        'total_mortality' => 'integer',
        'cumulative_feed_kg' => 'float',
        'fcr' => 'float',
        'cfcr' => 'float',
        'growing_charge_amount' => 'float',
    ];

    protected static function booted(): void
    {
        static::creating(function (PoultryBatch $batch): void {
            if (! $batch->name) {
                $batch->name = NamingSeries::next('poultry_batches', 'PB');
            }
            $batch->current_bird_count = $batch->initial_bird_count;
            if (! $batch->feed_warehouse_id && $batch->shed_id) {
                $batch->feed_warehouse_id = PoultryShed::whereKey($batch->shed_id)->value('default_feed_warehouse_id');
            }
        });

        static::saving(function (PoultryBatch $batch): void {
            $capacity = PoultryShed::whereKey($batch->shed_id)->value('capacity');
            if ($capacity && $batch->initial_bird_count > $capacity) {
                throw ValidationException::withMessages([
                    'initial_bird_count' => "Initial Bird Count ({$batch->initial_bird_count}) exceeds the capacity ({$capacity}) of Shed.",
                ]);
            }

            if ($batch->flock_source === 'Contract') {
                if (! $batch->farmer_id) {
                    throw ValidationException::withMessages(['farmer_id' => 'Set a Farmer for a Contract flock.']);
                }
                if (! $batch->growing_charge_scheme_id) {
                    throw ValidationException::withMessages(['growing_charge_scheme_id' => 'Set a Growing Charge Scheme for a Contract flock.']);
                }
            }
        });

        static::created(function (PoultryBatch $batch): void {
            $batch->createVaccinationDueRows();
        });
    }

    public function shed(): BelongsTo
    {
        return $this->belongsTo(PoultryShed::class, 'shed_id');
    }

    public function breed(): BelongsTo
    {
        return $this->belongsTo(PoultryBreed::class, 'breed_id');
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(PoultryFarmer::class, 'farmer_id');
    }

    public function growingChargeScheme(): BelongsTo
    {
        return $this->belongsTo(PoultryGrowingChargeScheme::class, 'growing_charge_scheme_id');
    }

    public function feedWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'feed_warehouse_id');
    }

    public function dailyLogs(): HasMany
    {
        return $this->hasMany(PoultryDailyLog::class, 'batch_id');
    }

    public function vaccinationDues(): HasMany
    {
        return $this->hasMany(PoultryVaccinationDue::class, 'batch_id');
    }

    public function processingBatches(): HasMany
    {
        return $this->hasMany(PoultryProcessingBatch::class, 'batch_id');
    }

    public function createVaccinationDueRows(): void
    {
        $template = PoultryVaccinationScheduleTemplate::with('items')
            ->where('breed_id', $this->breed_id)
            ->where('is_active', true)
            ->first();

        if (! $template) {
            return;
        }

        foreach ($template->items as $item) {
            PoultryVaccinationDue::create([
                'name' => NamingSeries::next('poultry_vaccination_dues', 'PVD'),
                'batch_id' => $this->id,
                'due_date' => Carbon::parse($this->start_date)->addDays($item->age_in_days)->toDateString(),
                'vaccine_name' => $item->vaccine_name,
                'route' => $item->route,
                'dosage' => $item->dosage,
                'status' => 'Pending',
            ]);
        }
    }

    public function closeBatch(): self
    {
        if ($this->status === 'Closed') {
            throw ValidationException::withMessages(['status' => "Batch {$this->name} is already closed."]);
        }

        $this->update([
            'status' => 'Closed',
            'end_date' => $this->end_date ?? now()->toDateString(),
        ]);

        return $this->fresh();
    }

    public function calculateGrowingCharge(): float
    {
        if ($this->flock_source !== 'Contract' || ! $this->growing_charge_scheme_id) {
            throw ValidationException::withMessages([
                'flock_source' => 'Set Flock Source to Contract and choose a Growing Charge Scheme first.',
            ]);
        }

        $latestWeightG = $this->dailyLogs()
            ->where('docstatus', 1)
            ->where('average_body_weight_g', '>', 0)
            ->orderByDesc('log_date')
            ->value('average_body_weight_g');

        if (! $latestWeightG) {
            throw ValidationException::withMessages([
                'batch' => "No body weight has been recorded for batch {$this->name} yet.",
            ]);
        }

        $scheme = $this->growingChargeScheme()->firstOrFail();
        $ratePerKg = $scheme->getRateForWeight((float) $latestWeightG);
        $totalWeightKg = ((float) $this->current_bird_count) * ((float) $latestWeightG) / 1000.0;
        $amount = $totalWeightKg * $ratePerKg;

        $this->update(['growing_charge_amount' => $amount]);

        return $amount;
    }

    public function recalculatePerformance(): self
    {
        $totals = $this->dailyLogs()
            ->where('docstatus', 1)
            ->selectRaw('COALESCE(SUM(mortality_count), 0) as mortality, COALESCE(SUM(cull_count), 0) as cull, COALESCE(SUM(feed_consumed_kg), 0) as feed_kg')
            ->first();

        $mortality = (int) ($totals->mortality ?? 0);
        $removed = $mortality + (int) ($totals->cull ?? 0);
        $currentBirdCount = $this->initial_bird_count - $removed;
        $cumulativeFeedKg = (float) ($totals->feed_kg ?? 0);

        $latestWeightG = $this->dailyLogs()
            ->where('docstatus', 1)
            ->where('average_body_weight_g', '>', 0)
            ->orderByDesc('log_date')
            ->value('average_body_weight_g');

        $fcr = 0.0;
        $cfcr = 0.0;
        if ($latestWeightG && $currentBirdCount > 0) {
            $liveWeightKg = $currentBirdCount * ((float) $latestWeightG) / 1000.0;
            $mortalityWeightKg = $mortality * ((float) $latestWeightG) / 1000.0;
            if ($liveWeightKg > 0) {
                $fcr = $cumulativeFeedKg / $liveWeightKg;
            }
            if (($liveWeightKg + $mortalityWeightKg) > 0) {
                $cfcr = $cumulativeFeedKg / ($liveWeightKg + $mortalityWeightKg);
            }
        }

        $this->update([
            'total_mortality' => $mortality,
            'current_bird_count' => $currentBirdCount,
            'cumulative_feed_kg' => $cumulativeFeedKg,
            'fcr' => $fcr,
            'cfcr' => $cfcr,
        ]);

        return $this->fresh();
    }
}
