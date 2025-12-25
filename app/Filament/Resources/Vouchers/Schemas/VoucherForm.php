<?php

namespace App\Filament\Resources\Vouchers\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Wizard;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Wizard\Step;

class VoucherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Basic Information')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('code')
                                        ->label('Voucher Code')
                                        ->placeholder('Enter voucher code')
                                        ->required()
                                        ->maxLength(255),
                                        
                                    TextInput::make('name')
                                        ->label('Voucher Name')
                                        ->placeholder('Enter voucher name')
                                        ->required()
                                        ->maxLength(255),
                                ]),
                        ]),

                    Step::make('Discount Settings')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    Select::make('type')
                                        ->label('Discount Type')
                                        ->options([
                                            'fixed' => 'Fixed Amount',
                                            'percentage' => 'Percentage Discount'
                                        ])
                                        ->default('fixed')
                                        ->required()
                                        ->helperText('Choose how the discount will be applied'),

                                    TextInput::make('value')
                                        ->label('Discount Value')
                                        ->placeholder('Enter discount amount')
                                        ->required()
                                        ->numeric()
                                        ->minValue(0)
                                        ->prefix('Rp')
                                        ->suffix('%'),
                                ]),
                        ]),

                    Step::make('Usage Limits')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('usage_limit')
                                        ->label('Maximum Usage')
                                        ->placeholder('Enter maximum usage limit')
                                        ->numeric()
                                        ->minValue(0)
                                        ->helperText('Leave empty for unlimited usage'),

                                    TextInput::make('used_count')
                                        ->label('Times Used')
                                        ->required()
                                        ->numeric()
                                        ->default(0)
                                        ->disabled()
                                        ->helperText('Number of times this voucher has been used'),
                                ]),
                        ]),

                    Step::make('Validity Period')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    DatePicker::make('valid_from')
                                        ->label('Valid From')
                                        ->required()
                                        ->helperText('Start date of voucher validity'),

                                    DatePicker::make('valid_until')
                                        ->label('Valid Until')
                                        ->required()
                                        ->helperText('End date of voucher validity')
                                        ->after('valid_from'),

                                    Toggle::make('is_active')
                                        ->label('Active Status')
                                        ->required()
                                        ->helperText('Toggle to enable or disable this voucher')
                                        ->columnSpanFull(),
                                ]),
                        ]),
                ])->columnSpanFull(),
            ]);
    }
}
