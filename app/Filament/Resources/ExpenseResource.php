<?php

namespace App\Filament\Resources;

use App\Models\Expense;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use App\Filament\Resources\ExpenseResource\Pages;

class ExpenseResource extends Resource
{
    protected static ?string $model = Expense::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?string $label = 'Pengeluaran';
    protected static ?string $pluralLabel = 'Data Pengeluaran';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('cooperation_id')
                ->label('Koperasi')
                ->relationship('cooperation', 'name')
                ->required(),

            Select::make('expense_category_id')
                ->label('Kategori Pengeluaran')
                ->relationship('category', 'name')
                ->required(),

            TextInput::make('receipt_number')
                ->label('No. Kwitansi')
                ->maxLength(100)
                ->nullable(),

            TextInput::make('recipient')
                ->label('Penerima')
                ->maxLength(255),

            TextInput::make('amount')
                ->label('Jumlah')
                ->prefix('Rp')
                ->numeric()
                ->required(),

            DatePicker::make('expense_date')
                ->label('Tanggal Pengeluaran')
                ->default(now())
                ->required(),

            Select::make('processed_by')
                ->label('Diproses Oleh')
                ->relationship('processor', 'name')
                ->searchable(),

            Select::make('approved_by')
                ->label('Disetujui Oleh')
                ->relationship('approver', 'name')
                ->searchable(),

            Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Menunggu',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                ])
                ->default('pending'),

            Textarea::make('notes')
                ->label('Catatan Tambahan')
                ->maxLength(500),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('expense_date')
                ->label('Tanggal')
                ->date(),

            TextColumn::make('expense_number')
                ->label('No. Pengeluaran')
                ->searchable(),

            TextColumn::make('category.name')
                ->label('Kategori')
                ->sortable()
                ->searchable(),

            TextColumn::make('cooperation.name')
                ->label('Koperasi')
                ->sortable()
                ->searchable(),

            TextColumn::make('recipient')
                ->label('Penerima'),

            TextColumn::make('amount')
                ->label('Jumlah')
                ->money('IDR', true)
                ->sortable(),

            BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'warning' => 'pending',
                    'success' => 'approved',
                    'danger'  => 'rejected',
                ])
                ->formatStateUsing(fn($state) => match ($state) {
                    'pending' => 'Menunggu',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    default => $state,
                }),
        ])
            ->filters([
                Tables\Filters\SelectFilter::make('expense_category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Menunggu',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ]),
            ])
            ->emptyStateHeading('Data tidak ditemukan')
            ->emptyStateDescription('Belum ada data pengeluaran yang tersedia.')
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Lihat'),
                Tables\Actions\EditAction::make()
                    ->label('Edit'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus Terpilih'),
                ]),
            ])
            ->defaultSort('expense_date', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExpenses::route('/'),
            'create' => Pages\CreateExpense::route('/create'),
            'edit' => Pages\EditExpense::route('/{record}/edit'),
        ];
    }
}
