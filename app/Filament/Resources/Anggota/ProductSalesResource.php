<?php

namespace App\Filament\Resources\Anggota;

use App\Models\Sale;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\Anggota\ProductSalesResource\Pages;

class ProductSalesResource extends Resource
{
    protected static ?string $model = Sale::class;
    protected static ?string $slug = 'penjualan';
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Penjualan';
    protected static ?string $modelLabel = 'Transaksi Penjualan';
    protected static ?string $pluralModelLabel = 'Transaksi Penjualan';
    protected static ?string $navigationGroup = null;

    public static function getEloquentQuery(): Builder
    {
        // Hanya tampilkan transaksi dimana user adalah customer
        return parent::getEloquentQuery()
            ->where('customer_id', Auth::id());
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Form read-only untuk anggota
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sale_number')
                    ->label('No. Transaksi')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sale_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'cash' => 'success',
                        'transfer' => 'info',
                        'credit' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('sale_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),
                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'cash' => 'Tunai',
                        'transfer' => 'Transfer',
                        'credit' => 'Kredit',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                // Remove bulk actions for anggota
            ]);
    }

    public static function canCreate(): bool
    {
        return false; // Anggota tidak bisa membuat transaksi baru
    }

    public static function canEdit($record): bool
    {
        return false; // Anggota tidak bisa edit transaksi
    }

    public static function canDelete($record): bool
    {
        return false; // Anggota tidak bisa hapus transaksi
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Anggota\ProductSalesResource\Pages\ListProductSales::route('/'),
            'view' => \App\Filament\Resources\Anggota\ProductSalesResource\Pages\ViewProductSales::route('/{record}'),
        ];
    }
}
