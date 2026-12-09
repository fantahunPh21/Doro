<?php

namespace App\Filament\Resources\PoultryVaccinationScheduleTemplates\Pages;

use App\Filament\Resources\PoultryVaccinationScheduleTemplates\PoultryVaccinationScheduleTemplateResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryVaccinationScheduleTemplate extends EditRecord
{
    protected static string $resource = PoultryVaccinationScheduleTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
