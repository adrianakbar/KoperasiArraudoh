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
    protected static ?string $slug = 'pembelian-produk';
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Pembelian';
    protected static ?string $modelLabel = 'Pembelian Produk';
    protected static ?string $pluralModelLabel = 'Riwayat Pembelian Produk';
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
                Forms\Components\Section::make('Informasi Transaksi')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('sale_number')
                                ->label('No. Transaksi')
                                ->disabled(),
                            Forms\Components\DatePicker::make('sale_date')
                                ->label('Tanggal')
                                ->disabled(),
                        ]),
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('payment_method')
                                ->label('Metode Pembayaran')
                                ->disabled(),
                            Forms\Components\TextInput::make('status')
                                ->label('Status')
                                ->disabled(),
                        ]),
                    ]),

                Forms\Components\Section::make('Detail Produk')
                    ->schema([
                        Forms\Components\Repeater::make('details')
                            ->relationship()
                            ->schema([
                                Forms\Components\Select::make('product_id')
                                    ->label('Produk')
                                    ->relationship('product', 'name')
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->columnSpan(4),
                                Forms\Components\TextInput::make('quantity')
                                    ->label('Jumlah')
                                    ->numeric()
                                    ->disabled()
                                    ->columnSpan(2),
                                Forms\Components\TextInput::make('unit_price')
                                    ->label('Harga Satuan')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled()
                                    ->columnSpan(2),
                                Forms\Components\TextInput::make('total_price')
                                    ->label('Total Harga')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled()
                                    ->columnSpan(2),
                            ])
                            ->columns(10)
                            ->addable(false)
                            ->deletable(false)
                            ->reorderable(false),
                    ]),

                Forms\Components\Section::make('Ringkasan')
                    ->schema([
                        Forms\Components\Grid::make(4)->schema([
                            Forms\Components\TextInput::make('subtotal')
                                ->label('Subtotal')
                                ->numeric()
                                ->prefix('Rp')
                                ->disabled(),
                            Forms\Components\TextInput::make('discount_amount')
                                ->label('Diskon (%)')
                                ->numeric()
                                ->suffix('%')
                                ->disabled(),
                            Forms\Components\TextInput::make('tax_amount')
                                ->label('Pajak (%)')
                                ->numeric()
                                ->suffix('%')
                                ->disabled(),
                            Forms\Components\TextInput::make('total_amount')
                                ->label('Total Akhir')
                                ->numeric()
                                ->prefix('Rp')
                                ->disabled(),
                        ]),
                    ]),

                Forms\Components\Section::make('Catatan')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('Keterangan')
                            ->disabled(),
                    ]),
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
                Tables\Columns\TextColumn::make('products')
                    ->label('Produk')
                    ->getStateUsing(fn($record) => $record->details()->with('product')->get()->pluck('product.name')->implode(', '))
                    ->toggleable()
                    ->limit(40)
                    ->tooltip(fn($record) => $record->details()->with('product')->get()->pluck('product.name')->implode(', ')),
                Tables\Columns\TextColumn::make('details_count')
                    ->label('Jml Item')
                    ->counts('details')
                    ->badge()
                    ->color('info'),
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
                Tables\Actions\ViewAction::make()->label('Lihat'),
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
