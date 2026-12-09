<?php

namespace App\Filament\Resources\PoultryVaccinationRecords\Pages;

use App\Filament\Resources\PoultryVaccinationRecords\PoultryVaccinationRecordResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryVaccinationRecord extends EditRecord
{
    protected static string $resource = PoultryVaccinationRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
