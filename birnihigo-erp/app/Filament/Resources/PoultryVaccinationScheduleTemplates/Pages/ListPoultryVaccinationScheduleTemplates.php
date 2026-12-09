<?php

namespace App\Filament\Resources\PoultryVaccinationScheduleTemplates\Pages;

use App\Filament\Resources\PoultryVaccinationScheduleTemplates\PoultryVaccinationScheduleTemplateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryVaccinationScheduleTemplates extends ListRecords
{
    protected static string $resource = PoultryVaccinationScheduleTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
