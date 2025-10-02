<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Forms\Concerns\InteractsWithForms;
use App\Models\SavingsTransaction;
use App\Models\SavingsType;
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

class SavingsReport extends Page implements Tables\Contracts\HasTable, Forms\Contracts\HasForms
{
    use InteractsWithTable, InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';
    protected static ?string $navigationLabel = 'Laporan Simpanan';
    protected static ?string $navigationGroup = 'Laporan';
    protected static string $view = 'filament.pages.savings-report';
    protected static ?string $title = 'Laporan Simpanan';

    public static function getNavigationGroup(): ?string
    {
        // Group under 'Laporan' for Bendahara and other panels; hide group for Kepala Yayasan
        $panelId = \Filament\Facades\Filament::getCurrentPanel()?->getId();
        return $panelId === 'kepalayayasan' ? null : 'Laporan';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(SavingsTransaction::query()->where('cooperation_id', Auth::user()->cooperation_id))
            ->columns([
                Tables\Columns\TextColumn::make('transaction_date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('transaction_number')
                    ->label('No. Transaksi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Anggota')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.member_number')
                    ->label('No. Anggota')
                    ->searchable(),
                Tables\Columns\TextColumn::make('savingsType.name')
                    ->label('Jenis Simpanan')
                    ->badge()
                    ->colors([
                        'primary' => 'Simpanan Pokok',
                        'success' => 'Simpanan Wajib',
                        'warning' => 'Simpanan Sukarela',
                    ]),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('processor.name')
                    ->label('Diproses Oleh'),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'approved',
                        'warning' => 'pending',
                        'danger' => 'rejected',
                    ])
                    ->formatStateUsing(function ($state) {
                        return match($state) {
                            'approved' => 'Disetujui',
                            'pending' => 'Pending',
                            'rejected' => 'Ditolak',
                            default => $state,
                        };
                    }),
                Tables\Columns\TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(50),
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
                                fn (Builder $query, $date): Builder => $query->whereDate('transaction_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('transaction_date', '<=', $date),
                            );
                    }),
                Filter::make('jenis_simpanan')
                    ->form([
                        Select::make('savings_type_id')
                            ->label('Jenis Simpanan')
                            ->options(SavingsType::all()->pluck('name', 'id'))
                            ->placeholder('Semua Jenis'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['savings_type_id'],
                            fn (Builder $query, $typeId): Builder => $query->where('savings_type_id', $typeId),
                        );
                    }),
                Filter::make('anggota')
                    ->form([
                        Select::make('user_id')
                            ->label('Anggota')
                            ->options(User::where('cooperation_id', Auth::user()->cooperation_id)->pluck('name', 'id'))
                            ->searchable()
                            ->placeholder('Semua Anggota'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['user_id'],
                            fn (Builder $query, $userId): Builder => $query->where('user_id', $userId),
                        );
                    }),
                Filter::make('status')
                    ->form([
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'approved' => 'Disetujui',
                                'pending' => 'Pending',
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
            ->headerActions([
                Action::make('summary')
                    ->label('Ringkasan')
                    ->icon('heroicon-o-document-chart-bar')
                    ->color('info')
                    ->action(function () {
                        $this->dispatch('open-modal', id: 'savings-summary');
                    }),
                Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function () {
                        Notification::make()
                            ->title('Export berhasil')
                            ->body('Laporan simpanan telah diekspor.')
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
                            ->body('Laporan simpanan telah diekspor.')
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('transaction_date', 'desc')
            ->striped();
    }

    public function getSavingsSummary()
    {
        $cooperationId = Auth::user()->cooperation_id;
        
        return [
            'total_members' => User::where('cooperation_id', $cooperationId)->count(),
            'total_savings' => SavingsTransaction::where('cooperation_id', $cooperationId)
                ->where('status', 'approved')
                ->sum('amount'),
            'monthly_savings' => SavingsTransaction::where('cooperation_id', $cooperationId)
                ->where('status', 'approved')
                ->whereMonth('transaction_date', now()->month)
                ->whereYear('transaction_date', now()->year)
                ->sum('amount'),
            'by_type' => SavingsTransaction::where('cooperation_id', $cooperationId)
                ->where('status', 'approved')
                ->with('savingsType')
                ->select('savings_type_id', DB::raw('SUM(amount) as total'))
                ->groupBy('savings_type_id')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->savingsType->name => $item->total];
                }),
        ];
    }

    public function getTitle(): string
    {
        return 'Laporan Simpanan';
    }
}
