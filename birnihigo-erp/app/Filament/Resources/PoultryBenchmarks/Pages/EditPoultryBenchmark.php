<?php

namespace App\Filament\Resources\PoultryBenchmarks\Pages;

use App\Filament\Resources\PoultryBenchmarks\PoultryBenchmarkResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoultryBenchmark extends EditRecord
{
    protected static string $resource = PoultryBenchmarkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
