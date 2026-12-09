<?php

namespace App\Filament\Resources\PoultryBenchmarks\Pages;

use App\Filament\Resources\PoultryBenchmarks\PoultryBenchmarkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoultryBenchmarks extends ListRecords
{
    protected static string $resource = PoultryBenchmarkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
