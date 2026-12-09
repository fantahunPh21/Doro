<?php

namespace App\Filament\Resources\PoultryHatcheries;

use App\Filament\Resources\PoultryHatcheries\Pages\CreatePoultryHatchery;
use App\Filament\Resources\PoultryHatcheries\Pages\EditPoultryHatchery;
use App\Filament\Resources\PoultryHatcheries\Pages\ListPoultryHatcheries;
use App\Filament\Resources\PoultryHatcheries\Schemas\PoultryHatcheryForm;
use App\Filament\Resources\PoultryHatcheries\Tables\PoultryHatcheriesTable;
use App\Models\PoultryHatchery;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryHatcheryResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Hatchery';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = PoultryHatchery::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryHatcheryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryHatcheriesTable::configure($table);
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
            'index' => ListPoultryHatcheries::route('/'),
            'create' => CreatePoultryHatchery::route('/create'),
            'edit' => EditPoultryHatchery::route('/{record}/edit'),
        ];
    }
}
