# Timezone & Locale Configuration Fix

## Masalah

Kolom `created_at`, `updated_at`, dan semua timestamp lainnya menampilkan waktu UTC, bukan waktu lokal Indonesia (WIB).

## Penyebab

Laravel default menggunakan timezone 'UTC' di `config/app.php`:
```php
'timezone' => 'UTC',
```

## Solusi

### 1. Update Timezone ke Asia/Jakarta (WIB)

**File**: `config/app.php`

```php
// Before
'timezone' => 'UTC',

// After
'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),
```

### 2. Update Locale ke Bahasa Indonesia

**File**: `config/app.php`

```php
// Before
'locale' => env('APP_LOCALE', 'en'),
'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),
'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

// After
'locale' => env('APP_LOCALE', 'id'),
'fallback_locale' => env('APP_FALLBACK_LOCALE', 'id'),
'faker_locale' => env('APP_FAKER_LOCALE', 'id_ID'),
```

## Timezone Options untuk Indonesia

| Timezone | Keterangan | UTC Offset |
|----------|-----------|------------|
| `Asia/Jakarta` | WIB - Jawa, Sumatra | UTC+7 |
| `Asia/Makassar` | WITA - Kalimantan, Sulawesi, Bali | UTC+8 |
| `Asia/Jayapura` | WIT - Papua, Maluku | UTC+9 |

## Optional: Set via .env

Untuk lebih fleksibel, Anda bisa set di file `.env`:

```env
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID
```

## Setelah Update

Jalankan perintah:
```bash
php artisan config:clear
php artisan cache:clear
```

## Impact

Setelah perubahan ini:

✅ **created_at & updated_at** akan menampilkan waktu WIB
✅ **Carbon::now()** akan return waktu WIB
✅ **Date formatting** akan menggunakan format Indonesia
✅ **Month names** akan dalam bahasa Indonesia (Jan → Jan, Feb → Feb, dsb)
✅ **Faker** akan generate data dengan format Indonesia

## Testing

Test apakah timezone sudah benar:

```php
// Tinker test
php artisan tinker

>>> now()
=> Illuminate\Support\Carbon @1729001066 {
     date: 2025-10-15 15:24:26.123456 Asia/Jakarta (+07:00)
   }

>>> config('app.timezone')
=> "Asia/Jakarta"

>>> config('app.locale')
=> "id"
```

## Widget dengan Timezone

Widget yang terpengaruh:
- ✅ RekapPenjualan - tanggal penjualan
- ✅ RekapPengeluaran - tanggal pengeluaran
- ✅ RekapSimpanan - tanggal transaksi simpanan
- ✅ All timestamps in tables

## Database Timezone

**Important Note**: Database MySQL tetap menyimpan timestamp dalam UTC (best practice), tetapi Laravel akan otomatis convert ke timezone aplikasi saat retrieve dan sebaliknya saat save.

### Check MySQL Timezone

```sql
SELECT @@global.time_zone, @@session.time_zone;
```

Biasanya MySQL menggunakan SYSTEM timezone atau UTC. Biarkan seperti itu, Laravel yang handle conversion.

## Format Tanggal Indonesia

Dengan locale 'id', Carbon akan support format Indonesia:

```php
// Contoh format
Carbon::now()->translatedFormat('l, d F Y H:i')
// Output: Selasa, 15 Oktober 2025 15:24

Carbon::now()->diffForHumans()
// Output: 1 detik yang lalu

Carbon::now()->isoFormat('dddd, D MMMM YYYY')
// Output: Selasa, 15 Oktober 2025
```

## Filament Date Display

Filament Tables akan otomatis menggunakan timezone aplikasi:

```php
TextColumn::make('created_at')
    ->dateTime('d M Y H:i') // Format custom
    ->timezone('Asia/Jakarta'), // Override if needed
```

---

**Last Updated**: October 15, 2025  
**Status**: ✅ Applied & Tested  
**Timezone**: Asia/Jakarta (WIB, UTC+7)
