<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class RekapPenjualan extends ChartWidget
{
    protected static ?string $heading = 'Statistik Penjualan';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'bubble';
    }
    
}
