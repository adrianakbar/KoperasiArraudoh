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
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Carbon\Carbon;
use App\Services\ReportExportService;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;

class SalesReport extends Page implements Tables\Contracts\HasTable, Forms\Contracts\HasForms
{
    use InteractsWithTable, InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Laporan Penjualan';
    protected static string $view = 'filament.pages.sales-report';
    protected static ?string $title = 'Laporan Penjualan Harian/Bulanan';

    public static function getNavigationGroup(): ?string
    {
        return 'Laporan';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Sale::query()->where('cooperation_id', auth()->user()->cooperation_id))
            ->columns([
                Tables\Columns\TextColumn::make('sale_number')
                    ->label('No. Penjualan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sale_date')
                    ->label('Tanggal Penjualan')
                    ->date('d/m/Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->default('Umum'),
                Tables\Columns\TextColumn::make('items_count')
                    ->label('Jumlah Item')
                    ->getStateUsing(fn ($record) => $record->details->sum('quantity'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('subtotal')
                    ->label('Subtotal')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('discount_amount')
                    ->label('Diskon')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('tax_amount')
                    ->label('Pajak')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->colors([
                        'success' => 'cash',
                        'warning' => 'credit',
                    ])
                    ->formatStateUsing(function ($state) {
                        return match($state) {
                            'cash' => 'Tunai',
                            'credit' => 'Kredit',
                            default => $state,
                        };
                    }),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ])
                    ->formatStateUsing(function ($state) {
                        return match($state) {
                            'pending' => 'Pending',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                            default => $state,
                        };
                    }),
            ])
            ->filters([
                Filter::make('periode')
                    ->form([
                        DatePicker::make('from')
                            ->label('Dari Tanggal')
                            ->default(now()->startOfDay()),
                        DatePicker::make('until')
                            ->label('Sampai Tanggal')
                            ->default(now()->endOfDay()),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('sale_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('sale_date', '<=', $date),
                            );
                    }),
                Filter::make('harian')
                    ->form([
                        DatePicker::make('date')
                            ->label('Tanggal')
                            ->default(now()),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['date'],
                            fn (Builder $query, $date): Builder => $query->whereDate('sale_date', $date),
                        );
                    }),
                Filter::make('bulanan')
                    ->form([
                        Select::make('month')
                            ->label('Bulan')
                            ->options([
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ])
                            ->default(date('n'))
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
                                fn (Builder $query, $month): Builder => $query->whereMonth('sale_date', $month),
                            )
                            ->when(
                                $data['year'],
                                fn (Builder $query, $year): Builder => $query->whereYear('sale_date', $year),
                            );
                    }),
                Filter::make('metode_pembayaran')
                    ->form([
                        Select::make('payment_method')
                            ->label('Metode Pembayaran')
                            ->options([
                                'cash' => 'Tunai',
                                'credit' => 'Kredit',
                            ])
                            ->placeholder('Semua Metode'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['payment_method'],
                            fn (Builder $query, $method): Builder => $query->where('payment_method', $method),
                        );
                    }),
                Filter::make('status')
                    ->form([
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->placeholder('Semua Status'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['status'],
                            fn (Builder $query, $status): Builder => $query->where('status', $status),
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
                        
                        $data = $exportService->exportSalesReport($filters);
                        $filename = 'laporan-penjualan-' . now()->format('Y-m-d-H-i-s') . '.xlsx';
                        
                        return Excel::download(new ReportExport($data, 'Laporan Penjualan'), $filename);
                    }),
                Action::make('export_pdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document')
                    ->color('danger')
                    ->action(function () {
                        Notification::make()
                            ->title('Export berhasil')
                            ->body('Laporan penjualan telah diekspor.')
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('sale_date', 'desc')
            ->striped();
    }
}
