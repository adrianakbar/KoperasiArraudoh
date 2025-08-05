<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class RekapSimpanan extends ChartWidget
{
    protected static ?string $heading = 'Statistik Simpanan';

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
