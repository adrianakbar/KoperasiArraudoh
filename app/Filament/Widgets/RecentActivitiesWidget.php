<?php

namespace App\Filament\Widgets;

use App\Models\ActivityLog;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class RecentActivitiesWidget extends BaseWidget
{
    protected static ?string $heading = 'Aktivitas Terbaru';

    protected int | string | array $columnSpan = 'full';

    protected function getTableQuery(): Builder
    {
        $cooperationId = Auth::user()?->cooperation_id;

        return ActivityLog::query()
            ->when($cooperationId, fn ($query) => $query->forCooperation($cooperationId))
            ->with('user')
            ->latest('created_at')
            ->limit(10);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('created_at')
                ->label('Waktu')
                ->dateTime('H:i:s')
                ->since()
                ->sortable(),

            Tables\Columns\TextColumn::make('user.name')
                ->label('Pengguna')
                ->searchable(),

            Tables\Columns\TextColumn::make('action')
                ->label('Aksi')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'create' => 'success',
                    'update' => 'warning',
                    'delete' => 'danger',
                    'login' => 'info',
                    'logout' => 'gray',
                    'view' => 'primary',
                    default => 'secondary',
                }),

            Tables\Columns\TextColumn::make('module')
                ->label('Modul')
                ->badge()
                ->color('primary'),

            Tables\Columns\TextColumn::make('description')
                ->label('Deskripsi')
                ->limit(50)
                ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                    $state = $column->getState();
                    if (strlen($state) <= 50) {
                        return null;
                    }
                    return $state;
                }),

            Tables\Columns\TextColumn::make('ip_address')
                ->label('IP')
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    protected function getTableActions(): array
    {
        return [];
    }

    public function getTableRecordsPerPageSelectOptions(): array
    {
        return [5, 10, 15];
    }

    public function getDefaultTableRecordsPerPageSelectOption(): int
    {
        return 10;
    }
}
