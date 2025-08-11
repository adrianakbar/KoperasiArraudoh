# Fitur Alert Stok Rendah - Koperasi Arraudoh

## Overview
Fitur ini menambahkan sistem peringatan untuk produk yang stoknya di bawah minimum atau habis, membantu admin koperasi untuk memantau inventaris dan melakukan pengadaan ulang dengan tepat waktu.

## Fitur yang Ditambahkan

### 1. **Model Enhancement (Product.php)**
- Method `isLowStock()`: Mengecek apakah stok produk di bawah minimum
- Accessor `getStockStatusAttribute()`: Mengembalikan status stok (habis/rendah/normal)

### 2. **Visual Alerts di Tabel Produk**
- **Badge Status Stok**: Kolom stok tersedia sekarang menampilkan badge warna:
  - 🔴 Merah: Stok habis (HABIS!)
  - 🟡 Kuning: Stok rendah (STOK RENDAH!)  
  - 🟢 Hijau: Stok normal
- **Sorting Default**: Produk dengan stok rendah ditampilkan di atas
- **Quick Action**: Tombol "Update Stok" untuk produk dengan stok rendah

### 3. **Filter & Pencarian**
- Filter berdasarkan status stok (Habis/Rendah/Normal)
- Toggle filter "⚠️ Stok Rendah & Habis" untuk quick filtering

### 4. **Dashboard Widget**
- **Stock Overview Widget**: Menampilkan statistik:
  - Total Produk
  - Stok Normal (hijau)
  - Stok Rendah (kuning) 
  - Stok Habis (merah)

### 5. **Notifikasi Real-time**
- **Popup Notification**: Muncul saat membuka halaman produk
- **Persistent Alerts**: Notifikasi tetap muncul sampai ditutup manual
- Menampilkan jumlah produk dengan masalah stok

### 6. **Background Monitoring**
- **ProductObserver**: Memantau perubahan stok secara otomatis
- **Job Queue**: SendLowStockNotificationJob untuk notifikasi asinkron
- **Logging**: Mencatat semua perubahan stok untuk audit

### 7. **Command Line Tools**
```bash
# Cek stok rendah via command line
php artisan products:check-low-stock --cooperation-id=1

# Seeder untuk testing
php artisan db:seed --class=ProductLowStockTestSeeder
```

## Cara Menggunakan

### Untuk Admin:
1. **Buka halaman Produk** - akan melihat notifikasi jika ada stok rendah
2. **Lihat dashboard widget** - overview cepat status semua stok
3. **Gunakan filter** - untuk melihat hanya produk bermasalah
4. **Quick Update** - gunakan tombol "Update Stok" untuk menambah stok cepat

### Untuk Developer:
1. **Testing**:
   ```bash
   php artisan db:seed --class=ProductLowStockTestSeeder
   ```

2. **Monitoring**:
   ```bash
   php artisan products:check-low-stock --cooperation-id=1
   ```

3. **Check Logs**:
   ```bash
   tail -f storage/logs/laravel.log | grep "Low stock"
   ```

## Konfigurasi

### Environment Variables
Pastikan queue driver dikonfigurasi untuk notifikasi background:
```env
QUEUE_CONNECTION=database
# atau redis/sqs sesuai kebutuhan
```

### Cron Job (Opsional)
Untuk pemeriksaan berkala:
```bash
# Tambahkan ke crontab
0 9 * * * cd /path/to/project && php artisan products:check-low-stock --cooperation-id=1
```

## File yang Dimodifikasi/Dibuat

### Modified:
- `app/Models/Product.php` - Tambah method untuk cek stok
- `app/Filament/Resources/ProductResource.php` - Tambah visual alerts & filters
- `app/Filament/Resources/ProductResource/Pages/ListProducts.php` - Tambah notifications
- `app/Providers/AppServiceProvider.php` - Register observer

### Created:
- `app/Filament/Resources/ProductResource/Widgets/StockOverviewWidget.php`
- `app/Observers/ProductObserver.php`
- `app/Jobs/SendLowStockNotificationJob.php`
- `app/Console/Commands/CheckLowStockCommand.php`
- `database/seeders/ProductLowStockTestSeeder.php`

## Next Steps
1. **Email Notifications**: Implementasi email untuk admin
2. **Push Notifications**: Notifikasi mobile/browser
3. **Dashboard Charts**: Grafik trend stok
4. **Auto Purchase Orders**: Otomatis buat PO untuk stok rendah
5. **Supplier Integration**: Notifikasi langsung ke supplier

## Testing
Jalankan seeder untuk membuat data test:
```bash
php artisan db:seed --class=ProductLowStockTestSeeder
```

Data test akan membuat 4 produk:
- 1 produk stok habis (0/10)
- 2 produk stok rendah (5/20, 3/15)  
- 1 produk stok normal (50/10)
