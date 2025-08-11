<?php

namespace App\Filament\Resources\ProductPurchaseResource\Pages;

use App\Filament\Resources\ProductPurchaseResource;
use App\Models\Purchase;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProductPurchase extends CreateRecord
{
    protected static string $resource = ProductPurchaseResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $today = now()->format('Ymd');
        $lastPurchase = Purchase::whereDate('created_at', today())->count();
        $sequence = str_pad($lastPurchase + 1, 4, '0', STR_PAD_LEFT);
        $data['purchase_number'] = "PO/{$today}/{$sequence}";

        $data['invoice_number'] = "INV/{$today}/{$sequence}";

        $data['processed_by'] = auth()->id();

        return $data;
    }
}
