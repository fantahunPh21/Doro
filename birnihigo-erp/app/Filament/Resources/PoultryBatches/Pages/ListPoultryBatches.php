<?php

namespace App\Filament\Resources\PoultryBatches\Pages;

use App\Filament\Resources\PoultryBatches\PoultryBatchResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryBatches extends ListRecords
{
    protected static string $resource = PoultryBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
