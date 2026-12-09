<?php

namespace App\Filament\Resources\PoultryProcessingBatches;

use App\Filament\Resources\PoultryProcessingBatches\Pages\CreatePoultryProcessingBatch;
use App\Filament\Resources\PoultryProcessingBatches\Pages\EditPoultryProcessingBatch;
use App\Filament\Resources\PoultryProcessingBatches\Pages\ListPoultryProcessingBatches;
use App\Filament\Resources\PoultryProcessingBatches\Schemas\PoultryProcessingBatchForm;
use App\Filament\Resources\PoultryProcessingBatches\Tables\PoultryProcessingBatchesTable;
use App\Models\PoultryProcessingBatch;
use BackedEnum;
use App\Filament\Concerns\HasPoultryRoleAccess;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoultryProcessingBatchResource extends Resource
{
    use HasPoultryRoleAccess;

    protected static string|UnitEnum|null $navigationGroup = 'Processing & Cold Chain';

    protected static function allowedRoles(): array
    {
        return ['System Manager', 'Poultry Manager'];
    }

    protected static ?string $model = PoultryProcessingBatch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoultryProcessingBatchForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoultryProcessingBatchesTable::configure($table);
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
            'index' => ListPoultryProcessingBatches::route('/'),
            'create' => CreatePoultryProcessingBatch::route('/create'),
            'edit' => EditPoultryProcessingBatch::route('/{record}/edit'),
        ];
    }
}
