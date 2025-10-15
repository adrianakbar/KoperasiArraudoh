<?php

namespace App\Filament\Resources\Anggota;

use App\Models\Loan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\Anggota\LoanResource\Pages;

class LoanResource extends Resource
{
    protected static ?string $model = Loan::class;
    protected static ?string $slug = 'pinjaman';
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Pinjaman';
    protected static ?string $modelLabel = 'Pinjaman';
    protected static ?string $pluralModelLabel = 'Riwayat Pinjaman';
    protected static ?string $navigationGroup = null;

    public static function getEloquentQuery(): Builder
    {
        // Hanya tampilkan pinjaman milik user yang login
        return parent::getEloquentQuery()
            ->where('user_id', Auth::id());
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('loan_number')
                    ->label('No. Pinjaman')
                    ->disabled(),
                Forms\Components\Select::make('loan_type_id')
                    ->label('Jenis Pinjaman')
                    ->relationship('loanType', 'name')
                    ->disabled(),
                Forms\Components\DatePicker::make('application_date')
                    ->label('Tanggal Pengajuan')
                    ->disabled(),
                Forms\Components\DatePicker::make('disbursement_date')
                    ->label('Tanggal Pencairan')
                    ->disabled(),
                Forms\Components\TextInput::make('principal_amount')
                    ->label('Pokok Pinjaman')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled(),
                Forms\Components\TextInput::make('interest_rate')
                    ->label('Suku Bunga')
                    ->numeric()
                    ->suffix('%')
                    ->disabled(),
                Forms\Components\TextInput::make('tenor_months')
                    ->label('Tenor (Bulan)')
                    ->numeric()
                    ->suffix(' bulan')
                    ->disabled(),
                Forms\Components\TextInput::make('remaining_balance')
                    ->label('Sisa Pinjaman')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled(),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'active' => 'Aktif',
                        'paid_off' => 'Lunas',
                        'overdue' => 'Menunggak',
                    ])
                    ->disabled(),
                Forms\Components\Textarea::make('purpose')
                    ->label('Tujuan Pinjaman')
                    ->disabled(),
                Forms\Components\Textarea::make('notes')
                    ->label('Catatan')
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('loan_number')
                    ->label('No. Pinjaman')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('loanType.name')
                    ->label('Jenis Pinjaman')
                    ->sortable(),
                Tables\Columns\TextColumn::make('application_date')
                    ->label('Tanggal Pengajuan')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('disbursement_date')
                    ->label('Tanggal Pencairan')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('principal_amount')
                    ->label('Pokok Pinjaman')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('interest_rate')
                    ->label('Bunga')
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('remaining_balance')
                    ->label('Sisa Pinjaman')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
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
            ->defaultSort('application_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'active' => 'Aktif',
                        'paid_off' => 'Lunas',
                        'overdue' => 'Menunggak',
                    ]),
                Tables\Filters\SelectFilter::make('loan_type_id')
                    ->label('Jenis Pinjaman')
                    ->relationship('loanType', 'name'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('Lihat'),
            ])
            ->bulkActions([
                // Remove bulk actions for anggota
            ]);
    }

    public static function canCreate(): bool
    {
        return false; // Anggota tidak bisa membuat pinjaman langsung
    }

    public static function canEdit($record): bool
    {
        return false; // Anggota tidak bisa edit pinjaman
    }

    public static function canDelete($record): bool
    {
        return false; // Anggota tidak bisa hapus pinjaman
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Anggota\LoanResource\Pages\ListLoans::route('/'),
            'view' => \App\Filament\Resources\Anggota\LoanResource\Pages\ViewLoan::route('/{record}'),
        ];
    }
}
