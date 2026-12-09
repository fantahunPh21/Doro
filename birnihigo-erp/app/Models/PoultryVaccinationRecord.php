<?php

namespace App\Models;

use App\Domains\Vaccination\Services\VaccinationScheduleService;
use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryVaccinationRecord extends Model
{
    protected $guarded = [];

    protected $casts = [
        'vaccination_date' => 'date',
        'docstatus' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (PoultryVaccinationRecord $record): void {
            if (! $record->name) {
                $record->name = NamingSeries::next('poultry_vaccination_records', 'VAC');
            }
        });
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(PoultryBatch::class, 'batch_id');
    }

    public function vaccinationDue(): BelongsTo
    {
        return $this->belongsTo(PoultryVaccinationDue::class, 'vaccination_due_id');
    }

    public function submit(): self
    {
        return VaccinationScheduleService::submitRecord($this);
    }

    public function cancel(): self
    {
        return VaccinationScheduleService::cancelRecord($this);
    }
}
