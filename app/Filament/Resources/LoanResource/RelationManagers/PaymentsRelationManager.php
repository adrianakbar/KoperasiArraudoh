<?php

namespace App\Filament\Resources\LoanResource\RelationManagers;

use App\Models\LoanPayment;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';
    protected static ?string $title = 'Jadwal Angsuran';

    public function form(Form $form): Form
    {
        return $form
            ->schema([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('payment_number')
            ->columns([
                TextColumn::make('installment_number')->label('Angsuran Ke-'),
                TextColumn::make('due_date')->label('Jatuh Tempo')->date('d M Y'),
                TextColumn::make('total_amount')->label('Jumlah Tagihan')->money('IDR'),
                TextColumn::make('paid_amount')->label('Jumlah Dibayar')->money('IDR'),
                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'paid',
                        'danger' => 'overdue',
                        'primary' => 'partial',
                    ]),
            ])
            ->filters([])
            ->headerActions([]) // Tombol create di header kita sembunyikan
            ->actions([
                // ## INI ADALAH FITUR PEMBAYARANNYA ##
                Tables\Actions\Action::make('pay')
                    ->label('Bayar Angsuran')
                    ->icon('heroicon-o-currency-dollar')
                    ->form([
                        TextInput::make('paid_amount')
                            ->label('Jumlah Pembayaran')
                            ->numeric()->prefix('Rp')->required()
                            ->default(fn(LoanPayment $record) => $record->total_amount - $record->paid_amount),
                        DatePicker::make('payment_date')->label('Tanggal Bayar')->default(now())->required(),
                    ])
                    ->action(function (LoanPayment $record, array $data) {
                        $this->processPayment($record, $data);
                    })
                    ->visible(fn(LoanPayment $record): bool => $record->status !== 'paid'),
            ])
            ->bulkActions([]);
    }

    protected function processPayment(LoanPayment $installment, array $data): void
    {
        $loan = $installment->loan;
        $amountToPay = floatval($data['paid_amount']);

        $installment->paid_amount += $amountToPay;
        $installment->payment_date = $data['payment_date'];
        $installment->processed_by = auth()->id();

        if ($installment->paid_amount >= $installment->total_amount) {
            $installment->status = 'paid';
        } else {
            $installment->status = 'partial';
        }
        $installment->save();

        $loan->remaining_balance -= $amountToPay;

        if ($loan->remaining_balance <= 0) {
            $loan->remaining_balance = 0;
            $loan->status = 'completed';
        }
        $loan->save();
    }
}
