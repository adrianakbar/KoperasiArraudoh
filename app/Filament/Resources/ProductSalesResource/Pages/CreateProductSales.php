<?php

namespace App\Filament\Resources\ProductSalesResource\Pages;

use App\Filament\Resources\ProductSalesResource;
use App\Models\Sale;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateProductSales extends CreateRecord
{
    protected static string $resource = ProductSalesResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $today = now()->format('Ymd');
        $lastSale = Sale::whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'desc')
            ->first();
        $sequence = 1;
        if ($lastSale && str_contains($lastSale->sale_number, $today)) {
            $lastSequence = (int) substr($lastSale->sale_number, -3);
            $sequence = $lastSequence + 1;
        }
        $data['sale_number'] = 'SL-' . $today . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);
        $data['processed_by'] = Auth::id();
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

