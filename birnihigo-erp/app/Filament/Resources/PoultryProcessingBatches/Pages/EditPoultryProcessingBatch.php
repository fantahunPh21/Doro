<?php

namespace App\Filament\Resources\PoultryProcessingBatches\Pages;

use App\Filament\Resources\PoultryProcessingBatches\PoultryProcessingBatchResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryProcessingBatch extends EditRecord
{
    protected static string $resource = PoultryProcessingBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
