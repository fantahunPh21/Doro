<?php

namespace App\Filament\Resources\PoultryColdChainCheckpoints\Pages;

use App\Filament\Resources\PoultryColdChainCheckpoints\PoultryColdChainCheckpointResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryColdChainCheckpoint extends EditRecord
{
    protected static string $resource = PoultryColdChainCheckpointResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
