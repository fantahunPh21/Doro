<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryDailyLogExpense extends Model
{
    protected $guarded = [];

    protected $casts = [
        'amount' => 'float',
    ];

    public function dailyLog(): BelongsTo
    {
        return $this->belongsTo(PoultryDailyLog::class, 'daily_log_id');
    }
}
