<?php

namespace App\Models;

use App\Domains\ErpCore\Services\NotificationService;
use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoultryColdChainCheckpoint extends Model
{
    protected $guarded = [];

    protected $casts = [
        'checkpoint_time' => 'datetime',
        'temperature_c' => 'float',
        'target_max_temp_c' => 'float',
    ];

    protected static function booted(): void
    {
        static::creating(function (PoultryColdChainCheckpoint $cp): void {
            if (! $cp->name) {
                $cp->name = NamingSeries::next('poultry_cold_chain_checkpoints', 'COLD');
            }
            if (! $cp->checkpoint_time) {
                $cp->checkpoint_time = now();
            }
            if (! $cp->flock_batch_id && $cp->processing_batch_id) {
                $cp->flock_batch_id = PoultryProcessingBatch::whereKey($cp->processing_batch_id)->value('batch_id');
            }
        });

        static::saving(function (PoultryColdChainCheckpoint $cp): void {
            if ($cp->haccp_status !== 'Rejected' && $cp->target_max_temp_c !== null) {
                $cp->haccp_status = ((float) $cp->temperature_c) <= ((float) $cp->target_max_temp_c)
                    ? 'Compliant'
                    : 'Alert';
            }
        });

        static::saved(function (PoultryColdChainCheckpoint $cp): void {
            NotificationService::notifyColdChainAlert($cp);
        });
    }

    public function processingBatch(): BelongsTo
    {
        return $this->belongsTo(PoultryProcessingBatch::class, 'processing_batch_id');
    }

    public function flockBatch(): BelongsTo
    {
        return $this->belongsTo(PoultryBatch::class, 'flock_batch_id');
    }

    public function inspectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspected_by_id');
    }
}
