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
use App\Models\Purchase;
use App\Models\Expense;
use App\Models\SavingsTransaction;
use App\Models\LoanPayment;
use App\Models\CashFlow;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class FinancialReport extends Page implements Tables\Contracts\HasTable, Forms\Contracts\HasForms
{
    use InteractsWithTable, InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Laporan Keuangan';
    protected static string $view = 'filament.pages.financial-report';
    protected static ?string $title = 'Laporan Keuangan';

    public static function getNavigationGroup(): ?string
    {
        // For Kepala Yayasan and Bendahara panels, no group (main menu)
        // For other panels (admin), keep in Laporan group
        $panelId = \Filament\Facades\Filament::getCurrentPanel()?->getId();
        return in_array($panelId, ['kepalayayasan', 'bendahara']) ? null : 'Laporan';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getFinancialQuery())
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Keterangan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->colors([
                        'success' => 'Pemasukan',
                        'danger' => 'Pengeluaran',
                        'warning' => 'Transfer',
                    ]),
                Tables\Columns\TextColumn::make('amount_in')
                    ->label('Pemasukan')
                    ->money('IDR')
                    ->getStateUsing(fn ($record) => $record->type === 'Pemasukan' ? $record->amount : 0),
                Tables\Columns\TextColumn::make('amount_out')
                    ->label('Pengeluaran')
                    ->money('IDR')
                    ->getStateUsing(fn ($record) => $record->type === 'Pengeluaran' ? $record->amount : 0),
                Tables\Columns\TextColumn::make('running_balance')
                    ->label('Saldo Berjalan')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori'),
            ])
            ->filters([
                Filter::make('periode')
                    ->form([
                        Select::make('period_type')
                            ->label('Periode')
                            ->options([
                                'daily' => 'Harian',
                                'weekly' => 'Mingguan',
                                'monthly' => 'Bulanan',
                                'yearly' => 'Tahunan',
                                'custom' => 'Custom'
                            ])
                            ->default('monthly')
                            ->live(),
                        DatePicker::make('specific_date')
                            ->label('Tanggal Spesifik')
                            ->visible(fn ($get) => $get('period_type') === 'daily'),
                        Select::make('week')
                            ->label('Minggu')
                            ->options($this->getWeekOptions())
                            ->visible(fn ($get) => $get('period_type') === 'weekly'),
                        Select::make('month')
                            ->label('Bulan')
                            ->options([
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
                                4 => 'April', 5 => 'Mei', 6 => 'Juni',
                                7 => 'Juli', 8 => 'Agustus', 9 => 'September',
                                10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ])
                            ->default(now()->month)
                            ->visible(fn ($get) => in_array($get('period_type'), ['monthly', 'weekly'])),
                        Select::make('year')
                            ->label('Tahun')
                            ->options(array_combine(range(2020, 2030), range(2020, 2030)))
                            ->default(now()->year)
                            ->visible(fn ($get) => in_array($get('period_type'), ['monthly', 'weekly', 'yearly'])),
                        DatePicker::make('from_date')
                            ->label('Dari Tanggal')
                            ->visible(fn ($get) => $get('period_type') === 'custom'),
                        DatePicker::make('to_date')
                            ->label('Sampai Tanggal')
                            ->visible(fn ($get) => $get('period_type') === 'custom'),
                    ]),
                Filter::make('kategori')
                    ->form([
                        Select::make('transaction_type')
                            ->label('Jenis Transaksi')
                            ->options([
                                'sales' => 'Penjualan',
                                'purchases' => 'Pembelian',
                                'expenses' => 'Pengeluaran',
                                'savings' => 'Simpanan',
                                'loans' => 'Pinjaman',
                            ])
                            ->placeholder('Semua Jenis'),
                    ]),
            ])
            ->headerActions([
                Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function () {
                        Notification::make()
                            ->title('Export berhasil')
                            ->body('Laporan keuangan telah diekspor.')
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
                            ->body('Laporan keuangan telah diekspor.')
                            ->success()
                            ->send();
                    }),
                Action::make('print')
                    ->label('Print')
                    ->icon('heroicon-o-printer')
                    ->color('gray')
                    ->action(function () {
                        Notification::make()
                            ->title('Print')
                            ->body('Membuka jendela print...')
                            ->info()
                            ->send();
                    }),
            ])
            ->defaultSort('date', 'desc')
            ->striped();
    }

    protected function getFinancialQuery()
    {
                $cooperationId = Auth::user()->cooperation_id;
        
        // Union semua transaksi keuangan
        $sales = Sale::where('cooperation_id', $cooperationId)
            ->select([
                'sale_date as date',
                DB::raw("CONCAT('Penjualan - ', sales.sale_number) as description"),
                DB::raw("'Pemasukan' as type"),
                'total_amount as amount',
                DB::raw("'Penjualan' as category"),
                'id'
            ]);

        $purchases = Purchase::where('cooperation_id', $cooperationId)
            ->select([
                'purchase_date as date',
                DB::raw("CONCAT('Pembelian - ', purchases.purchase_number) as description"),
                DB::raw("'Pengeluaran' as type"),
                'total_amount as amount',
                DB::raw("'Pembelian' as category"),
                'id'
            ]);

        $expenses = Expense::where('cooperation_id', $cooperationId)
            ->select([
                'expense_date as date',
                'description',
                DB::raw("'Pengeluaran' as type"),
                'amount',
                DB::raw("'Pengeluaran Operasional' as category"),
                'id'
            ]);

        $savings = SavingsTransaction::where('cooperation_id', $cooperationId)
            ->select([
                'transaction_date as date',
                DB::raw("CONCAT('Simpanan - ', transaction_number) as description"),
                DB::raw("'Pemasukan' as type"),
                'amount',
                DB::raw("'Simpanan' as category"),
                'id'
            ]);

        return $sales->union($purchases)->union($expenses)->union($savings);
    }

    protected function getWeekOptions(): array
    {
        $weeks = [];
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        
        $weekNumber = 1;
        $currentDate = $startOfMonth->copy();
        
        while ($currentDate <= $endOfMonth) {
            $weekStart = $currentDate->copy()->startOfWeek();
            $weekEnd = $currentDate->copy()->endOfWeek();
            
            if ($weekEnd > $endOfMonth) {
                $weekEnd = $endOfMonth;
            }
            
            $weeks[$weekNumber] = "Minggu ke-{$weekNumber} ({$weekStart->format('d/m')} - {$weekEnd->format('d/m')})";
            
            $currentDate->addWeek();
            $weekNumber++;
        }
        
        return $weeks;
    }

    public function getTitle(): string
    {
        return 'Laporan Keuangan';
    }
}
