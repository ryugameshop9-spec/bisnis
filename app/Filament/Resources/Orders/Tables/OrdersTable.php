<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Tables\Table;
use Filament\Actions\Action;
use App\Services\EmailService;
use Filament\Actions\EditAction;
use Filament\Actions\ActionGroup;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\View\View;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Enums\RecordActionsPosition;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->poll('5s')
            ->striped()
            ->columns([
                TextColumn::make('customer_name')
                    ->weight('semibold')
                    ->label('Info Customer')
                    ->description(fn ($record) => $record->customer_email),
                TextColumn::make('order_number')
                    ->label('Order Number')
                    ->weight('bold'),
                TextColumn::make('product_name')
                    ->label('Nama Produk')
                    ->weight('semibold')
                    ->description(fn ($record) => $record->product_variant_name ),
                TextColumn::make('product_price')
                    ->label('Harga Produk')
                    ->weight('semibold')
                    ->prefix('Rp ')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('product_discount')
                    ->label('Diskon Produk')
                    ->weight('semibold')
                    ->prefix('Rp ')
                    ->numeric()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('service_fee_midtrans')
                    ->label('Layanan Midtrans')
                    ->weight('semibold')
                    ->prefix('Rp ')
                    ->numeric()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('voucher_discount')
                    ->label('Diskon Voucher')
                    ->weight('semibold')
                    ->prefix('Rp ')
                    ->numeric()
                    ->color('warning')
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->label('Total Amount')
                    ->weight('semibold')
                    ->prefix('Rp ')
                    ->numeric()
                    ->color('success')
                    ->sortable(),
                BadgeColumn::make('payment_type')
                    ->label('Pembayaran')
                    ->colors([
                        'manual' => 'warning',
                        'midtrans' => 'success',
                    ])
                    ->alignCenter(),
                SelectColumn::make('status')
                    ->label('Status Pesanan')
                    ->options([
                        'pending_approval' => 'Menunggu Persetujuan',
                        'rejected' => 'Ditolak',
                        'approved' => 'Disetujui',
                    ])
                    ->selectablePlaceholder(false)
                    ->alignCenter(),
                SelectColumn::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options([
                        'unpaid' => 'Belum Dibayar',
                        'paid' => 'Sudah Dibayar',
                    ])
                    ->selectablePlaceholder(false)
                    ->alignCenter(),
                TextColumn::make('customer_phone')
                    ->label('No. Handphone')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('paid_at')
                    ->label('Tanggal Pembayaran')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Tanggal Dipesan')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Tanggal Diupdate')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
            SelectFilter::make('status')
                ->label('Status Pesanan')
                ->options([
                    'pending_approval' => 'Menunggu Persetujuan',
                    'rejected' => 'Ditolak', 
                    'approved' => 'Disetujui',
                ])
                ->multiple(),

            SelectFilter::make('payment_status')
                ->label('Status Pembayaran')
                ->options([
                    'unpaid' => 'Belum Dibayar',
                    'paid' => 'Sudah Dibayar',
                ])
                ->multiple()
            ])
            ->recordActions([
            Action::make('disable_order')
                ->label('Tidak Disetujui')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->button()
                ->disabled()
                ->visible(fn (Order $record): bool => $record->status == 'rejected'),
                Action::make('view_payment_proof')
                    ->label('Review Payment')
                    ->icon('heroicon-o-photo')
                    ->color('info')
                    ->button()
                    ->visible(fn (Order $record): bool => $record->payment_proof && $record->status === 'pending_approval')
                    ->modalHeading(fn (Order $record): string => "Bukti Pembayaran - Order #{$record->order_number}")
                    ->modalContent(fn (Order $record): View => view('filament.modals.simple-payment-proof', ['record' => $record]))
                    ->modalWidth(Width::Small)
                    ->modalActions([
                        Action::make('approve')
                            ->label('Approve')
                            ->icon('heroicon-o-check-circle')
                            ->color('success')
                            ->action(function (Order $record) {
                                $record->update([
                                    'status' => 'approved',
                                    'payment_status' => 'paid',
                                    'paid_at' => now(),
                                ]);
                                
                                Notification::make()
                                    ->title('Pesanan Disetujui!')
                                    ->body("Pesanan #{$record->order_number} telah disetujui dan status pembayaran diubah menjadi 'Sudah Dibayar'.")
                                    ->success()
                                    ->send();
                            }),
                        Action::make('reject')
                            ->label('Reject')
                            ->icon('heroicon-o-x-circle')
                            ->color('danger')
                            ->action(function (Order $record) {
                                $record->update([
                                    'status' => 'rejected',
                                    'payment_status' => 'unpaid',
                                ]);
                                
                                Notification::make()
                                    ->title('Pesanan Ditolak!')
                                    ->body("Pesanan #{$record->order_number} telah ditolak.")
                                    ->warning()
                                    ->send();
                            }),
                    ]),
                Action::make('send_email')
                    ->label('Kirim Link Produk')
                    ->icon('heroicon-o-envelope')
                    ->color('success')
                    ->button()
                    ->visible(fn (Order $record): bool => $record->isApproved() && $record->isPaid())
                    ->requiresConfirmation()
                    ->modalHeading('Kirim Email Produk')
                    ->modalDescription(fn (Order $record): string => 
                        "Apakah Anda yakin ingin mengirim email berisi link download produk '{$record->product_name}' ke {$record->customer_email}?"
                    )
                    ->modalSubmitActionLabel('Kirim Email')
                    ->action(function (Order $record) {
                        $emailService = new EmailService();
                        $sent = $emailService->sendOrderProductEmail($record);
                        
                        if ($sent) {
                            Notification::make()
                                ->title('Email berhasil dikirim!')
                                ->body("Email telah dikirim ke {$record->customer_email}")
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('Gagal mengirim email')
                                ->body('Terjadi kesalahan saat mengirim email. Silakan coba lagi.')
                                ->danger()
                                ->send();
                        }
                    }),
                ActionGroup::make([
                    EditAction::make('edit_order')
                        ->label('Lihat Pesanan')
                        ->icon('heroicon-o-eye')
                        ->color('primary'),
                    Action::make('whatsapp')
                        ->label('Follow Up')
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->color('success')
                        ->url(function (Order $record) {
                            $phone = $record->customer_phone;
                            
                            // Menghapus simbol '+' jika ada di awal nomor telepon
                            // Contoh: +6281234567890 menjadi 6281234567890
                            if (str_starts_with($phone, '+')) {
                                $phone = substr($phone, 1);
                            }
                            
                            // Menghapus semua spasi dan karakter khusus dari nomor telepon
                            // Contoh: "0812 3456 7890" atau "0812-3456-7890" menjadi "081234567890"
                            $phone = preg_replace('/[^0-9]/', '', $phone);
                            
                            // Menambahkan kode negara '62' jika belum ada
                            // Mengubah format 08xx menjadi 628xx
                            // Contoh: 081234567890 menjadi 6281234567890
                            if (!str_starts_with($phone, '62')) {
                                $phone = '62' . ltrim($phone, '0');
                            }
                            
                            return "https://wa.me/{$phone}";
                        }, true),
                ]),
            ], position: RecordActionsPosition::BeforeColumns)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
