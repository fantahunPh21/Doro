<?php

namespace App\Filament\Resources\PoultryHatches;

use App\Filament\Resources\PoultryHatches\Pages\CreatePoultryHatch;
use App\Filament\Resources\PoultryHatches\Pages\EditPoultryHatch;
use App\Filament\Resources\PoultryHatches\Pages\ListPoultryHatches;
use App\Filament\Resources\PoultryHatches\Schemas\PoultryHatchForm;
use App\Filament\Resources\PoultryHatches\Tables\PoultryHatchesTable;
use App\Models\PoultryHatch;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryHatchResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Hatchery';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = PoultryHatch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryHatchForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryHatchesTable::configure($table);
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
            'index' => ListPoultryHatches::route('/'),
            'create' => CreatePoultryHatch::route('/create'),
            'edit' => EditPoultryHatch::route('/{record}/edit'),
        ];
    }
}
