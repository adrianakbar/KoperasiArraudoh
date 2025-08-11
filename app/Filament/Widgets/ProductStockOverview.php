<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductStockOverview extends BaseWidget
{
    protected static ?string $pollingInterval = null; // Disable polling for now

    protected function getStats(): array
    {
        // Simple stats without complex queries first
        return [
            Stat::make('Status', 'Loading...')
                ->description('Memuat data stok produk')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('gray'),
        ];

        /* 
        // Original complex stats - uncomment after testing basic version works
        $user = auth()->user();
        if (!$user || !$user->cooperation_id) {
            return [
                Stat::make('Error', 0)
                    ->description('User tidak memiliki cooperation')
                    ->color('danger'),
            ];
        }

        $cooperationId = $user->cooperation_id;

        try {
            $totalProducts = Product::where('cooperation_id', $cooperationId)->count();
            
            $outOfStockProducts = Product::where('cooperation_id', $cooperationId)
                ->where('current_stock', '<=', 0)
                ->count();
            
            $lowStockProducts = Product::where('cooperation_id', $cooperationId)
                ->whereColumn('current_stock', '<', 'min_stock')
                ->where('current_stock', '>', 0)
                ->count();

            $normalStockProducts = Product::where('cooperation_id', $cooperationId)
                ->whereColumn('current_stock', '>=', 'min_stock')
                ->count();

            return [
                Stat::make('Total Produk', number_format($totalProducts))
                    ->description('Jumlah semua produk')
                    ->descriptionIcon('heroicon-m-cube')
                    ->color('primary'),

                Stat::make('Stok Normal', number_format($normalStockProducts))
                    ->description('Produk dengan stok normal')
                    ->descriptionIcon('heroicon-m-check-circle')
                    ->color('success'),

                Stat::make('Stok Rendah', number_format($lowStockProducts))
                    ->description('Produk dengan stok di bawah minimum')
                    ->descriptionIcon('heroicon-m-exclamation-triangle')
                    ->color('warning'),

                Stat::make('Stok Habis', number_format($outOfStockProducts))
                    ->description('Produk yang stoknya habis')
                    ->descriptionIcon('heroicon-m-x-circle')
                    ->color('danger'),
            ];
        } catch (\Exception $e) {
            return [
                Stat::make('Error', 0)
                    ->description('Gagal memuat data: ' . $e->getMessage())
                    ->color('danger'),
            ];
        }
        */
    }

    public function getDisplayName(): string
    {
        return 'Overview Stok Produk';
    }
}
