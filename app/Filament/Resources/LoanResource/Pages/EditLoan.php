<?php

namespace App\Filament\Resources\LoanResource\Pages;

use App\Filament\Resources\LoanResource;
use App\Services\LoanService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLoan extends EditRecord
{
    protected static string $resource = LoanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('Hapus'),
        ];
    }

    public function getRelationManagers(): array
    {
        if (in_array($this->record->status, ['pending', 'rejected'])) {
            return [];
        }

        return parent::getRelationManagers();
    }

    protected function afterSave(): void
    {
        (new LoanService())->generatePaymentSchedule($this->record);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
