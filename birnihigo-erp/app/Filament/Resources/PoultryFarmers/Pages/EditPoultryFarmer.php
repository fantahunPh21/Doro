<?php

namespace App\Filament\Resources\PoultryFarmers\Pages;

use App\Filament\Resources\PoultryFarmers\PoultryFarmerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryFarmer extends EditRecord
{
    protected static string $resource = PoultryFarmerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
