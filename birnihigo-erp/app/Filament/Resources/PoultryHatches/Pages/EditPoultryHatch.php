<?php

namespace App\Filament\Resources\PoultryHatches\Pages;

use App\Filament\Resources\PoultryHatches\PoultryHatchResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryHatch extends EditRecord
{
    protected static string $resource = PoultryHatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
