<?php

namespace App\Domains\ContractHatchery\Services;

use App\Models\PoultryBatch;
use App\Models\PoultryChickTransfer;
use App\Models\PoultryHatch;
use Illuminate\Validation\ValidationException;

class ContractHatcheryService
{
    public static function calculateGrowingCharge(PoultryBatch $batch): float
    {
        if ($batch->flock_source !== 'Contract' || ! $batch->growing_charge_scheme_id) {
            throw ValidationException::withMessages([
                'flock_source' => 'Set Flock Source to Contract and choose a Growing Charge Scheme first.',
            ]);
        }

        $latestWeightG = $batch->dailyLogs()
            ->where('docstatus', 1)
            ->where('average_body_weight_g', '>', 0)
            ->orderByDesc('log_date')
            ->value('average_body_weight_g');

        if (! $latestWeightG) {
            throw ValidationException::withMessages([
                'batch' => "No body weight has been recorded for batch {$batch->name} yet.",
            ]);
        }

        $scheme = $batch->growingChargeScheme()->firstOrFail();
        $ratePerKg = $scheme->getRateForWeight((float) $latestWeightG);
        $totalWeightKg = ((float) $batch->current_bird_count) * ((float) $latestWeightG) / 1000.0;
        $amount = $totalWeightKg * $ratePerKg;

        $batch->update(['growing_charge_amount' => $amount]);

        return $amount;
    }

    public static function validateChickTransfer(PoultryChickTransfer $transfer): void
    {
        $actualChicks = (int) (PoultryHatch::whereKey($transfer->hatch_id)->value('actual_chicks') ?? 0);
        $transferredElsewhere = (int) PoultryChickTransfer::query()
            ->where('hatch_id', $transfer->hatch_id)
            ->where('docstatus', 1)
            ->when($transfer->exists, fn ($q) => $q->where('id', '!=', $transfer->id))
            ->sum('quantity');

        $available = $actualChicks - $transferredElsewhere;
        if ($transfer->quantity > $available) {
            throw ValidationException::withMessages([
                'quantity' => "Cannot transfer {$transfer->quantity} chicks: only {$available} available from Hatch.",
            ]);
        }
    }
}
