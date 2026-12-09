<?php

namespace App\Domains\Flock\Services;

use App\Models\PoultryBatch;
use Illuminate\Validation\ValidationException;

class FlockPerformanceService
{
    public static function recalculate(PoultryBatch $batch): PoultryBatch
    {
        $totals = $batch->dailyLogs()
            ->where('docstatus', 1)
            ->selectRaw('COALESCE(SUM(mortality_count), 0) as mortality, COALESCE(SUM(cull_count), 0) as cull, COALESCE(SUM(feed_consumed_kg), 0) as feed_kg')
            ->first();

        $mortality = (int) ($totals->mortality ?? 0);
        $removed = $mortality + (int) ($totals->cull ?? 0);
        $currentBirdCount = $batch->initial_bird_count - $removed;
        $cumulativeFeedKg = (float) ($totals->feed_kg ?? 0);

        $latestWeightG = $batch->dailyLogs()
            ->where('docstatus', 1)
            ->where('average_body_weight_g', '>', 0)
            ->orderByDesc('log_date')
            ->value('average_body_weight_g');

        $fcr = 0.0;
        $cfcr = 0.0;
        if ($latestWeightG && $currentBirdCount > 0) {
            $liveWeightKg = $currentBirdCount * ((float) $latestWeightG) / 1000.0;
            $mortalityWeightKg = $mortality * ((float) $latestWeightG) / 1000.0;
            if ($liveWeightKg > 0) {
                $fcr = $cumulativeFeedKg / $liveWeightKg;
            }
            if (($liveWeightKg + $mortalityWeightKg) > 0) {
                $cfcr = $cumulativeFeedKg / ($liveWeightKg + $mortalityWeightKg);
            }
        }

        $batch->update([
            'total_mortality' => $mortality,
            'current_bird_count' => $currentBirdCount,
            'cumulative_feed_kg' => $cumulativeFeedKg,
            'fcr' => $fcr,
            'cfcr' => $cfcr,
        ]);

        return $batch->fresh();
    }

    public static function close(PoultryBatch $batch): PoultryBatch
    {
        if ($batch->status === 'Closed') {
            throw ValidationException::withMessages(['status' => "Batch {$batch->name} is already closed."]);
        }

        $batch->update([
            'status' => 'Closed',
            'end_date' => $batch->end_date ?? now()->toDateString(),
        ]);

        return $batch->fresh();
    }
}
