<?php

namespace App\Filament\Resources\PoultryChickTransfers\Pages;

use App\Filament\Resources\PoultryChickTransfers\PoultryChickTransferResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryChickTransfer extends EditRecord
{
    protected static string $resource = PoultryChickTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
