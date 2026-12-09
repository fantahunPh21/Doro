<?php

namespace App\Models;

use App\Domains\ContractHatchery\Services\ContractHatcheryService;
use App\Domains\Flock\Services\FlockPerformanceService;
use App\Domains\Vaccination\Services\VaccinationScheduleService;
use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
        VaccinationScheduleService::generateDuesForBatch($this);
    }

    public function closeBatch(): self
    {
        return FlockPerformanceService::close($this);
    }

    public function calculateGrowingCharge(): float
    {
        return ContractHatcheryService::calculateGrowingCharge($this);
    }

    public function recalculatePerformance(): self
    {
        return FlockPerformanceService::recalculate($this);
    }
}
