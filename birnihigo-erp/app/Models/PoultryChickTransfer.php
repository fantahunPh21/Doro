<?php

namespace App\Models;

use App\Domains\ContractHatchery\Services\ContractHatcheryService;
use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryChickTransfer extends Model
{
    protected $guarded = [];

    protected $casts = [
        'transfer_date' => 'date',
        'quantity' => 'integer',
        'docstatus' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (PoultryChickTransfer $transfer): void {
            if (! $transfer->name) {
                $transfer->name = NamingSeries::next('poultry_chick_transfers', 'CT');
            }
        });

        static::saving(function (PoultryChickTransfer $transfer): void {
            $transfer->validateAvailableChicks();
        });
    }

    public function hatch(): BelongsTo
    {
        return $this->belongsTo(PoultryHatch::class, 'hatch_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(PoultryBatch::class, 'batch_id');
    }

    public function validateAvailableChicks(): void
    {
        ContractHatcheryService::validateChickTransfer($this);
    }

    public function submit(): self
    {
        $this->validateAvailableChicks();
        $this->docstatus = 1;
        $this->save();

        return $this->fresh();
    }

    public function cancel(): self
    {
        $this->docstatus = 2;
        $this->save();

        return $this->fresh();
    }
}
