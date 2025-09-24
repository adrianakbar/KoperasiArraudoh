<?php

namespace App\Filament\Resources\Anggota\LoanResource\Pages;

use App\Filament\Resources\Anggota\LoanResource;
use Filament\Actions;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewLoan extends ViewRecord
{
    protected static string $resource = LoanResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Pinjaman')
                    ->schema([
                        Infolists\Components\TextEntry::make('loan_number')
                            ->label('No. Pinjaman'),
                        Infolists\Components\TextEntry::make('loanType.name')
                            ->label('Jenis Pinjaman'),
                        Infolists\Components\TextEntry::make('application_date')
                            ->label('Tanggal Pengajuan')
                            ->date('d F Y'),
                        Infolists\Components\TextEntry::make('disbursement_date')
                            ->label('Tanggal Pencairan')
                            ->date('d F Y'),
                        Infolists\Components\TextEntry::make('principal_amount')
                            ->label('Pokok Pinjaman')
                            ->money('IDR'),
                        Infolists\Components\TextEntry::make('interest_rate')
                            ->label('Suku Bunga')
                            ->suffix('%'),
                        Infolists\Components\TextEntry::make('tenor_months')
                            ->label('Tenor (Bulan)')
                            ->suffix(' bulan'),
                        Infolists\Components\TextEntry::make('remaining_balance')
                            ->label('Sisa Pinjaman')
                            ->money('IDR'),
                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'active' => 'warning',
                                'paid_off' => 'success',
                                'overdue' => 'danger', 
                                'pending' => 'info',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'active' => 'Aktif',
                                'paid_off' => 'Lunas',
                                'overdue' => 'Menunggak',
                                'pending' => 'Pending',
                                default => $state,
                            }),
                    ])
                    ->columns(2),
                Infolists\Components\Section::make('Informasi Tambahan')
                    ->schema([
                        Infolists\Components\TextEntry::make('purpose')
                            ->label('Tujuan Pinjaman')
                            ->default('Tidak ada keterangan'),
                        Infolists\Components\TextEntry::make('notes')
                            ->label('Catatan')
                            ->default('Tidak ada catatan'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Dibuat Pada')
                            ->dateTime('d F Y H:i'),
                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('Diperbarui Pada')
                            ->dateTime('d F Y H:i'),
                    ])
                    ->columns(2),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            // Remove edit and delete actions for anggota
        ];
    }
}
