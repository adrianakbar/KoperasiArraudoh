<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Forms\Concerns\InteractsWithForms;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\LoanType;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LoanReport extends Page implements Tables\Contracts\HasTable, Forms\Contracts\HasForms
{
    use InteractsWithTable, InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Laporan Pinjaman & Cicilan';
    protected static ?string $navigationGroup = 'Laporan';
    protected static string $view = 'filament.pages.loan-report';
    protected static ?string $title = 'Laporan Pinjaman & Cicilan';

    public $activeTab = 'loans';

    public static function getNavigationGroup(): ?string
    {
        // Group under 'Laporan' for Bendahara and other panels; hide group for Kepala Yayasan
        $panelId = \Filament\Facades\Filament::getCurrentPanel()?->getId();
        return $panelId === 'kepalayayasan' ? null : 'Laporan';
    }

    public function table(Table $table): Table
    {
        if ($this->activeTab === 'loans') {
            return $this->loansTable($table);
        } else {
            return $this->paymentsTable($table);
        }
    }

    protected function loansTable(Table $table): Table
    {
        return $table
            ->query(Loan::query()->where('cooperation_id', Auth::user()->cooperation_id))
            ->columns([
                Tables\Columns\TextColumn::make('loan_number')
                    ->label('No. Pinjaman')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Anggota')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.member_number')
                    ->label('No. Anggota')
                    ->searchable(),
                Tables\Columns\TextColumn::make('loanType.name')
                    ->label('Jenis Pinjaman'),
                Tables\Columns\TextColumn::make('principal_amount')
                    ->label('Jumlah Pinjaman')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('interest_rate')
                    ->label('Bunga (%)')
                    ->formatStateUsing(fn ($state) => number_format($state, 2) . '%'),
                Tables\Columns\TextColumn::make('tenor_months')
                    ->label('Tenor (Bulan)')
                    ->sortable(),
                Tables\Columns\TextColumn::make('monthly_payment')
                    ->label('Cicilan/Bulan')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('remaining_balance')
                    ->label('Sisa Pinjaman')
                    ->money('IDR')
                    ->color(fn ($state) => $state > 0 ? 'danger' : 'success'),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'primary' => 'active',
                        'gray' => 'completed',
                        'danger' => 'rejected',
                    ])
                    ->formatStateUsing(function ($state) {
                        return match($state) {
                            'pending' => 'Pending',
                            'approved' => 'Disetujui',
                            'active' => 'Aktif',
                            'completed' => 'Lunas',
                            'rejected' => 'Ditolak',
                            default => $state,
                        };
                    }),
                Tables\Columns\TextColumn::make('disbursement_date')
                    ->label('Tgl Pencairan')
                    ->date('d/m/Y'),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Jatuh Tempo')
                    ->date('d/m/Y'),
            ])
            ->filters([
                Filter::make('periode_pencairan')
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
                                fn (Builder $query, $date): Builder => $query->whereDate('disbursement_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('disbursement_date', '<=', $date),
                            );
                    }),
                Filter::make('jenis_pinjaman')
                    ->form([
                        Select::make('loan_type_id')
                            ->label('Jenis Pinjaman')
                            ->options(LoanType::all()->pluck('name', 'id'))
                            ->placeholder('Semua Jenis'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['loan_type_id'],
                            fn (Builder $query, $typeId): Builder => $query->where('loan_type_id', $typeId),
                        );
                    }),
                Filter::make('status')
                    ->form([
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Disetujui',
                                'active' => 'Aktif',
                                'completed' => 'Lunas',
                                'rejected' => 'Ditolak',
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
            ->defaultSort('disbursement_date', 'desc');
    }

    protected function paymentsTable(Table $table): Table
    {
        return $table
            ->query(LoanPayment::query()->whereHas('loan', function ($query) {
                $query->where('cooperation_id', Auth::user()->cooperation_id);
            }))
            ->columns([
                Tables\Columns\TextColumn::make('payment_date')
                    ->label('Tanggal Bayar')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_number')
                    ->label('No. Pembayaran')
                    ->searchable(),
                Tables\Columns\TextColumn::make('loan.loan_number')
                    ->label('No. Pinjaman')
                    ->searchable(),
                Tables\Columns\TextColumn::make('loan.user.name')
                    ->label('Nama Anggota')
                    ->searchable(),
                Tables\Columns\TextColumn::make('installment_number')
                    ->label('Cicilan Ke-')
                    ->sortable(),
                Tables\Columns\TextColumn::make('principal_amount')
                    ->label('Pokok')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('interest_amount')
                    ->label('Bunga')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total Bayar')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('remaining_balance')
                    ->label('Sisa Pinjaman')
                    ->money('IDR'),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'paid',
                        'warning' => 'pending',
                        'danger' => 'overdue',
                    ])
                    ->formatStateUsing(function ($state) {
                        return match($state) {
                            'paid' => 'Lunas',
                            'pending' => 'Pending',
                            'overdue' => 'Terlambat',
                            default => $state,
                        };
                    }),
            ])
            ->filters([
                Filter::make('periode_bayar')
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
                                fn (Builder $query, $date): Builder => $query->whereDate('payment_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('payment_date', '<=', $date),
                            );
                    }),
                Filter::make('status_bayar')
                    ->form([
                        Select::make('status')
                            ->label('Status Pembayaran')
                            ->options([
                                'paid' => 'Lunas',
                                'pending' => 'Pending',
                                'overdue' => 'Terlambat',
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
            ->defaultSort('payment_date', 'desc');
    }

    public function getTableQuery(): Builder
    {
        if ($this->activeTab === 'loans') {
            return Loan::query()->where('cooperation_id', Auth::user()->cooperation_id);
        } else {
            return LoanPayment::query()->whereHas('loan', function ($query) {
                $query->where('cooperation_id', Auth::user()->cooperation_id);
            });
        }
    }

    public function setActiveTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetTable();
    }

    public function getTitle(): string
    {
        return 'Laporan Pinjaman & Cicilan';
    }
}
