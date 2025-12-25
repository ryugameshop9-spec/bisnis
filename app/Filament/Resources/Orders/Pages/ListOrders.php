<?php

namespace App\Filament\Resources\Orders\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Widgets\OrderOverview;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            OrderOverview::class,
        ];
    }

    public function getTabs(): array
    {
        return [
            'Semua' => Tab::make(),
            'Manual' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('payment_type', 'manual')),
            'Midtrans' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('payment_type', 'midtrans')),
        ];
    }
}
