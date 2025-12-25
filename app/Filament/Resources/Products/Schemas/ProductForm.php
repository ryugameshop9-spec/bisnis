<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Wizard;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Text;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Wizard\Step::make('Informasi Dasar')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    Select::make('category_id')
                                        ->label('Kategori')
                                        ->relationship('category', 'name')
                                        ->required(),
                                    TextInput::make('name')
                                        ->label('Nama Produk')
                                        ->required(),
                                ]),
                            Textarea::make('description')
                                ->label('Deskripsi')
                                ->required()
                                ->columnSpanFull(),
                            Repeater::make('benefits')
                                ->relationship()
                                ->schema([
                                    TextInput::make('benefit')
                                        ->required(),
                                ])
                                ->grid(2),
                        ]),
                    Wizard\Step::make('Media & Status')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    FileUpload::make('image')
                                        ->label('Gambar Produk')
                                        ->disk('public')
                                        ->directory('products')
                                        ->image()
                                        ->columnSpanFull()
                                        ->required(),
                                    Toggle::make('is_active')
                                        ->label('Status Aktif')
                                        ->required(),
                                    Toggle::make('is_popular')
                                        ->label('Status Populer')
                                        ->required(),
                                ]),
                        ]),
                ])->columnSpanFull(),
                Text::make(
                    str('**Info:** Untuk menambahkan varian atau harga, simpan produk ini terlebih dahulu.')
                        
                        ->inlineMarkdown()
                        ->toHtmlString())
                        ->hidden(fn ($record) => !is_null($record))->color('danger')
            ]);
    }
}
