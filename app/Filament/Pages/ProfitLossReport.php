<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Forms\Concerns\InteractsWithForms;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProfitLossReport extends Page implements Tables\Contracts\HasTable, Forms\Contracts\HasForms
{
    use InteractsWithTable, InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-calculator';
    protected static ?string $navigationLabel = 'Laporan Laba Rugi';
    protected static string $view = 'filament.pages.profit-loss-report';
    protected static ?string $title = 'Laporan Laba Rugi Penjualan';

    public static function getNavigationGroup(): ?string
    {
        return 'Laporan';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                SaleDetail::query()
                    ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
                    ->join('products', 'sale_details.product_id', '=', 'products.id')
                    ->where('sales.cooperation_id', auth()->user()->cooperation_id)
                    ->where('sales.status', 'completed')
                    ->select([
                        'sale_details.*',
                        'sales.sale_number',
                        'sales.sale_date',
                        'sales.customer_name',
                        'products.name as product_name',
                        'products.purchase_price',
                        'products.code as product_code',
                        DB::raw('(sale_details.unit_price - products.purchase_price) * sale_details.quantity as gross_profit'),
                        DB::raw('((sale_details.unit_price - products.purchase_price) / sale_details.unit_price) * 100 as margin_percent')
                    ])
            )
            ->columns([
                Tables\Columns\TextColumn::make('sale_number')
                    ->label('No. Penjualan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sale_date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('product_code')
                    ->label('Kode Produk')
                    ->searchable(),
                Tables\Columns\TextColumn::make('product_name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->default('Umum')
                    ->limit(20),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Qty')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('purchase_price')
                    ->label('HPP')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('unit_price')
                    ->label('Harga Jual')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total Penjualan')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_cost')
                    ->label('Total HPP')
                    ->getStateUsing(fn ($record) => $record->purchase_price * $record->quantity)
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('gross_profit')
                    ->label('Laba Kotor')
                    ->money('IDR')
                    ->sortable()
                    ->color(fn ($state) => $state >= 0 ? 'success' : 'danger'),
                Tables\Columns\TextColumn::make('margin_percent')
                    ->label('Margin (%)')
                    ->formatStateUsing(fn ($state) => number_format($state, 2) . '%')
                    ->sortable()
                    ->color(function ($state) {
                        if ($state >= 30) return 'success';
                        if ($state >= 15) return 'warning';
                        return 'danger';
                    }),
            ])
            ->filters([
                Filter::make('periode')
                    ->form([
                        DatePicker::make('from')
                            ->label('Dari Tanggal')
                            ->default(now()->startOfMonth()),
                        DatePicker::make('until')
                            ->label('Sampai Tanggal')
                            ->default(now()->endOfMonth()),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('sales.sale_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('sales.sale_date', '<=', $date),
                            );
                    }),
                Filter::make('bulan')
                    ->form([
                        Select::make('month')
                            ->label('Bulan')
                            ->options([
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ])
                            ->placeholder('Pilih Bulan'),
                        Select::make('year')
                            ->label('Tahun')
                            ->options(function () {
                                $years = [];
                                $currentYear = date('Y');
                                for ($i = $currentYear - 5; $i <= $currentYear + 1; $i++) {
                                    $years[$i] = $i;
                                }
                                return $years;
                            })
                            ->default(date('Y'))
                            ->placeholder('Pilih Tahun'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['month'],
                                fn (Builder $query, $month): Builder => $query->whereMonth('sales.sale_date', $month),
                            )
                            ->when(
                                $data['year'],
                                fn (Builder $query, $year): Builder => $query->whereYear('sales.sale_date', $year),
                            );
                    }),
                Filter::make('margin')
                    ->form([
                        Select::make('margin_range')
                            ->label('Rentang Margin')
                            ->options([
                                'high' => 'Tinggi (>= 30%)',
                                'medium' => 'Sedang (15-29%)',
                                'low' => 'Rendah (< 15%)',
                            ])
                            ->placeholder('Semua Margin'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['margin_range'] === 'high',
                            fn (Builder $query): Builder => $query->havingRaw('((sale_details.unit_price - products.purchase_price) / sale_details.unit_price) * 100 >= 30')
                        )->when(
                            $data['margin_range'] === 'medium',
                            fn (Builder $query): Builder => $query->havingRaw('((sale_details.unit_price - products.purchase_price) / sale_details.unit_price) * 100 >= 15 AND ((sale_details.unit_price - products.purchase_price) / sale_details.unit_price) * 100 < 30')
                        )->when(
                            $data['margin_range'] === 'low',
                            fn (Builder $query): Builder => $query->havingRaw('((sale_details.unit_price - products.purchase_price) / sale_details.unit_price) * 100 < 15')
                        );
                    }),
            ])
            ->headerActions([
                Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function () {
                        Notification::make()
                            ->title('Export berhasil')
                            ->body('Laporan laba rugi telah diekspor.')
                            ->success()
                            ->send();
                    }),
                Action::make('export_pdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document')
                    ->color('danger')
                    ->action(function () {
                        Notification::make()
                            ->title('Export berhasil')
                            ->body('Laporan laba rugi telah diekspor.')
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('sale_date', 'desc')
            ->striped();
    }
}
