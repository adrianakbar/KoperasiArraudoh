<?php

namespace App\Filament\Resources\LoanResource\Pages;

use App\Filament\Resources\LoanResource;
use App\Models\Loan;
use App\Services\LoanService;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateLoan extends CreateRecord
{
    protected static string $resource = LoanResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $today = now()->format('Ymd');
        $cooperationId = $data['cooperation_id'] ?? 'X';
        $lastLoan = Loan::where('cooperation_id', $cooperationId)
            ->whereDate('created_at', today())->count();
        $sequence = str_pad($lastLoan + 1, 4, '0', STR_PAD_LEFT);

        $data['loan_number'] = "LOAN/{$cooperationId}/{$today}/{$sequence}";

        return $data;
    }

    protected function afterCreate(): void
    {
        (new LoanService())->generatePaymentSchedule($this->record);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
