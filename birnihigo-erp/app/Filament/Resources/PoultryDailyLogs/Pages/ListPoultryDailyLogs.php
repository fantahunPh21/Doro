<?php

namespace App\Filament\Resources\PoultryDailyLogs\Pages;

use App\Filament\Resources\PoultryDailyLogs\PoultryDailyLogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryDailyLogs extends ListRecords
{
    protected static string $resource = PoultryDailyLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
