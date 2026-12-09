<?php

namespace App\Filament\Resources\PoultryFeedProductions\Pages;

use App\Filament\Resources\PoultryFeedProductions\PoultryFeedProductionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryFeedProductions extends ListRecords
{
    protected static string $resource = PoultryFeedProductionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
