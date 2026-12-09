<?php

namespace App\Filament\Resources\PoultryBreeds;

use App\Filament\Resources\PoultryBreeds\Pages\CreatePoultryBreed;
use App\Filament\Resources\PoultryBreeds\Pages\EditPoultryBreed;
use App\Filament\Resources\PoultryBreeds\Pages\ListPoultryBreeds;
use App\Filament\Resources\PoultryBreeds\Schemas\PoultryBreedForm;
use App\Filament\Resources\PoultryBreeds\Tables\PoultryBreedsTable;
use App\Models\PoultryBreed;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryBreedResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Flock Management';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager', 'Poultry Attendant'];
    }

    protected static ?string $model = PoultryBreed::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryBreedForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryBreedsTable::configure($table);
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
            'index' => ListPoultryBreeds::route('/'),
            'create' => CreatePoultryBreed::route('/create'),
            'edit' => EditPoultryBreed::route('/{record}/edit'),
        ];
    }
}
