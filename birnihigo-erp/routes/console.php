<?php

use App\Domains\ErpCore\Services\NotificationService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('poultry:send-alerts', function () {
    $count = NotificationService::sendDueVaccinationAlerts();
    $this->info("Dispatched {$count} due vaccination alert(s).");
})->purpose('Send database notifications for due or overdue poultry vaccinations');
