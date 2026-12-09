<?php

namespace App\Filament\Resources\PoultryColdChainCheckpoints;

use App\Filament\Resources\PoultryColdChainCheckpoints\Pages\CreatePoultryColdChainCheckpoint;
use App\Filament\Resources\PoultryColdChainCheckpoints\Pages\EditPoultryColdChainCheckpoint;
use App\Filament\Resources\PoultryColdChainCheckpoints\Pages\ListPoultryColdChainCheckpoints;
use App\Filament\Resources\PoultryColdChainCheckpoints\Schemas\PoultryColdChainCheckpointForm;
use App\Filament\Resources\PoultryColdChainCheckpoints\Tables\PoultryColdChainCheckpointsTable;
use App\Models\PoultryColdChainCheckpoint;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryColdChainCheckpointResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Processing & Cold Chain';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = PoultryColdChainCheckpoint::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryColdChainCheckpointForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryColdChainCheckpointsTable::configure($table);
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
            'index' => ListPoultryColdChainCheckpoints::route('/'),
            'create' => CreatePoultryColdChainCheckpoint::route('/create'),
            'edit' => EditPoultryColdChainCheckpoint::route('/{record}/edit'),
        ];
    }
}
