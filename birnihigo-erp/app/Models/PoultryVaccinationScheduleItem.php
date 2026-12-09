<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryVaccinationScheduleItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'age_in_days' => 'integer',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(PoultryVaccinationScheduleTemplate::class, 'template_id');
    }
}
