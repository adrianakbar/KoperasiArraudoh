<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LoanResource\Pages;
use App\Filament\Resources\LoanResource\RelationManagers\PaymentsRelationManager;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\LoanType;
use App\Models\User;
use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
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
use Illuminate\Support\Number as SupportNumber;
use Illuminate\Support\Str;

class LoanResource extends Resource
{
    protected static ?string $model = Loan::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $pluralModelLabel = 'Daftar Pinjaman';
    protected static ?string $navigationLabel = 'Data Pinjaman';
    protected static ?string $navigationGroup = 'Transaksi';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Informasi Peminjam & Jenis Pinjaman')->schema([
                Grid::make(2)->schema([
                    TextInput::make('loan_number')->label('Nomor Pinjaman')
                        ->default('Akan dibuat otomatis')->readonly()->disabled()->dehydrated(false),
                    Select::make('user_id')->label('Nama Peminjam')
                        ->relationship('user', 'name')->searchable()->preload()->required(),
                ]),
                Select::make('loan_type_id')->label('Jenis Pinjaman')
                    ->relationship('loanType', 'name')->reactive()
                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                        $loanType = LoanType::find($state);
                        if ($loanType) {
                            $set('interest_rate', $loanType->interest_rate);
                        }
                        $get('principal_amount');
                        $get('tenor_months');
                        self::updateCalculations($get, $set);
                    })
                    ->required(),
            ]),

            Section::make('Detail & Kalkulasi Pinjaman')->schema([
                Grid::make(3)->schema([
                    TextInput::make('principal_amount')->label('Pokok Pinjaman')
                        ->numeric()->prefix('Rp')->required()->live(onBlur: true)
                        ->afterStateUpdated(fn(Get $get, Set $set) => self::updateCalculations($get, $set))
                        ->rules([
                            fn(Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
                                $loanTypeId = $get('loan_type_id');
                                if (!$loanTypeId) return;

                                $loanType = LoanType::find($loanTypeId);
                                if ($value > $loanType->max_amount) {
                                    $fail("Pokok pinjaman tidak boleh melebihi batas maksimal: " . SupportNumber::currency($loanType->max_amount, 'IDR'));
                                }
                            },
                        ]),
                    TextInput::make('interest_rate')->label('Suku Bunga (% per tahun)')
                        ->numeric()->suffix('%')->required()->live(onBlur: true)
                        ->afterStateUpdated(fn(Get $get, Set $set) => self::updateCalculations($get, $set)),
                    TextInput::make('tenor_months')->label('Tenor (Bulan)')
                        ->numeric()->suffix('Bulan')->required()->live(onBlur: true)
                        ->afterStateUpdated(fn(Get $get, Set $set) => self::updateCalculations($get, $set))
                        ->rules([
                            fn(Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
                                $loanTypeId = $get('loan_type_id');
                                if (!$loanTypeId) return;

                                $loanType = LoanType::find($loanTypeId);
                                if ($value > $loanType->max_tenor_months) {
                                    $fail("Tenor tidak boleh melebihi batas maksimal: {$loanType->max_tenor_months} bulan.");
                                }
                            },
                        ]),
                ]),
                Grid::make(3)->schema([
                    TextInput::make('monthly_payment')->label('Angsuran per Bulan')->numeric()->prefix('Rp')->readonly(),
                    TextInput::make('total_payment')->label('Total Pembayaran')->numeric()->prefix('Rp')->readonly(),
                    TextInput::make('remaining_balance')->label('Sisa Pinjaman')->numeric()->prefix('Rp')->readonly(),
                ]),
            ]),

            Section::make('Tanggal & Status')->schema([
                Grid::make(2)->schema([
                    DatePicker::make('application_date')->label('Tanggal Pengajuan')->default(now())->required(),
                    Select::make('status')
                        ->options([
                            'pending' => 'Pending',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                            'disbursed' => 'Dicairkan',
                            'active' => 'Aktif',
                            'completed' => 'Lunas',
                            'overdue' => 'Jatuh Tempo',
                        ])
                        ->required()->default('pending'),
                ])
            ]),
            Section::make('Tujuan & Catatan')->schema([
                Textarea::make('purpose')->label('Tujuan Pinjaman'),
                Textarea::make('notes')->label('Catatan Tambahan'),
            ]),
            Hidden::make('cooperation_id')->default(fn() => auth()->user()->cooperation_id),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('loan_number')->label('No. Pinjaman')->searchable()->sortable(),
                TextColumn::make('user.name')->label('Peminjam')->searchable()->sortable(),
                TextColumn::make('principal_amount')->label('Pokok Pinjaman')->money('IDR')->sortable(),
                TextColumn::make('remaining_balance')->label('Sisa Pinjaman')->money('IDR')->sortable(),
                TextColumn::make('application_date')->label('Tgl Pengajuan')->date('d M Y')->sortable(),
                BadgeColumn::make('status')
                    ->formatStateUsing(fn(string $state): string => Str::ucfirst($state))
                    ->colors([
                        'warning' => 'pending',
                        'success' => fn($state) => in_array($state, ['approved', 'disbursed', 'active', 'completed']),
                        'danger' => fn($state) => in_array($state, ['rejected', 'overdue']),
                    ]),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => ($record->status === 'pending') && (\Filament\Facades\Filament::getCurrentPanel()?->getId() === 'bendahara'))
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Persetujuan')
                    ->modalDescription('Setujui pengajuan pinjaman ini?')
                    ->action(function ($record) {
                        $record->update(['status' => 'approved']);
                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Pengajuan disetujui')
                            ->body("Pinjaman {$record->loan_number} telah disetujui.")
                            ->send();
                    }),
                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn($record) => ($record->status === 'pending') && (\Filament\Facades\Filament::getCurrentPanel()?->getId() === 'bendahara'))
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Penolakan')
                    ->modalDescription('Tolak pengajuan pinjaman ini?')
                    ->action(function ($record) {
                        $record->update(['status' => 'rejected']);
                        \Filament\Notifications\Notification::make()
                            ->danger()
                            ->title('Pengajuan ditolak')
                            ->body("Pinjaman {$record->loan_number} telah ditolak.")
                            ->send();
                    }),
                    Tables\Actions\ViewAction::make()->label('Detail'),
                    Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getRelations(): array
    {
        return [
            PaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLoans::route('/'),
            'create' => Pages\CreateLoan::route('/create'),
            'edit' => Pages\EditLoan::route('/{record}/edit'),
        ];
    }

    /**
     * Helper function to calculate loan details.
     * Menggunakan metode bunga flat.
     */
    public static function updateCalculations(Get $get, Set $set): void
    {
        $principal = floatval($get('principal_amount'));
        $interestRate = floatval($get('interest_rate'));
        $tenor = intval($get('tenor_months'));

        if ($principal > 0 && $interestRate > 0 && $tenor > 0) {
            $totalInterest = $principal * ($interestRate / 100) * ($tenor / 12);

            $totalPayment = round($principal + $totalInterest);
            $monthlyPayment = round($totalPayment / $tenor);

            $set('total_payment', $totalPayment);
            $set('monthly_payment', $monthlyPayment);
            $set('remaining_balance', $totalPayment);
        } else {
            $set('total_payment', 0);
            $set('monthly_payment', 0);
            $set('remaining_balance', 0);
        }
    }
}
