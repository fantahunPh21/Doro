<?php

namespace App\Filament\Resources\PoultryBenchmarks;

use App\Filament\Resources\PoultryBenchmarks\Pages\CreatePoultryBenchmark;
use App\Filament\Resources\PoultryBenchmarks\Pages\EditPoultryBenchmark;
use App\Filament\Resources\PoultryBenchmarks\Pages\ListPoultryBenchmarks;
use App\Filament\Resources\PoultryBenchmarks\Schemas\PoultryBenchmarkForm;
use App\Filament\Resources\PoultryBenchmarks\Tables\PoultryBenchmarksTable;
use App\Models\PoultryBenchmark;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryBenchmarkResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Flock Management';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = PoultryBenchmark::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryBenchmarkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryBenchmarksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPoultryBenchmarks::route('/'),
            'create' => CreatePoultryBenchmark::route('/create'),
            'edit' => EditPoultryBenchmark::route('/{record}/edit'),
        ];
    }
}
