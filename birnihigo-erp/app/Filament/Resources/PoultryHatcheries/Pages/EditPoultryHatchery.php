<?php

namespace App\Filament\Resources\PoultryHatcheries\Pages;

use App\Filament\Resources\PoultryHatcheries\PoultryHatcheryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryHatchery extends EditRecord
{
    protected static string $resource = PoultryHatcheryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
