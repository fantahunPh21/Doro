<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryDailyLogMortalityEntry extends Model
{
    protected $guarded = [];

    protected $casts = [
        'count' => 'integer',
    ];

    public function dailyLog(): BelongsTo
    {
        return $this->belongsTo(PoultryDailyLog::class, 'daily_log_id');
    }
}
