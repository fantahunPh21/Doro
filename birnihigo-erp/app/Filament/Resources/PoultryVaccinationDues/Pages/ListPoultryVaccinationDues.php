<?php

namespace App\Filament\Resources\PoultryVaccinationDues\Pages;

use App\Filament\Resources\PoultryVaccinationDues\PoultryVaccinationDueResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryVaccinationDues extends ListRecords
{
    protected static string $resource = PoultryVaccinationDueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
