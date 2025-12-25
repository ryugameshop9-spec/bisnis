<?php

namespace App\Filament\Resources\VariantTypes;

use BackedEnum;
use Filament\Tables\Table;
use App\Models\VariantType;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use App\Filament\Resources\VariantTypes\Pages\EditVariantType;
use App\Filament\Resources\VariantTypes\Pages\ListVariantTypes;
use App\Filament\Resources\VariantTypes\Pages\CreateVariantType;
use App\Filament\Resources\VariantTypes\Schemas\VariantTypeForm;
use App\Filament\Resources\VariantTypes\Tables\VariantTypesTable;
use App\Filament\Resources\VariantTypes\RelationManagers\VariantOptionsRelationManager;

class VariantTypeResource extends Resource
{
    protected static ?string $model = VariantType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return VariantTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VariantTypesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            VariantOptionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVariantTypes::route('/'),
            'create' => CreateVariantType::route('/create'),
            'edit' => EditVariantType::route('/{record}/edit'),
        ];
    }
}
