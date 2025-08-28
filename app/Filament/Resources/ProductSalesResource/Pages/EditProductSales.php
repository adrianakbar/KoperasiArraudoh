<?php

namespace App\Filament\Resources\ProductSalesResource\Pages;

use App\Filament\Resources\ProductSalesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProductSales extends EditRecord
{
    protected static string $resource = ProductSalesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()
                ->label('Lihat Data')
                ->icon('heroicon-o-eye')
                ->color('info'),
            Actions\DeleteAction::make()
                ->label('Hapus Data')
                ->icon('heroicon-o-trash')
                ->color('danger'),
        ];
    }
}
