<?php

namespace App\Filament\Resources\PoultryFeedFormulas\Pages;

use App\Filament\Resources\PoultryFeedFormulas\PoultryFeedFormulaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryFeedFormulas extends ListRecords
{
    protected static string $resource = PoultryFeedFormulaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
