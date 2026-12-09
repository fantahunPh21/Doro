<?php

namespace App\Filament\Resources\PoultryEggSales\Pages;

use App\Filament\Resources\PoultryEggSales\PoultryEggSaleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryEggSale extends EditRecord
{
    protected static string $resource = PoultryEggSaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
