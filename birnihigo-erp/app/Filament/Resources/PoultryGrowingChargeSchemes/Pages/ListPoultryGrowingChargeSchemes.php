<?php

namespace App\Filament\Resources\PoultryGrowingChargeSchemes\Pages;

use App\Filament\Resources\PoultryGrowingChargeSchemes\PoultryGrowingChargeSchemeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryGrowingChargeSchemes extends ListRecords
{
    protected static string $resource = PoultryGrowingChargeSchemeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
