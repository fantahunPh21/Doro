<?php

namespace App\Filament\Resources\PoultryChickTransfers\Pages;

use App\Filament\Resources\PoultryChickTransfers\PoultryChickTransferResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryChickTransfers extends ListRecords
{
    protected static string $resource = PoultryChickTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
