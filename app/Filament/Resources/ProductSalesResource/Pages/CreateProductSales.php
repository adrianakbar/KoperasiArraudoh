<?php

namespace App\Filament\Resources\ProductSalesResource\Pages;

use App\Filament\Resources\ProductSalesResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProductSales extends CreateRecord
{
    protected static string $resource = ProductSalesResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

}

