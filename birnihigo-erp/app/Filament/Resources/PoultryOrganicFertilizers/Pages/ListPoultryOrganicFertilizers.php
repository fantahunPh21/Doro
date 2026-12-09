<?php

namespace App\Filament\Resources\PoultryOrganicFertilizers\Pages;

use App\Filament\Resources\PoultryOrganicFertilizers\PoultryOrganicFertilizerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryOrganicFertilizers extends ListRecords
{
    protected static string $resource = PoultryOrganicFertilizerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
