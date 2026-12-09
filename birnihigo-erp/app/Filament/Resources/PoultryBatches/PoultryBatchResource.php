<?php

namespace App\Filament\Resources\PoultryBatches;

use App\Filament\Resources\PoultryBatches\Pages\CreatePoultryBatch;
use App\Filament\Resources\PoultryBatches\Pages\EditPoultryBatch;
use App\Filament\Resources\PoultryBatches\Pages\ListPoultryBatches;
use App\Filament\Resources\PoultryBatches\Schemas\PoultryBatchForm;
use App\Filament\Resources\PoultryBatches\Tables\PoultryBatchesTable;
use App\Models\PoultryBatch;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryBatchResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Flock Management';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager', 'Poultry Attendant', 'Vaccination In-charge'];
    }

    protected static ?string $model = PoultryBatch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryBatchForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryBatchesTable::configure($table);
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
            'index' => ListPoultryBatches::route('/'),
            'create' => CreatePoultryBatch::route('/create'),
            'edit' => EditPoultryBatch::route('/{record}/edit'),
        ];
    }
}
