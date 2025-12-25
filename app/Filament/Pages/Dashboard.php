<?php

namespace App\Filament\Pages;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\DatePicker;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
        ->components([
            Section::make()
            ->schema([
                Grid::make(3)
                    ->schema([
                        Select::make('range')
                            ->label('Rentang Waktu')
                            ->options([
                                'today' => 'Hari Ini',
                                'this_week' => 'Minggu Ini',
                                'this_month' => 'Bulan Ini',
                                'this_year' => 'Tahun Ini',
                                'custom' => 'Manual / Custom',
                            ])
                            ->default('today')
                            ->columnSpan(1),

                        DatePicker::make('startDate')
                            ->label('Dari Tanggal')
                            ->visible(fn (Get $get) => $get('range') === 'custom')
                            ->maxDate(fn (Get $get) => $get('endDate') ?: now()),

                        DatePicker::make('endDate')
                            ->label('Sampai Tanggal')
                            ->visible(fn (Get $get) => $get('range') === 'custom')
                            ->minDate(fn (Get $get) => $get('startDate') ?: now())
                            ->maxDate(now()),
                    ]),
                ])
                ->columnSpanFull(),
        ]);
    }

   

}