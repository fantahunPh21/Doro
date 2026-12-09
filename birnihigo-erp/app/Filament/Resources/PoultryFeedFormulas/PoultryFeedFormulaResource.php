<?php

namespace App\Filament\Resources\PoultryFeedFormulas;

use App\Filament\Resources\PoultryFeedFormulas\Pages\CreatePoultryFeedFormula;
use App\Filament\Resources\PoultryFeedFormulas\Pages\EditPoultryFeedFormula;
use App\Filament\Resources\PoultryFeedFormulas\Pages\ListPoultryFeedFormulas;
use App\Filament\Resources\PoultryFeedFormulas\Schemas\PoultryFeedFormulaForm;
use App\Filament\Resources\PoultryFeedFormulas\Tables\PoultryFeedFormulasTable;
use App\Models\PoultryFeedFormula;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryFeedFormulaResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Feed Mill';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager', 'Feed Mill Operator'];
    }

    protected static ?string $model = PoultryFeedFormula::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryFeedFormulaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryFeedFormulasTable::configure($table);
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
            'index' => ListPoultryFeedFormulas::route('/'),
            'create' => CreatePoultryFeedFormula::route('/create'),
            'edit' => EditPoultryFeedFormula::route('/{record}/edit'),
        ];
    }
}
