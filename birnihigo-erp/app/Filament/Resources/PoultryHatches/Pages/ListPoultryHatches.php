<?php

namespace App\Filament\Resources\PoultryHatches\Pages;

use App\Filament\Resources\PoultryHatches\PoultryHatchResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryHatches extends ListRecords
{
    protected static string $resource = PoultryHatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
