<?php

namespace App\Filament\Resources\PoultryGrowingChargeSchemes\Pages;

use App\Filament\Resources\PoultryGrowingChargeSchemes\PoultryGrowingChargeSchemeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryGrowingChargeScheme extends EditRecord
{
    protected static string $resource = PoultryGrowingChargeSchemeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
