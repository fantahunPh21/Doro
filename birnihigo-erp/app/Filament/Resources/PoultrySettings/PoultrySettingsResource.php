<?php

namespace App\Filament\Resources\PoultrySettings;

use App\Filament\Resources\PoultrySettings\Pages\CreatePoultrySettings;
use App\Filament\Resources\PoultrySettings\Pages\EditPoultrySettings;
use App\Filament\Resources\PoultrySettings\Pages\ListPoultrySettings;
use App\Filament\Resources\PoultrySettings\Schemas\PoultrySettingsForm;
use App\Filament\Resources\PoultrySettings\Tables\PoultrySettingsTable;
use App\Models\PoultrySettings;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultrySettingsResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Setup & Settings';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = PoultrySettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultrySettingsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultrySettingsTable::configure($table);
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
            'index' => ListPoultrySettings::route('/'),
            'create' => CreatePoultrySettings::route('/create'),
            'edit' => EditPoultrySettings::route('/{record}/edit'),
        ];
    }
}
