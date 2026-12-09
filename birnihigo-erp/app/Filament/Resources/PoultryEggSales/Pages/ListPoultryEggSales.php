<?php

namespace App\Filament\Resources\PoultryEggSales\Pages;

use App\Filament\Resources\PoultryEggSales\PoultryEggSaleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryEggSales extends ListRecords
{
    protected static string $resource = PoultryEggSaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
