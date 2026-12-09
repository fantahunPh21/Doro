<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryDailyLogEggEntry extends Model
{
    protected $guarded = [];

    protected $casts = [
        'opening_count' => 'integer',
        'production_count' => 'integer',
        'closing_count' => 'integer',
        'trays' => 'float',
    ];

    public function dailyLog(): BelongsTo
    {
        return $this->belongsTo(PoultryDailyLog::class, 'daily_log_id');
    }
}
