<?php

namespace App\Filament\Resources\PoultrySheds\Pages;

use App\Filament\Resources\PoultrySheds\PoultryShedResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultrySheds extends ListRecords
{
    protected static string $resource = PoultryShedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
