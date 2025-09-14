# Dokumentasi Perubahan Panel Anggota - Simplifikasi Menu

## Ringkasan Perubahan

Telah dilakukan penyederhanaan panel anggota untuk hanya menampilkan 2 menu utama: **Simpanan** dan **Pinjaman**. Menu penjualan dihapus agar anggota hanya dapat melihat data simpanan dan pinjaman mereka masing-masing.

## Perubahan yang Dilakukan

### 1. Update AnggotaPanelProvider

**File:** `app/Providers/Filament/AnggotaPanelProvider.php`

- Menghapus `ProductSalesResource` dari daftar resources
- Menyisakan hanya:
  - `SavingResource` (Simpanan)
  - `LoanResource` (Pinjaman)
- Menambahkan konfigurasi eksplisit untuk pages dan widgets

### 2. Update CustomLoginResponse

**File:** `app/Http/Responses/CustomLoginResponse.php`

- Mengubah redirect URL untuk role anggota dari `/anggota/penjualan` menjadi `/anggota/simpanan`
- Memastikan anggota langsung diarahkan ke halaman simpanan setelah login

### 3. Data Seeding

Dibuat 2 seeder baru untuk mengisi data dummy:

#### SavingsTransactionSeeder
**File:** `database/seeders/SavingsTransactionSeeder.php`

**Membuat:**
- 3 jenis simpanan:
  - Simpanan Pokok (SP) - Rp 100.000 (wajib, sekali saat bergabung)
  - Simpanan Wajib (SW) - Rp 50.000 (wajib bulanan)
  - Simpanan Sukarela (SS) - Variabel (opsional)

**Data yang dibuat untuk setiap anggota:**
- 1 transaksi simpanan pokok
- 6 transaksi simpanan wajib (6 bulan terakhir)
- 3 transaksi simpanan sukarela dengan nominal acak

#### LoanSeeder
**File:** `database/seeders/LoanSeeder.php`

**Membuat:**
- 3 jenis pinjaman:
  - Pinjaman Usaha (max Rp 10.000.000, bunga 1.5%)
  - Pinjaman Konsumtif (max Rp 5.000.000, bunga 2.0%)
  - Pinjaman Darurat (max Rp 2.000.000, bunga 1.0%)

**Data yang dibuat:**
- 3 pinjaman aktif untuk anggota terpilih
- 1 pinjaman yang sudah lunas
- Nominal, tenor, dan tujuan pinjaman bervariasi

### 4. Update DatabaseSeeder

**File:** `database/seeders/DatabaseSeeder.php`

Menambahkan seeder baru ke dalam urutan eksekusi:
- `SavingsTransactionSeeder::class`
- `LoanSeeder::class`

## Fitur Panel Anggota

### Menu Simpanan (`/anggota/simpanan`)
- Menampilkan riwayat transaksi simpanan anggota
- Filter berdasarkan jenis simpanan
- Informasi:
  - Nomor transaksi
  - Jenis simpanan
  - Nominal
  - Tanggal transaksi
  - Status

### Menu Pinjaman (`/anggota/pinjaman`)
- Menampilkan riwayat pinjaman anggota
- Informasi:
  - Nomor pinjaman
  - Jenis pinjaman
  - Nominal pokok
  - Tenor
  - Angsuran bulanan
  - Sisa saldo
  - Status pinjaman

## Data Dummy yang Tersedia

### Jenis Simpanan
1. **Simpanan Pokok (SP)**
   - Nominal: Rp 100.000
   - Wajib dibayar saat bergabung
   - Satu kali pembayaran

2. **Simpanan Wajib (SW)**
   - Nominal: Rp 50.000
   - Wajib bulanan
   - Data 6 bulan terakhir

3. **Simpanan Sukarela (SS)**
   - Nominal: Bervariasi (Rp 25.000 - Rp 150.000)
   - Opsional
   - 3 transaksi acak per anggota

### Jenis Pinjaman
1. **Pinjaman Usaha**
   - Maksimal: Rp 10.000.000
   - Bunga: 1.5% per bulan
   - Tenor maksimal: 24 bulan

2. **Pinjaman Konsumtif**
   - Maksimal: Rp 5.000.000
   - Bunga: 2.0% per bulan
   - Tenor maksimal: 12 bulan

3. **Pinjaman Darurat**
   - Maksimal: Rp 2.000.000
   - Bunga: 1.0% per bulan
   - Tenor maksimal: 6 bulan

## Cara Menjalankan Seeder

```bash
# Jalankan seeder simpanan
php artisan db:seed --class=SavingsTransactionSeeder

# Jalankan seeder pinjaman
php artisan db:seed --class=LoanSeeder

# Atau jalankan semua seeder
php artisan db:seed
```

## Testing

1. Login sebagai anggota
2. Verifikasi redirect mengarah ke `/anggota/simpanan`
3. Periksa menu navigasi hanya menampilkan "Simpanan" dan "Pinjaman"
4. Verifikasi data simpanan dan pinjaman anggota ditampilkan dengan benar
5. Pastikan anggota hanya dapat melihat data mereka sendiri

## Catatan Teknis

- Foreign key constraints telah diperbaiki menggunakan cooperation dan user yang ada
- Seeder menggunakan Carbon untuk tanggal yang realistis
- Data dummy dibuat dengan pola yang konsisten dan realistis
- Semua transaksi dalam status "completed" dan "active" untuk pinjaman
