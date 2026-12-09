<?php

namespace App\Models;

use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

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
        $actualChicks = (int) (PoultryHatch::whereKey($this->hatch_id)->value('actual_chicks') ?? 0);
        $transferredElsewhere = (int) self::query()
            ->where('hatch_id', $this->hatch_id)
            ->where('docstatus', 1)
            ->when($this->exists, fn ($q) => $q->where('id', '!=', $this->id))
            ->sum('quantity');

        $available = $actualChicks - $transferredElsewhere;
        if ($this->quantity > $available) {
            throw ValidationException::withMessages([
                'quantity' => "Cannot transfer {$this->quantity} chicks: only {$available} available from Hatch.",
            ]);
        }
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
