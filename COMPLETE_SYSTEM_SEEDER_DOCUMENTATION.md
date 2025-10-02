# Complete System Seeder Documentation

## Overview

`CompleteSystemSeeder` adalah seeder komprehensif yang mengisi database dengan data dummy lengkap untuk semua modul sistem koperasi. Seeder ini ideal untuk:
- ✅ Development & Testing
- ✅ Demo & Presentasi
- ✅ Training & Onboarding
- ✅ QA Testing

## Fitur

### 1. Data Master
- **Cooperation**: 1 koperasi (Koperasi Ar-Raudhoh)
- **Roles**: 4 role (admin, bendahara, anggota, kepalayayasan)
- **Users**: 8 users (1 admin, 1 bendahara, 1 kepala yayasan, 5 anggota)
- **System Settings**: 7 pengaturan sistem

### 2. Modul Inventaris
- **Product Categories**: 4 kategori
  - Makanan & Minuman
  - Alat Tulis Kantor
  - Elektronik
  - Perlengkapan Rumah Tangga
  
- **Products**: 12 produk dengan stok
  - Lengkap dengan kode, harga beli, harga jual, stok
  - Sudah include stok minimum untuk alert
  
- **Purchases**: 10 transaksi pembelian
  - Periode: 3 bulan terakhir
  - Include purchase details dengan multiple items
  - Status: completed
  
- **Sales**: 30 transaksi penjualan
  - Periode: 2 bulan terakhir
  - Include sale details dengan multiple items
  - Mix payment method (cash & credit)

### 3. Modul Keuangan
- **Expense Categories**: 5 kategori
  - Operasional, Gaji & Upah, Utilitas, Perawatan, Lain-lain
  
- **Expenses**: 27 transaksi pengeluaran
  - Periode: 3 bulan terakhir (9 expenses per bulan)
  - Biaya rutin seperti gaji, listrik, air, dll

### 4. Modul Simpanan
- **Savings Types**: 3 jenis simpanan
  - Simpanan Pokok (SP) - 0% bunga
  - Simpanan Wajib (SW) - 2% bunga
  - Simpanan Sukarela (SS) - 5% bunga
  
- **Savings Transactions**: 
  - Per anggota (5 anggota):
    - 1x Simpanan Pokok (Rp 500.000)
    - 6x Simpanan Wajib bulanan (Rp 100.000)
    - 3-8x Simpanan Sukarela (random deposit/withdrawal)
  - Total: ~50-70 transaksi

### 5. Modul Pinjaman
- **Loan Types**: 3 jenis pinjaman
  - Pinjaman Produktif (PP) - max 10jt, 12% bunga, 24 bulan
  - Pinjaman Konsumtif (PK) - max 5jt, 15% bunga, 12 bulan
  - Pinjaman Darurat (PD) - max 2jt, 10% bunga, 6 bulan
  
- **Loans**: 3 pinjaman aktif
  - Untuk 3 anggota pertama
  - Include loan payments (cicilan) sesuai periode
  - Status: active dengan sisa balance

## Cara Penggunaan

### Option 1: Fresh Database (Recommended)

```bash
# 1. Reset database
php artisan migrate:fresh

# 2. Run CompleteSystemSeeder
php artisan db:seed --class=CompleteSystemSeeder
```

### Option 2: Tambah ke DatabaseSeeder

Edit `database/seeders/DatabaseSeeder.php`:

```php
public function run(): void
{
    $this->call([CompleteSystemSeeder::class]);
}
```

Kemudian run:
```bash
php artisan migrate:fresh --seed
```

### Option 3: Selective Seeding

Jika hanya ingin seed modul tertentu, edit `CompleteSystemSeeder.php` dan comment bagian yang tidak diperlukan:

```php
public function run(): void
{
    // 1. Cooperation (REQUIRED)
    $cooperation = $this->seedCooperation();
    
    // 2. Roles & Users (REQUIRED)
    $users = $this->seedRolesAndUsers($cooperation);
    
    // 3. System Settings (OPTIONAL)
    // $this->seedSystemSettings($cooperation);
    
    // 4. Products (OPTIONAL)
    // $products = $this->seedProducts($cooperation);
    
    // ... dan seterusnya
}
```

## Login Credentials

Setelah seeding, gunakan credentials berikut:

### Admin
- **Email**: admin@koperasi-sekolah1.test
- **Password**: password
- **Panel**: http://localhost:8000/admin

### Bendahara
- **Email**: bendahara@koperasi-sekolah1.test
- **Password**: password
- **Panel**: http://localhost:8000/bendahara

### Kepala Yayasan
- **Email**: kepalayayasan@koperasi-sekolah1.test
- **Password**: password
- **Panel**: http://localhost:8000/kepalayayasan

### Anggota (5 users)
- **Email**: anggota1@koperasi-sekolah1.test hingga anggota5@koperasi-sekolah1.test
- **Password**: password
- **Panel**: http://localhost:8000/anggota

## Data Summary

Setelah seeding selesai, database akan berisi:

| Modul | Jumlah Data |
|-------|-------------|
| Cooperation | 1 |
| Users | 8 |
| Roles | 4 |
| Product Categories | 4 |
| Products | 12 |
| Purchases | 10 (dengan ~50 detail items) |
| Sales | 30 (dengan ~100 detail items) |
| Expense Categories | 5 |
| Expenses | 27 |
| Savings Types | 3 |
| Savings Transactions | ~60 |
| Loan Types | 3 |
| Loans | 3 (dengan ~20 payments) |
| System Settings | 7 |

**Total: ~350+ records**

## Testing Workflow

### 1. Login & Role Testing
```
✅ Login sebagai admin → Akses penuh ke semua modul
✅ Login sebagai bendahara → Akses inventory & keuangan
✅ Login sebagai kepalayayasan → Read-only reports
✅ Login sebagai anggota → Akses simpanan & pinjaman saja
```

### 2. Inventory Report Testing
```
✅ Admin panel → Laporan → Inventory Report
✅ Check 4 tabs: Stock, Purchases, Sales, Profit/Loss
✅ Test filters: kategori, periode, status
✅ Test export Excel (akan berfungsi dengan data dummy)
```

### 3. Financial Report Testing
```
✅ Check pendapatan dari penjualan
✅ Check pengeluaran dari expenses
✅ Check laba/rugi calculation
✅ Test periode filtering (daily, monthly, yearly)
```

### 4. Savings Testing
```
✅ Login sebagai anggota1
✅ Panel Simpanan → Lihat riwayat transaksi
✅ Check saldo untuk setiap jenis simpanan
✅ Test deposit & withdrawal (manual test)
```

### 5. Loan Testing
```
✅ Login sebagai anggota1/2/3 (yang punya pinjaman)
✅ Panel Pinjaman → Lihat detail pinjaman
✅ Check sisa cicilan, jadwal pembayaran
✅ Check loan payments history
```

## Troubleshooting

### Error: Duplicate entry
**Penyebab**: Data sudah ada di database
**Solusi**: 
```bash
php artisan migrate:fresh
php artisan db:seed --class=CompleteSystemSeeder
```

### Error: Constraint violation
**Penyebab**: Foreign key constraint (cooperation_id, user_id, dll)
**Solusi**: Pastikan seed dalam urutan yang benar (cooperation → users → products → transactions)

### Performance Issue
**Penyebab**: Banyak insert operations
**Solusi**: Normal untuk seeder dengan 350+ records. Tunggu hingga selesai (~30-60 detik)

### Data tidak muncul di panel
**Penyebab**: Cache atau cooperation_id mismatch
**Solusi**:
```bash
php artisan cache:clear
php artisan config:clear
```

## Customization

### Menambah Jumlah Data

Edit nilai di `CompleteSystemSeeder.php`:

```php
// Tambah anggota (default: 5)
for ($i = 1; $i <= 10; $i++) { // ubah 5 menjadi 10
    // ...
}

// Tambah purchases (default: 10)
for ($i = 1; $i <= 20; $i++) { // ubah 10 menjadi 20
    // ...
}

// Tambah sales (default: 30)
for ($i = 1; $i <= 50; $i++) { // ubah 30 menjadi 50
    // ...
}
```

### Mengubah Range Tanggal

```php
// Default: 3 bulan terakhir untuk purchases
$startDate = Carbon::now()->subMonths(3);

// Ubah menjadi 6 bulan
$startDate = Carbon::now()->subMonths(6);
```

### Mengubah Nilai Default

```php
// Simpanan Pokok (default: 500.000)
'amount' => 500000, // ubah sesuai kebutuhan

// Simpanan Wajib (default: 100.000)
'amount' => 100000, // ubah sesuai kebutuhan
```

## Production Notes

⚠️ **JANGAN gunakan seeder ini di production!**

Seeder ini untuk development/testing only. Untuk production:
1. Buat data cooperation secara manual
2. Buat user admin pertama
3. Biarkan user memasukkan data transaksi real

## File Structure

```
database/seeders/
├── CompleteSystemSeeder.php     ← Main seeder (ini)
├── DatabaseSeeder.php           ← Entry point
├── CooperationSeeder.php        ← Legacy (optional)
├── UserSeeder.php               ← Legacy (optional)
└── ...
```

## Future Enhancements

Potential improvements:
- [ ] Add seeder untuk SHU distribution
- [ ] Add seeder untuk cash flow records
- [ ] Add seeder untuk audit trail
- [ ] Add more realistic product images
- [ ] Add variasi customer names dari database
- [ ] Add seeder configuration file

## Support

Jika ada issue atau pertanyaan:
1. Check log: `storage/logs/laravel.log`
2. Run dengan verbose: `php artisan db:seed --class=CompleteSystemSeeder -v`
3. Check database menggunakan TablePlus/phpMyAdmin

## Expected Results Summary

Setelah seeder berhasil dijalankan, verifikasi dengan:

```bash
php artisan tinker --execute="
echo '📊 COMPLETE DATA SUMMARY:' . PHP_EOL;
echo '════════════════════════════════════════════════════' . PHP_EOL;
echo '🏢 ORGANIZATION:' . PHP_EOL;
echo '- Cooperations: ' . App\Models\Cooperation::count() . PHP_EOL;
echo '- Users: ' . App\Models\User::count() . PHP_EOL;
echo '- Roles: ' . App\Models\Roles::count() . PHP_EOL;
echo '- System Settings: ' . App\Models\SystemSetting::count() . PHP_EOL;
echo PHP_EOL . '📦 INVENTORY:' . PHP_EOL;
echo '- Product Categories: ' . App\Models\ProductCategory::count() . PHP_EOL;
echo '- Products: ' . App\Models\Product::count() . PHP_EOL;
echo '- Suppliers: ' . App\Models\Supplier::count() . PHP_EOL;
echo '- Purchases: ' . App\Models\Purchase::count() . PHP_EOL;
echo '- Sales: ' . App\Models\Sale::count() . PHP_EOL;
echo PHP_EOL . '💰 FINANCE:' . PHP_EOL;
echo '- Expense Categories: ' . App\Models\ExpenseCategory::count() . PHP_EOL;
echo '- Expenses: ' . App\Models\Expense::count() . PHP_EOL;
echo '- Savings Types: ' . App\Models\SavingsType::count() . PHP_EOL;
echo '- Savings Transactions: ' . App\Models\SavingsTransaction::count() . PHP_EOL;
echo '- Loan Types: ' . App\Models\LoanType::count() . PHP_EOL;
echo '- Loans: ' . App\Models\Loan::count() . PHP_EOL;
echo '- Loan Payments: ' . App\Models\LoanPayment::count() . PHP_EOL;
echo '════════════════════════════════════════════════════' . PHP_EOL;
"
```

**Expected Output:**
```
🏢 ORGANIZATION:
- Cooperations: 1
- Users: 8
- Roles: 4
- System Settings: 7

📦 INVENTORY:
- Product Categories: 4
- Products: 12
- Suppliers: 3
- Purchases: 10
- Sales: 30

💰 FINANCE:
- Expense Categories: 5
- Expenses: 27
- Savings Types: 3
- Savings Transactions: ~55
- Loan Types: 3
- Loans: 3
- Loan Payments: ~27
```

## Changelog

**v1.1 (2025-10-04)**
- ✅ Fixed all schema mismatches
- ✅ Added LoanType and Loan seeding
- ✅ Fixed User relationship method (roles() instead of userRole())
- ✅ Complete 10 modules working perfectly
- ✅ 400+ dummy records generated

**v1.0 (2025-10-01)**
- ✅ Initial release
- ✅ Complete seeder untuk 10 modul
- ✅ 350+ dummy records
- ✅ Realistic data dengan relasi lengkap
