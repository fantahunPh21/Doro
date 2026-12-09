<?php

namespace App\Filament\Resources\PoultryColdChainCheckpoints\Pages;

use App\Filament\Resources\PoultryColdChainCheckpoints\PoultryColdChainCheckpointResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryColdChainCheckpoints extends ListRecords
{
    protected static string $resource = PoultryColdChainCheckpointResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
