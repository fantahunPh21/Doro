<?php

namespace App\Filament\Resources\PoultryHatcheries\Pages;

use App\Filament\Resources\PoultryHatcheries\PoultryHatcheryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryHatcheries extends ListRecords
{
    protected static string $resource = PoultryHatcheryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
