<?php

namespace App\Filament\Resources\PoultryFeedProductions\Pages;

use App\Filament\Resources\PoultryFeedProductions\PoultryFeedProductionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryFeedProduction extends EditRecord
{
    protected static string $resource = PoultryFeedProductionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
