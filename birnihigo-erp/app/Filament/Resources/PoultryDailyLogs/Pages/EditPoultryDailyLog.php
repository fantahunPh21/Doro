<?php

namespace App\Filament\Resources\PoultryDailyLogs\Pages;

use App\Filament\Resources\PoultryDailyLogs\PoultryDailyLogResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryDailyLog extends EditRecord
{
    protected static string $resource = PoultryDailyLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
