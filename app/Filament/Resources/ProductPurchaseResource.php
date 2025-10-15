<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductPurchaseResource\Pages;
use App\Models\Product;
use App\Models\Purchase;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductPurchaseResource extends Resource
{
    protected static ?string $model = Purchase::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $modelLabel = 'Pembelian Produk';
    protected static ?string $pluralModelLabel = 'Daftar Pembelian Produk';

    public static function getNavigationGroup(): ?string
    {
        return 'Barang & Inventaris';
    }

    public static function getNavigationLabel(): string
    {
        return 'Pembelian Produk';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Informasi Umum')->schema([
                Grid::make(2)->schema([
                    TextInput::make('purchase_number')
                        ->label('Nomor Pembelian')
                        ->default('Nomor Pembelian Otomatis')
                        ->readonly()
                        ->disabled()
                        ->dehydrated(false),

                    TextInput::make('invoice_number')
                        ->label('Nomor Faktur (dari Supplier)')
                        ->nullable(),
                ]),

                Grid::make(2)->schema([
                    Select::make('supplier_id')
                        ->relationship('supplier', 'name')
                        ->searchable()
                        ->preload()
                        ->nullable(),

                    DatePicker::make('purchase_date')
                        ->label('Tanggal Pembelian')
                        ->default(now())
                        ->required(),
                ]),
            ]),

            Section::make('Detail Produk')->schema([
                Repeater::make('details')
                    ->relationship()
                    ->schema([
                        Select::make('product_id')
                            ->label('Produk')
                            ->options(Product::query()->pluck('name', 'id'))
                            ->required()->reactive()->searchable()
                            ->afterStateUpdated(fn($state, Set $set) => $set('unit_price', Product::find($state)?->purchase_price ?? 0))
                            ->columnSpan(4),

                        TextInput::make('quantity')
                            ->label('Jumlah')
                            ->numeric()->required()->default(1)->live(onBlur: true)
                            ->extraInputAttributes(['onkeypress' => 'if(event.keyCode == 13) { event.preventDefault(); this.blur(); }'])
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::updateDetailTotal($get, $set);
                                self::updateTotals($get, $set);
                            })
                            ->columnSpan(2),

                        TextInput::make('unit_price')
                            ->label('Harga Satuan')
                            ->numeric()->required()->prefix('Rp')->live(onBlur: true)
                            ->extraInputAttributes(['onkeypress' => 'if(event.keyCode == 13) { event.preventDefault(); this.blur(); }'])
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::updateDetailTotal($get, $set);
                                self::updateTotals($get, $set);
                            })
                            ->columnSpan(2),

                        TextInput::make('total_price')
                            ->label('Total Harga')
                            ->numeric()->prefix('Rp')->readonly()
                            ->default(0)->dehydrated(true)
                            ->columnSpan(2),
                    ])
                    ->columns(10)
                    ->addActionLabel('Tambah Item')
                    ->deleteAction(fn($action) => $action->after(fn(Get $get, Set $set) => self::updateTotals($get, $set))),
            ]),

            Section::make('Ringkasan & Status')->schema([
                Grid::make(3)->schema([
                    TextInput::make('tax_amount')->label('Pajak')->numeric()->prefix('Rp')->live(onBlur: true)
                        ->default(0)->dehydrated(true)
                        ->extraInputAttributes(['onkeypress' => 'if(event.keyCode == 13) { event.preventDefault(); this.blur(); }'])
                        ->afterStateUpdated(fn(Get $get, Set $set) => self::updateTotals($get, $set)),
                    TextInput::make('discount_amount')->label('Diskon')->numeric()->prefix('Rp')->live(onBlur: true)
                        ->default(0)->dehydrated(true)
                        ->extraInputAttributes(['onkeypress' => 'if(event.keyCode == 13) { event.preventDefault(); this.blur(); }'])
                        ->afterStateUpdated(fn(Get $get, Set $set) => self::updateTotals($get, $set)),
                    TextInput::make('total_amount')->label('Subtotal')->numeric()->prefix('Rp')->readonly()
                        ->default(0)->dehydrated(true),
                ]),
                TextInput::make('grand_total')->label('Grand Total')->numeric()->prefix('Rp')->readonly()
                    ->default(0)->dehydrated(true),

                Select::make('status')
                    ->options([
                        'pending' => 'Dalam Proses',
                        'received' => 'Diterima',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->required()
                    ->default('pending'),
            ]),

            Section::make('Catatan Tambahan')->schema([
                Textarea::make('notes')->label(false),
            ]),

            Hidden::make('cooperation_id')->default(fn() => Auth::user()?->cooperation_id ?? 1),
        ]);
    }

    public static function updateDetailTotal(Get $get, Set $set): void
    {
        $set('total_price', floatval($get('quantity')) * floatval($get('unit_price')));
    }
    public static function updateTotals(Get $get, Set $set): void
    {
        $items = $get('details') ?? [];
        $subtotal = array_reduce($items, fn($carry, $item) => $carry + ($item['total_price'] ?? 0), 0);
        $set('total_amount', $subtotal);
        $tax = floatval($get('tax_amount') ?? 0);
        $discount = floatval($get('discount_amount') ?? 0);
        $set('grand_total', $subtotal + $tax - $discount);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('purchase_number')->label('Nomor Pembelian')->searchable()->sortable(),
                TextColumn::make('supplier.name')->label('Supplier')->searchable()->sortable(),
                TextColumn::make('purchase_date')->label('Tanggal')->date('d M Y')->sortable(),
                TextColumn::make('details_count')
                    ->label('Jml Item')
                    ->counts('details')
                    ->badge()
                    ->color('info'),
                TextColumn::make('grand_total')->label('Grand Total')->money('IDR')->sortable(),

                BadgeColumn::make('status')
                    ->formatStateUsing(function (string $state): string {
                        return match ($state) {
                            'pending' => 'Diproses',
                            'received' => 'Diterima',
                            'cancelled' => 'Dibatalkan',
                            default => $state,
                        };
                    })
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'received',
                        'danger' => 'cancelled',
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status Pembelian')
                    ->options([
                        'pending' => 'Dalam Proses',
                        'received' => 'Diterima',
                        'cancelled' => 'Dibatalkan',
                    ]),
                Tables\Filters\Filter::make('pending_purchases')
                    ->label('⏳ Menunggu Penerimaan')
                    ->query(fn($query) => $query->where('status', 'pending'))
                    ->toggle(),
            ])
            ->actions([
                Tables\Actions\Action::make('mark_received')
                    ->label('Terima Barang')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Penerimaan Barang')
                    ->modalDescription('Apakah Anda yakin ingin menandai pembelian ini sebagai diterima? Stok produk akan otomatis bertambah.')
                    ->action(function ($record) {
                        // Update status pembelian
                        $record->update(['status' => 'received']);

                        // Update Expense terkait
                        \App\Models\Expense::where('receipt_number', $record->invoice_number)
                            ->update([
                                'status' => 'approved',
                                'notes'  => "Pengeluaran disetujui otomatis setelah barang diterima untuk {$record->purchase_number}",
                            ]);

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Pembelian berhasil diterima!')
                            ->body('Stok produk dan data pengeluaran telah diperbarui otomatis.')
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make()->label('Lihat')
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductPurchases::route('/'),
            'create' => Pages\CreateProductPurchase::route('/create'),
            'edit' => Pages\EditProductPurchase::route('/{record}/edit'),
        ];
    }
}
