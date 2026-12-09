<?php

namespace App\Filament\Resources\PoultryFeedFormulas\Pages;

use App\Filament\Resources\PoultryFeedFormulas\PoultryFeedFormulaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryFeedFormula extends EditRecord
{
    protected static string $resource = PoultryFeedFormulaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
