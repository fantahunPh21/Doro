<?php

namespace App\Filament\Resources\PoultryVaccinationDues\Pages;

use App\Filament\Resources\PoultryVaccinationDues\PoultryVaccinationDueResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryVaccinationDue extends EditRecord
{
    protected static string $resource = PoultryVaccinationDueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
