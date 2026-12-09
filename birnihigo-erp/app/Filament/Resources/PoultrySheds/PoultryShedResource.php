<?php

namespace App\Filament\Resources\PoultrySheds;

use App\Filament\Resources\PoultrySheds\Pages\CreatePoultryShed;
use App\Filament\Resources\PoultrySheds\Pages\EditPoultryShed;
use App\Filament\Resources\PoultrySheds\Pages\ListPoultrySheds;
use App\Filament\Resources\PoultrySheds\Schemas\PoultryShedForm;
use App\Filament\Resources\PoultrySheds\Tables\PoultryShedsTable;
use App\Models\PoultryShed;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryShedResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Flock Management';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager', 'Poultry Attendant'];
    }

    protected static ?string $model = PoultryShed::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryShedForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryShedsTable::configure($table);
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
            'index' => ListPoultrySheds::route('/'),
            'create' => CreatePoultryShed::route('/create'),
            'edit' => EditPoultryShed::route('/{record}/edit'),
        ];
    }
}
