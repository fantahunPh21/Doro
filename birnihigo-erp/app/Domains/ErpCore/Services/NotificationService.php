<?php

namespace App\Domains\ErpCore\Services;

use App\Models\Item;
use App\Models\PoultryColdChainCheckpoint;
use App\Models\PoultryVaccinationDue;
use App\Models\User;
use App\Models\Warehouse;
use Filament\Notifications\Notification;

class NotificationService
{
    public static function notifyRoles(array $roles, string $title, string $body, string $level = 'info'): void
    {
        $recipients = User::whereHas('roles', fn ($q) => $q->whereIn('name', $roles))->get();
        if ($recipients->isEmpty()) {
            return;
        }

        $notification = Notification::make()
            ->title($title)
            ->body($body);

        $notification = match ($level) {
            'danger' => $notification->danger(),
            'warning' => $notification->warning(),
            'success' => $notification->success(),
            default => $notification->info(),
        };

        $notification->sendToDatabase($recipients);
    }

    public static function notifyColdChainAlert(PoultryColdChainCheckpoint $cp): void
    {
        if (! in_array($cp->haccp_status, ['Alert', 'Rejected'], true)) {
            return;
        }

        self::notifyRoles(
            ['System Manager', 'Poultry Manager'],
            "HACCP Cold-Chain {$cp->haccp_status}: {$cp->stage}",
            "{$cp->location} recorded {$cp->temperature_c} °C (max {$cp->target_max_temp_c} °C) for {$cp->name}.",
            'danger'
        );
    }

    public static function notifyLowStock(Item $item, Warehouse $warehouse, float $qty): void
    {
        if ($qty > 100) {
            return;
        }

        self::notifyRoles(
            ['System Manager', 'Poultry Manager', 'Feed Mill Operator'],
            "Low Stock Alert: {$item->item_code}",
            "{$item->item_name} in {$warehouse->full_name} is down to {$qty}.",
            'warning'
        );
    }

    public static function sendDueVaccinationAlerts(): int
    {
        $dues = PoultryVaccinationDue::with('batch')
            ->where('status', 'Pending')
            ->whereDate('due_date', '<=', now()->toDateString())
            ->get();

        foreach ($dues as $due) {
            $batchName = $due->batch?->name ?? "Batch #{$due->batch_id}";
            self::notifyRoles(
                ['System Manager', 'Poultry Manager', 'Vaccination In-charge'],
                "Vaccination Due: {$due->vaccine_name}",
                "{$batchName} due on {$due->due_date?->toDateString()} ({$due->route}).",
                'warning'
            );
        }

        return $dues->count();
    }
}
