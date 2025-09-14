<?php

namespace App\Filament\Resources\Anggota\SavingResource\Pages;

use App\Filament\Resources\Anggota\SavingResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSaving extends ViewRecord
{
    protected static string $resource = SavingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Remove edit and delete actions for anggota
        ];
    }
}
