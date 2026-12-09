<?php

namespace App\Filament\Resources\PoultryFarmers\Pages;

use App\Filament\Resources\PoultryFarmers\PoultryFarmerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryFarmers extends ListRecords
{
    protected static string $resource = PoultryFarmerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
