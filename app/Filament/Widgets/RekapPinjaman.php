<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class RekapPinjaman extends ChartWidget
{
    protected static ?string $heading = 'Statistik Pinjaman';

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
