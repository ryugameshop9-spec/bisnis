<?php

namespace App\Filament\Widgets;

use Carbon\Carbon;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class StatsOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected function getStats(): array
    {
        $filter = $this->filters['range'] ?? 'today';

        if ($filter === 'custom') {
            $startDate = !is_null($this->filters['startDate'] ?? null)
                ? Carbon::parse($this->filters['startDate']) : now()->startOfDay();
            $endDate = !is_null($this->filters['endDate'] ?? null)
                ? Carbon::parse($this->filters['endDate'])->endOfDay() : now()->endOfDay();
        } else {
            [$startDate, $endDate] = match ($filter) {
                // Filter untuk menampilkan data hari ini
                'today' => [now()->startOfDay(), now()->endOfDay()],
                // Filter untuk menampilkan data minggu ini
                'this_week' => [now()->startOfWeek(), now()->endOfWeek()],
                // Filter untuk menampilkan data bulan ini
                'this_month' => [now()->startOfMonth(), now()->endOfMonth()],
                // Filter untuk menampilkan data tahun ini
                'this_year' => [now()->startOfYear(), now()->endOfYear()],
                
                default => [now()->startOfDay(), now()->endOfDay()],
            };
        }
        $totalOrder = Order::query()
                        ->where('status', '!=', 'rejected')
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->count();
        $manualPaymentAll = Order::query()
                        ->where('status', '!=', 'rejected')
                        ->where('payment_type', 'manual')
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->sum('total_amount');
        $midtransPaymentAll = Order::query()
                        ->where('status', '!=', 'rejected')
                        ->where('payment_type', 'midtrans')
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->sum('total_amount');
        $totalAmountAll = Order::query()
                        ->where('status', '!=', 'rejected')
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->sum('total_amount');

        return [
            Stat::make('Total Pesanan', $totalOrder),
            Stat::make('Pembayaran Manual', 'Rp ' . number_format($manualPaymentAll, 0, ',', '.')),
            Stat::make('Pembayaran Midtrans', 'Rp ' . number_format($midtransPaymentAll, 0, ',', '.')),
            Stat::make('Total Omset', 'Rp ' . number_format($totalAmountAll, 0, ',', '.'))
        ];
    }
}
