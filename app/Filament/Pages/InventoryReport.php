<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Forms\Concerns\InteractsWithForms;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use App\Services\ReportExportService;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;

class InventoryReport extends Page implements Tables\Contracts\HasTable, Forms\Contracts\HasForms
{
    use InteractsWithTable, InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Laporan Inventaris';
    protected static string $view = 'filament.pages.inventory-report';
    protected static ?string $title = 'Laporan Persediaan Barang';

    public static function getNavigationGroup(): ?string
    {
        return 'Laporan';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Product::query()->where('cooperation_id', auth()->user()->cooperation_id))
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode Produk')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\ImageColumn::make('image_url')
                    ->disk('public')
                    ->circular()
                    ->label('Gambar'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable(),
                Tables\Columns\TextColumn::make('unit')
                    ->label('Satuan'),
                Tables\Columns\TextColumn::make('current_stock')
                    ->label('Stok Tersedia')
                    ->sortable()
                    ->color(fn ($record) => $record->current_stock <= $record->min_stock ? 'danger' : 'success'),
                Tables\Columns\TextColumn::make('min_stock')
                    ->label('Stok Minimum')
                    ->sortable(),
                Tables\Columns\TextColumn::make('purchase_price')
                    ->label('Harga Beli')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('selling_price')
                    ->label('Harga Jual')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('stock_value')
                    ->label('Nilai Stok')
                    ->getStateUsing(fn ($record) => $record->current_stock * $record->purchase_price)
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('stock_status')
                    ->label('Status Stok')
                    ->getStateUsing(function ($record) {
                        if ($record->current_stock <= 0) {
                            return 'Habis';
                        } elseif ($record->current_stock <= $record->min_stock) {
                            return 'Rendah';
                        } else {
                            return 'Normal';
                        }
                    })
                    ->colors([
                        'danger' => fn ($state) => in_array($state, ['Habis', 'Rendah']),
                        'success' => fn ($state) => $state === 'Normal',
                    ]),
                Tables\Columns\BadgeColumn::make('is_active')
                    ->label('Status Produk')
                    ->formatStateUsing(fn($state) => $state ? 'Aktif' : 'Tidak Aktif')
                    ->colors([
                        'success' => fn($state) => $state === true,
                        'danger' => fn($state) => $state === false,
                    ]),
            ])
            ->filters([
                Filter::make('kategori')
                    ->form([
                        Select::make('category_id')
                            ->label('Kategori')
                            ->options(ProductCategory::pluck('name', 'id'))
                            ->placeholder('Semua Kategori'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['category_id'],
                            fn (Builder $query, $categoryId): Builder => $query->where('product_category_id', $categoryId),
                        );
                    }),
                Filter::make('status_stok')
                    ->form([
                        Select::make('stock_status')
                            ->label('Status Stok')
                            ->options([
                                'low' => 'Stok Rendah',
                                'out' => 'Stok Habis',
                                'normal' => 'Stok Normal',
                            ])
                            ->placeholder('Semua Status'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['stock_status'] === 'low',
                            fn (Builder $query): Builder => $query->whereColumn('current_stock', '<=', 'min_stock')->where('current_stock', '>', 0)
                        )->when(
                            $data['stock_status'] === 'out',
                            fn (Builder $query): Builder => $query->where('current_stock', '<=', 0)
                        )->when(
                            $data['stock_status'] === 'normal',
                            fn (Builder $query): Builder => $query->whereColumn('current_stock', '>', 'min_stock')
                        );
                    }),
                Filter::make('status_produk')
                    ->form([
                        Select::make('is_active')
                            ->label('Status Produk')
                            ->options([
                                1 => 'Aktif',
                                0 => 'Tidak Aktif',
                            ])
                            ->placeholder('Semua Status'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            isset($data['is_active']),
                            fn (Builder $query): Builder => $query->where('is_active', $data['is_active']),
                        );
                    }),
            ])
            ->headerActions([
                Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function () {
                        $exportService = new ReportExportService();
                        $filters = $this->tableFilters ?? [];
                        
                        $data = $exportService->exportInventoryReport($filters);
                        $filename = 'laporan-inventaris-' . now()->format('Y-m-d-H-i-s') . '.xlsx';
                        
                        return Excel::download(new ReportExport($data, 'Laporan Inventaris'), $filename);
                    }),
                Action::make('export_pdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document')
                    ->color('danger')
                    ->action(function () {
                        Notification::make()
                            ->title('Export PDF')
                            ->body('Fitur export PDF akan segera tersedia.')
                            ->info()
                            ->send();
                    }),
            ])
            ->defaultSort('current_stock', 'asc');
    }
}
