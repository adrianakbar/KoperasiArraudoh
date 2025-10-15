<?php

namespace App\Filament\Resources\Anggota;

use App\Models\SavingsTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\Anggota\SavingResource\Pages;

class SavingResource extends Resource
{
    protected static ?string $model = SavingsTransaction::class;
    protected static ?string $slug = 'simpanan';
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Simpanan';
    protected static ?string $modelLabel = 'Simpanan';
    protected static ?string $pluralModelLabel = 'Riwayat Simpanan';
    protected static ?string $navigationGroup = null;

    public static function getEloquentQuery(): Builder
    {
        // Hanya tampilkan simpanan milik user yang login
        return parent::getEloquentQuery()
            ->where('user_id', Auth::id());
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('transaction_number')
                    ->label('No. Transaksi')
                    ->disabled(),
                Forms\Components\Select::make('savings_type_id')
                    ->label('Jenis Simpanan')
                    ->relationship('savingsType', 'name')
                    ->disabled(),
                Forms\Components\DatePicker::make('transaction_date')
                    ->label('Tanggal Transaksi')
                    ->disabled(),
                Forms\Components\TextInput::make('amount')
                    ->label('Jumlah')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled(),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'completed' => 'Selesai',
                        'pending' => 'Pending',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->disabled(),
                Forms\Components\Textarea::make('notes')
                    ->label('Keterangan')
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('transaction_number')
                    ->label('No. Transaksi')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('savingsType.name')
                    ->label('Jenis Simpanan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('transaction_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'completed' => 'Selesai',
                        'pending' => 'Pending',
                        'cancelled' => 'Dibatalkan',
                        default => $state,
                    }),
            ])
            ->defaultSort('transaction_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'completed' => 'Selesai',
                        'pending' => 'Pending',
                        'cancelled' => 'Dibatalkan',
                    ]),
                Tables\Filters\SelectFilter::make('savings_type_id')
                    ->label('Jenis Simpanan')
                    ->relationship('savingsType', 'name'),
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
        return false; // Anggota tidak bisa membuat transaksi simpanan langsung
    }

    public static function canEdit($record): bool
    {
        return false; // Anggota tidak bisa edit transaksi simpanan
    }

    public static function canDelete($record): bool
    {
        return false; // Anggota tidak bisa hapus transaksi simpanan
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Anggota\SavingResource\Pages\ListSavings::route('/'),
            'view' => \App\Filament\Resources\Anggota\SavingResource\Pages\ViewSaving::route('/{record}'),
        ];
    }
}
