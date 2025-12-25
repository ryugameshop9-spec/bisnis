<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables\Table;
use Filament\Actions\Action;
use App\Services\EmailService;
use Filament\Actions\EditAction;
use Filament\Actions\ActionGroup;
use Filament\Support\Enums\Width;
use Filament\Widgets\TableWidget;
use Illuminate\Contracts\View\View;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\SelectColumn;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Enums\RecordActionsPosition;

class LatestOrders extends TableWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->poll('5s')
            ->striped()
            ->query(fn (): Builder => Order::query())
            ->columns([
                TextColumn::make('customer_name')
                    ->weight('semibold')
                    ->label('Info Customer')
                    ->description(fn ($record) => $record->customer_email),
                TextColumn::make('order_number')
                    ->label('Order Number')
                    ->weight('bold')
                    ->description(fn ($record) => $record->product_name ),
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
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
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
            ], position: RecordActionsPosition::BeforeColumns)
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
