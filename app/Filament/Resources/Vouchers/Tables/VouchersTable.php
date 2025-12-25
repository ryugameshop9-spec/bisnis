<?php

namespace App\Filament\Resources\Vouchers\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ToggleColumn;

class VouchersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kode Voucher')
                    ->weight('bold')
                    ->size('md')
                    ->color('success')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Nama Voucher')
                    ->weight('semibold')
                    ->searchable(),
                BadgeColumn::make('type')
                    ->label('Tipe')
                    ->formatStateUsing(
                        function ($state) {
                            if($state == 'percentage') {
                                return 'Persentase';
                            }
                            return 'Nominal';
                        }
                    )
                    ->colors([
                        'info' => 'percentage',
                        'warning' => 'fixed',
                    ])
                    ->alignCenter(),
                TextColumn::make('value')
                    ->numeric()
                    ->formatStateUsing(
                        function ($record, $state) {
                            if($record->type == 'percentage') {
                                return $state . '%';
                            }
                            return 'Rp ' . number_format($state, 0, ',', '.');
                        }
                    )
                    ->alignCenter()
                    ->label('Nilai'),
                TextColumn::make('usage_limit')
                    ->label('Batas/Pengguna')
                    ->formatStateUsing(fn($state,$record) => $state . '/' . $record->used_count)
                    ->alignCenter(),
                TextColumn::make('valid_from')
                    ->label('Berlaku Dari')
                    ->date('d-m-Y')
                    ->alignCenter(),
                TextColumn::make('valid_until')
                    ->label('Berlaku Sampai')
                    ->date('d-m-Y')
                    ->alignCenter(),
                ToggleColumn::make('is_active'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
