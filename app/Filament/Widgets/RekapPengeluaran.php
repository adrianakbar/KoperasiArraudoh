<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class RekapPengeluaran extends ChartWidget
{
    protected static ?string $heading = 'Statistik Pengeluaran';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
    
}
