<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductSalesResource\Pages;
use App\Models\Sale;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Hidden;

class ProductSalesResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'Manajemen Penjualan';
    protected static ?string $pluralLabel = 'Penjualan Produk';

    /**
     * Fungsi helper untuk menghitung total pembayaran.
     */
    private static function calculateTotal(callable $set, callable $get): void
{
    $subtotal = (float) ($get('subtotal') ?? 0);
    $discount = (float) ($get('discount_amount') ?? 0);
    $tax      = (float) ($get('tax_amount') ?? 0);

    $set('total_amount', $subtotal - $discount + $tax);
}


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('cooperation_id')
                    ->default(fn() => auth()->user()->cooperation_id)
                    ->required(),

                Forms\Components\TextInput::make('sale_number')
                    ->label('Nomor Penjualan')
                    ->default(fn () => 'SALE-' . now()->format('YmdHis'))
                    ->required()
                    ->unique(ignoreRecord: true),

                Forms\Components\DatePicker::make('sale_date')
                    ->label('Tanggal Penjualan')
                    ->required(),

                Forms\Components\TextInput::make('customer_name')
                    ->label('Nama Pelanggan')
                    ->required(),

                Forms\Components\TextInput::make('subtotal')
                    ->label('Subtotal')
                    ->numeric()
                    ->default(0)
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set, callable $get) =>
                        self::calculateTotal($set, $get)
                    )
                    ->required(),

                Forms\Components\TextInput::make('discount_amount')
                    ->label('Jumlah Diskon')
                    ->numeric()
                    ->default(0)
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set, callable $get) =>
    self::calculateTotal($set, $get)
            ),


                Forms\Components\TextInput::make('tax_amount')
                    ->label('Jumlah Pajak')
                    ->numeric()
                    ->default(0)
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set, callable $get) =>
    self::calculateTotal($set, $get)
        ),


                Forms\Components\TextInput::make('total_amount')
                    ->label('Total Pembayaran')
                    ->numeric()
                    ->default(0)
                    ->disabled()
                    ->dehydrated()
                    ->required(),

                Forms\Components\Select::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'cash' => 'Tunai',
                        'credit' => 'Kredit',
                        'transfer' => 'Transfer Bank',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('processed_by')
                    ->label('Diproses Oleh')
                    ->default(auth()->user()->name)
                    ->disabled(),

                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Menunggu',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->default('pending'),

                Forms\Components\Textarea::make('notes')
                    ->label('Catatan')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sale_number')
                    ->label('Nomor Penjualan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Nama Pelanggan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sale_date')
                    ->label('Tanggal Penjualan')
                    ->date(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total Pembayaran')
                    ->money('idr', true),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'primary' => 'pending',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ])
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'pending' => 'Menunggu',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => $state,
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductSales::route('/'),
            'create' => Pages\CreateProductSales::route('/create'),
            'edit' => Pages\EditProductSales::route('/{record}/edit'),
        ];
    }
}
