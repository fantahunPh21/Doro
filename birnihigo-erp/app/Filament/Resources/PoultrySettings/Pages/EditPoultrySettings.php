<?php

namespace App\Filament\Resources\PoultrySettings\Pages;

use App\Filament\Resources\PoultrySettings\PoultrySettingsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultrySettings extends EditRecord
{
    protected static string $resource = PoultrySettingsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
