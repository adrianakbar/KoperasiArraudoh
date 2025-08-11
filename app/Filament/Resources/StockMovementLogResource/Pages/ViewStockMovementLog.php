<?php

namespace App\Filament\Resources\StockMovementLogResource\Pages;

use App\Filament\Resources\StockMovementLogResource;
use App\Filament\Resources\ProductResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Actions;

class ViewStockMovementLog extends ViewRecord
{
    protected static string $resource = StockMovementLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('view_product')
                ->label('Lihat Produk')
                ->icon('heroicon-o-eye')
                ->color('primary')
                ->url(fn() => ProductResource::getUrl('edit', ['record' => $this->record->product_id]))
                ->openUrlInNewTab(),
        ];
    }

    public function getTitle(): string
    {
        return 'Detail Riwayat Stok';
    }

    protected function getViewData(): array
    {
        return [
            'record' => $this->record,
            'product' => $this->record->product,
        ];
    }
}
