<?php

namespace App\Domains\Vaccination\Services;

use App\Models\PoultryBatch;
use App\Models\PoultryVaccinationDue;
use App\Models\PoultryVaccinationRecord;
use App\Models\PoultryVaccinationScheduleTemplate;
use App\Services\NamingSeries;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class VaccinationScheduleService
{
    public static function generateDuesForBatch(PoultryBatch $batch): void
    {
        $template = PoultryVaccinationScheduleTemplate::with('items')
            ->where('breed_id', $batch->breed_id)
            ->where('is_active', true)
            ->first();

        if (! $template) {
            return;
        }

        foreach ($template->items as $item) {
            PoultryVaccinationDue::create([
                'name' => NamingSeries::next('poultry_vaccination_dues', 'PVD'),
                'batch_id' => $batch->id,
                'due_date' => Carbon::parse($batch->start_date)->addDays($item->age_in_days)->toDateString(),
                'vaccine_name' => $item->vaccine_name,
                'route' => $item->route,
                'dosage' => $item->dosage,
                'status' => 'Pending',
            ]);
        }
    }

    public static function submitRecord(PoultryVaccinationRecord $record): PoultryVaccinationRecord
    {
        return DB::transaction(function () use ($record): PoultryVaccinationRecord {
            $record->docstatus = 1;
            $record->save();

            if ($record->vaccination_due_id) {
                PoultryVaccinationDue::whereKey($record->vaccination_due_id)->update(['status' => 'Completed']);
            }

            return $record->fresh();
        });
    }

    public static function cancelRecord(PoultryVaccinationRecord $record): PoultryVaccinationRecord
    {
        return DB::transaction(function () use ($record): PoultryVaccinationRecord {
            $record->docstatus = 2;
            $record->save();

            if ($record->vaccination_due_id) {
                PoultryVaccinationDue::whereKey($record->vaccination_due_id)->update(['status' => 'Pending']);
            }

            return $record->fresh();
        });
    }
}
