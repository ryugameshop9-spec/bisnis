<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Wizard;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Forms\Components\DateTimePicker;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Customer Information')
                        ->description('Informasi data customer')
                        ->icon('heroicon-o-user')
                        ->schema([
                            Section::make('Data Customer')
                                ->description('informasi lengkap customer')
                                ->schema([
                                    Grid::make(2)
                                        ->schema([
                                            TextInput::make('customer_name')
                                                ->label('Nama Customer')
                                                ->required()
                                                ->columnSpan(1)
                                                ->disabled(),
                                            TextInput::make('customer_email')
                                                ->label('Email Customer')
                                                ->email()
                                                ->required()
                                                ->columnSpan(1)
                                                ->disabled(),
                                        ]),
                                    TextInput::make('customer_phone')
                                        ->label('No. Handphone')
                                        ->tel()
                                        ->required()
                                        ->columnSpanFull()
                                        ->disabled(),
                                ]),
                        ]),
                    
                    Step::make('Product & Pricing')
                        ->description('produk dan harga')
                        ->icon('heroicon-o-shopping-bag')
                        ->schema([
                            Section::make('Informasi Produk')
                                ->description('produk dan pricing')
                                ->schema([
                                    Grid::make(2)
                                        ->schema([
                                            TextInput::make('product_name')
                                                ->label('Nama Produk')
                                                ->required()
                                                ->columnSpan(1)
                                                ->disabled(),
                                            TextInput::make('product_variant_name')
                                                ->label('Nama Variasi Produk')
                                                ->required()
                                                ->columnSpan(1)
                                                ->disabled(),
                                        ]),
                                    Grid::make(2)
                                        ->schema([
                                            TextInput::make('product_price')
                                                ->label('Harga Produk')
                                                ->required()
                                                ->numeric()
                                                ->prefix('Rp')
                                                ->columnSpan(1)
                                                ->disabled(),
                                            TextInput::make('product_discount')
                                                ->label('Harga Diskon')
                                                ->required()
                                                ->numeric()
                                                ->prefix('Rp')
                                                ->default(0)
                                                ->columnSpan(1)
                                                ->disabled(),
                                            TextInput::make('service_fee_midtrans')
                                                ->label('Biaya Layanan Midtrans')
                                                ->required()
                                                ->numeric()
                                                ->prefix('Rp')
                                                ->default(0)
                                                ->columnSpan(1)
                                                ->disabled(),
                                            TextInput::make('total_amount')
                                                ->label('Total Harga')
                                                ->required()
                                                ->numeric()
                                                ->prefix('Rp')
                                                ->columnSpan(1)
                                                ->disabled(),
                                        ]),
                                ]),
                            
                            Section::make('Voucher Diskon')
                                ->description('Tambahkan voucher diskon')
                                ->schema([
                                    Grid::make(2)
                                        ->schema([
                                            Select::make('voucher_id')
                                                ->label('Pilih Voucher')
                                                ->relationship('voucher', 'name')
                                                ->columnSpan(1)
                                                ->disabled(),
                                            TextInput::make('voucher_code')
                                                ->label('Kode Voucher')
                                                ->columnSpan(1)
                                                ->disabled(),
                                        ]),
                                    TextInput::make('voucher_discount')
                                        ->label('Nilai Diskon Voucher')
                                        ->required()
                                        ->numeric()
                                        ->prefix('Rp')
                                        ->default(0)
                                        ->placeholder('0')
                                        ->columnSpanFull()
                                        ->disabled(),
                                ]),
                        ]),
                    
                    Step::make('Payment & Status')
                        ->description('Informasi pembayaran dan status')
                        ->icon('heroicon-o-credit-card')
                        ->schema([
                            Section::make('Informasi Pembayaran')
                                ->description('metode pembayaran dan bukti transfer')
                                ->schema([
                                    TextInput::make('token')
                                        ->label('Token')
                                        ->required()
                                        ->columnSpanFull()
                                        ->disabled(),
                                    Grid::make(2)
                                        ->schema([
                                            TextInput::make('order_number')
                                                ->label('Nomor Pesanan')
                                                ->required()
                                                ->columnSpan(1)
                                                ->disabled(),
                                            Select::make('payment_type')
                                                ->label('Tipe Pembayaran')
                                                ->options([
                                                    'manual' => 'Manual Transfer',
                                                    'midtrans' => 'Midtrans Gateway'
                                                ])
                                                ->default('manual')
                                                ->required()
                                                ->columnSpan(1)
                                                ->disabled(),
                                        ]),
                                    FileUpload::make('payment_proof')
                                        ->label('Bukti Pembayaran')
                                        ->directory('payment-proofs')
                                        ->placeholder('Pembayaran midtrans tidak memerlukan bukti transfer')
                                        ->columnSpanFull()
                                        ->openable()
                                        ->disabled(),
                                ]),
                            
                            Section::make('Status & Informasi Tambahan')
                                ->description('status pesanan dan informasi tambahan')
                                ->schema([
                                    Grid::make(3)
                                        ->schema([
                                            Select::make('status')
                                                ->label('Status Pesanan')
                                                ->options([
                                                    'pending_approval' => 'Menunggu Persetujuan',
                                                    'approved' => 'Disetujui',
                                                    'rejected' => 'Ditolak'
                                                ])
                                                ->default('pending_approval')
                                                ->required()
                                                ->columnSpan(1)
                                                ->disabled(),
                                            Select::make('payment_status')
                                                ->label('Status Pembayaran')
                                                ->options([
                                                    'unpaid' => 'Belum Dibayar',
                                                    'paid' => 'Sudah Dibayar'
                                                ])
                                                ->default('unpaid')
                                                ->required()
                                                ->columnSpan(1)
                                                ->disabled(),
                                            DateTimePicker::make('paid_at')
                                                ->label('Tanggal Pembayaran')
                                                ->columnSpan(1)
                                                ->disabled(),
                                        ]),
                                ]),
                        ]),
                ])
                ->columnSpanFull()
                ->skippable(),
            ]);
    }
}
