<?php

namespace App\Filament\Resources\UomConversionFactors\Pages;

use App\Filament\Resources\UomConversionFactors\UomConversionFactorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUomConversionFactor extends EditRecord
{
    protected static string $resource = UomConversionFactorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
