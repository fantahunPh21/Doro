<?php

namespace App\Filament\Resources\PoultryBatches\Pages;

use App\Filament\Resources\PoultryBatches\PoultryBatchResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryBatch extends EditRecord
{
    protected static string $resource = PoultryBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
