<?php

namespace App\Filament\Resources\Products\RelationManagers;

use Filament\Tables\Table;
use App\Models\VariantType;
use Filament\Schemas\Schema;
use App\Models\VariantOption;
use Filament\Actions\EditAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Actions\DeleteBulkAction;
use Filament\Schemas\Components\Group;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Tables\Filters\SelectFilter;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Resources\RelationManagers\RelationManager;

class ProductVariantsRelationManager extends RelationManager
{
    protected static string $relationship = 'product_variants';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Group::make()
                    ->schema([
                        Section::make('Informasi Varian')
                            ->schema([
                                // Variant Type 1
                                Select::make('variant_type1')
                                    ->label('Jenis Varian 1')
                                    ->options(VariantType::pluck('name', 'name')->toArray())
                                    ->searchable()
                                    ->required()
                                    ->createOptionForm([
                                        TextInput::make('name')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(VariantType::class, 'name'),
                                    ])
                                    ->createOptionUsing(function (array $data) {
                                        return VariantType::create($data)->name;
                                    })
                                    ->live()
                                    ->afterStateUpdated(fn (Set $set) => $set('variant_option1', null)),
                                
                                // Variant Option 1
                                Select::make('variant_option1')
                                    ->label('Opsi Varian 1')
                                    ->options(function (Get $get) {
                                        $typeName = $get('variant_type1');
                                        if (!$typeName) return [];
                                        
                                        $variantType = VariantType::where('name', $typeName)->first();
                                        if (!$variantType) return [];
                                        
                                        return VariantOption::where('variant_type_id', $variantType->id)
                                            ->pluck('name', 'name')
                                            ->toArray();
                                    })
                                    ->searchable()
                                    ->required()
                                    ->createOptionForm(function (Get $get) {
                                        // Get the variant type ID directly
                                        $typeName = $get('variant_type1');
                                        $variantType = VariantType::where('name', $typeName)->first();
                                        $variantTypeId = $variantType ? $variantType->id : null;

                                        return [
                                            Hidden::make('variant_type_id')
                                                ->default($variantTypeId),
                                            TextInput::make('name')
                                                ->required()
                                                ->maxLength(255)
                                        ];
                                    })
                                    ->createOptionUsing(function (array $data) {
                                        $option = VariantOption::create($data);
                                        return $option->name;
                                    }),
                                
                                // Variant Type 2
                                Select::make('variant_type2')
                                    ->label('Jenis Varian 2')
                                    ->options(function (Get $get) {
                                        $selectedType = $get('variant_type1');
                                        return VariantType::when($selectedType, 
                                            fn($query) => $query->where('name', '!=', $selectedType)
                                        )->pluck('name', 'name')->toArray();
                                    })
                                    ->searchable()
                                    ->createOptionForm([
                                        TextInput::make('name')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(VariantType::class, 'name'),
                                    ])
                                    ->createOptionUsing(function (array $data) {
                                        return VariantType::create($data)->name;
                                    })
                                    ->live()
                                    ->afterStateUpdated(fn (Set $set) => $set('variant_option2', null))
                                    ->helperText('Biarkan kosong jika hanya ada 1 jenis varian'),
                                
                                // Variant Option 2
                                Select::make('variant_option2')
                                    ->label('Opsi Varian 2')
                                    ->options(function (Get $get) {
                                        $typeName = $get('variant_type2');
                                        if (!$typeName) return [];
                                        
                                        $variantType = VariantType::where('name', $typeName)->first();
                                        if (!$variantType) return [];
                                        
                                        return VariantOption::where('variant_type_id', $variantType->id)
                                            ->pluck('name', 'name')
                                            ->toArray();
                                    })
                                    ->searchable()
                                    ->createOptionForm(function (Get $get) {
                                        // Get the variant type ID directly
                                        $typeName = $get('variant_type2');
                                        $variantType = VariantType::where('name', $typeName)->first();
                                        $variantTypeId = $variantType ? $variantType->id : null;

                                        return [
                                            Hidden::make('variant_type_id')
                                                ->default($variantTypeId),
                                            TextInput::make('name')
                                                ->required()
                                                ->maxLength(255)
                                        ];
                                    })
                                    ->createOptionUsing(function (array $data) {
                                        $option = VariantOption::create($data);
                                        return $option->name;
                                    })
                                    ->hidden(fn (Get $get): bool => empty($get('variant_type2')))
                                    ->helperText('Biarkan kosong jika hanya ada 1 jenis varian'),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),
                
                Group::make()
                    ->schema([
                        Section::make('Harga')
                            ->schema([
                                TextInput::make('price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->helperText('Masukkan harga varian'),
                                TextInput::make('discount_price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->helperText('isi angka 0 jika produk tidak ada diskon'),
                            ]),
                        Section::make('Download URL')
                            ->schema([
                                TextInput::make('download_url')
                                    ->label('Download URL')
                                    ->url(),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('variant_name')
                    ->label('Varian')
                    ->weight('bold'),
                TextColumn::make('price')
                    ->numeric()
                    ->prefix('Rp')
                    ->color('warning')
                    ->weight('semibold'),
                TextColumn::make('discount_price')
                    ->numeric()
                    ->prefix('Rp')
                    ->color('info')
                    ->weight('semibold'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('variant_type1')
                    ->label('Jenis Varian 1')
                    ->options(VariantType::pluck('name', 'name')),
                SelectFilter::make('variant_type2')
                    ->label('Jenis Varian 2')
                    ->options(VariantType::pluck('name', 'name')),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
