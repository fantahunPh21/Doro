<?php

namespace App\Filament\Resources\PoultryBreeds\Pages;

use App\Filament\Resources\PoultryBreeds\PoultryBreedResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryBreeds extends ListRecords
{
    protected static string $resource = PoultryBreedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
