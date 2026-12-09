<?php

namespace App\Filament\Resources\PoultryBreeds\Pages;

use App\Filament\Resources\PoultryBreeds\PoultryBreedResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryBreed extends EditRecord
{
    protected static string $resource = PoultryBreedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
