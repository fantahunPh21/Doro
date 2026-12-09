<?php

namespace App\Models;

use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryVaccinationDue extends Model
{
    protected $guarded = [];

    protected $casts = [
        'due_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (PoultryVaccinationDue $due): void {
            if (! $due->name) {
                $due->name = NamingSeries::next('poultry_vaccination_dues', 'PVD');
            }
        });
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(PoultryBatch::class, 'batch_id');
    }
}
