<?php

namespace App\Models;

use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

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
        return DB::transaction(function (): self {
            $this->docstatus = 1;
            $this->save();

            if ($this->vaccination_due_id) {
                PoultryVaccinationDue::whereKey($this->vaccination_due_id)->update(['status' => 'Completed']);
            }

            return $this->fresh();
        });
    }

    public function cancel(): self
    {
        return DB::transaction(function (): self {
            $this->docstatus = 2;
            $this->save();

            if ($this->vaccination_due_id) {
                PoultryVaccinationDue::whereKey($this->vaccination_due_id)->update(['status' => 'Pending']);
            }

            return $this->fresh();
        });
    }
}
