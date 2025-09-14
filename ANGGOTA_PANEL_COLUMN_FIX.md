# Fix: Column not found errors in Anggota Panel

## Problem
Error terjadi pada panel anggota karena menggunakan kolom yang tidak ada di database:
- `LoanResource` menggunakan kolom `loan_date` yang tidak ada
- `SavingResource` menggunakan kolom `transaction_type` dan `balance_after` yang tidak ada

## Root Cause
Resource files menggunakan kolom yang tidak sesuai dengan struktur database yang sebenarnya.

## Solution

### 1. Fixed LoanResource
**File:** `app/Filament/Resources/Anggota/LoanResource.php`

**Changes:**
- Mengganti kolom `loan_date` dengan `application_date` dan `disbursement_date`
- Mengubah default sort dari `loan_date` ke `application_date`

**Before:**
```php
Tables\Columns\TextColumn::make('loan_date')
    ->label('Tanggal Pinjaman')
    ->date('d M Y')
    ->sortable(),
// ...
->defaultSort('loan_date', 'desc')
```

**After:**
```php
Tables\Columns\TextColumn::make('application_date')
    ->label('Tanggal Pengajuan')
    ->date('d M Y')
    ->sortable(),
Tables\Columns\TextColumn::make('disbursement_date')
    ->label('Tanggal Pencairan')
    ->date('d M Y')
    ->sortable(),
// ...
->defaultSort('application_date', 'desc')
```

### 2. Fixed SavingResource
**File:** `app/Filament/Resources/Anggota/SavingResource.php`

**Changes:**
- Menghapus kolom `transaction_type` dan `balance_after` yang tidak ada
- Menambahkan kolom `status` yang sesuai dengan database
- Mengupdate filter untuk menggunakan status

**Before:**
```php
Tables\Columns\TextColumn::make('transaction_type')
    ->label('Jenis')
    ->badge(),
Tables\Columns\TextColumn::make('balance_after')
    ->label('Saldo Setelah')
    ->money('IDR'),
// ...
Tables\Filters\SelectFilter::make('transaction_type')
```

**After:**
```php
Tables\Columns\TextColumn::make('status')
    ->label('Status')
    ->badge()
    ->color(fn (string $state): string => match ($state) {
        'completed' => 'success',
        'pending' => 'warning',
        'cancelled' => 'danger',
        default => 'gray',
    }),
// ...
Tables\Filters\SelectFilter::make('status')
```

## Database Structure Verification

### Loans Table Columns:
- `application_date` ✅
- `approved_date` ✅
- `disbursement_date` ✅
- `due_date` ✅
- ~~`loan_date`~~ ❌ (tidak ada)

### Savings Transactions Table Columns:
- `transaction_date` ✅
- `amount` ✅
- `status` ✅
- ~~`transaction_type`~~ ❌ (tidak ada)
- ~~`balance_after`~~ ❌ (tidak ada)

## Testing
1. Login sebagai anggota
2. Akses menu Simpanan (`/anggota/simpanan`) - should work without column errors
3. Akses menu Pinjaman (`/anggota/pinjaman`) - should work without column errors
4. Verify data displays correctly with proper columns
5. Test filtering and sorting functionality

## Result
- Panel anggota sekarang berfungsi tanpa error column not found
- Data simpanan dan pinjaman ditampilkan dengan kolom yang benar
- Filter dan sorting berfungsi dengan proper
- UI lebih informatif dengan status dan tanggal yang relevan
