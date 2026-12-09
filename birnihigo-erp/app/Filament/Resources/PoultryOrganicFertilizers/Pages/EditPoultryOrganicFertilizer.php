<?php

namespace App\Filament\Resources\PoultryOrganicFertilizers\Pages;

use App\Filament\Resources\PoultryOrganicFertilizers\PoultryOrganicFertilizerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryOrganicFertilizer extends EditRecord
{
    protected static string $resource = PoultryOrganicFertilizerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
