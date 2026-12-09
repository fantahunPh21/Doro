<?php

namespace App\Filament\Resources\PoultryVaccinationRecords\Pages;

use App\Filament\Resources\PoultryVaccinationRecords\PoultryVaccinationRecordResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryVaccinationRecords extends ListRecords
{
    protected static string $resource = PoultryVaccinationRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
