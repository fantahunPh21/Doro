<?php

namespace App\Filament\Resources\PoultrySheds\Pages;

use App\Filament\Resources\PoultrySheds\PoultryShedResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryShed extends EditRecord
{
    protected static string $resource = PoultryShedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
