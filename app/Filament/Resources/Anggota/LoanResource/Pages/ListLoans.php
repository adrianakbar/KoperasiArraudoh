<?php

namespace App\Filament\Resources\Anggota\LoanResource\Pages;

use App\Filament\Resources\Anggota\LoanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLoans extends ListRecords
{
    protected static string $resource = LoanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Remove create action for anggota
        ];
    }
}
