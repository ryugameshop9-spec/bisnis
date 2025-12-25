<?php

namespace App\Filament\Resources\Orders\Widgets;

use Carbon\Carbon;
use App\Models\Order;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $manualPaymentAll = Order::query()
                        ->where('status', '!=', 'rejected')
                        ->where('payment_type', 'manual')
                        ->sum('total_amount');
        $midtransPaymentAll = Order::query()
                        ->where('status', '!=', 'rejected')
                        ->where('payment_type', 'midtrans')
                        ->sum('total_amount');
        $totalAmountAll = Order::query()
                        ->where('status', '!=', 'rejected')
                        ->sum('total_amount');

        return [
            Stat::make('Pembayaran Manual', 'Rp ' . number_format($manualPaymentAll, 0, ',', '.')),
            Stat::make('Pembayaran Midtrans', 'Rp ' . number_format($midtransPaymentAll, 0, ',', '.')),
            Stat::make('Total Omset', 'Rp ' . number_format($totalAmountAll, 0, ',', '.'))
        ];
    }
}
