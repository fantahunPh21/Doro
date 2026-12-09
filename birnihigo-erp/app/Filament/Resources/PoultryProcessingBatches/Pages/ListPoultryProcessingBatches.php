<?php

namespace App\Filament\Resources\PoultryProcessingBatches\Pages;

use App\Filament\Resources\PoultryProcessingBatches\PoultryProcessingBatchResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryProcessingBatches extends ListRecords
{
    protected static string $resource = PoultryProcessingBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
