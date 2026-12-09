<?php

namespace App\Filament\Resources\UomConversionFactors\Pages;

use App\Filament\Resources\UomConversionFactors\UomConversionFactorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUomConversionFactors extends ListRecords
{
    protected static string $resource = UomConversionFactorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
