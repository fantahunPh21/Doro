<?php

namespace App\Filament\Resources\PoultrySettings\Pages;

use App\Filament\Resources\PoultrySettings\PoultrySettingsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultrySettings extends ListRecords
{
    protected static string $resource = PoultrySettingsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
