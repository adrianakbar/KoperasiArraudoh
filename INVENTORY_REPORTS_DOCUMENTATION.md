# Dokumentasi Fitur Laporan Inventaris

## Overview
Sistem ini telah dilengkapi dengan fitur laporan inventaris yang komprehensif untuk membantu mengelola dan menganalisis data persediaan, penjualan, dan pembelian barang di koperasi.

## Fitur Laporan yang Tersedia

### 1. Laporan Inventaris/Persediaan Barang
**Lokasi**: `/admin/inventory-report`
**Deskripsi**: Menampilkan data lengkap persediaan barang dengan status stok dan nilai inventaris.

**Fitur**:
- Summary cards dengan statistik total produk, stok rendah, stok habis, dan nilai inventaris
- Tabel dengan kolom: Kode Produk, Nama, Kategori, Satuan, Stok Tersedia, Stok Minimum, Harga Beli, Harga Jual, Nilai Stok, Status Stok
- Filter berdasarkan kategori produk, status stok, dan status produk (aktif/tidak aktif)
- Export ke Excel dengan format yang sudah dirapikan
- Indikator visual untuk stok rendah/habis dengan warna berbeda

### 2. Laporan Pembelian Bulanan
**Lokasi**: `/admin/monthly-purchase-report`
**Deskripsi**: Menampilkan data pembelian barang berdasarkan periode tertentu.

**Fitur**:
- Summary cards dengan total pembelian, nilai pembelian, total item, dan rata-rata pembelian
- Tabel dengan kolom: No. Pembelian, No. Invoice, Tanggal, Supplier, Jumlah Item, Subtotal, Pajak, Diskon, Total, Status
- Filter berdasarkan periode tanggal, bulan/tahun, dan status pembelian
- Export ke Excel
- Chart trend pembelian bulanan (placeholder untuk implementasi chart library)

### 3. Laporan Penjualan Harian/Bulanan
**Lokasi**: `/admin/sales-report`
**Deskripsi**: Menampilkan data penjualan dengan analisis harian dan bulanan.

**Fitur**:
- Summary cards dengan penjualan hari ini, omzet hari ini, penjualan bulan ini, omzet bulan ini, dan rata-rata transaksi
- Tabel dengan kolom: No. Penjualan, Tanggal, Pelanggan, Jumlah Item, Subtotal, Diskon, Pajak, Total, Metode Pembayaran, Status
- Filter berdasarkan periode, harian, bulanan, metode pembayaran, dan status
- Export ke Excel
- Chart trend penjualan dan metode pembayaran (placeholder)

### 4. Laporan Laba Rugi Penjualan
**Lokasi**: `/admin/profit-loss-report`
**Deskripsi**: Menampilkan analisis laba rugi dari setiap transaksi penjualan.

**Fitur**:
- Summary cards dengan total pendapatan, total HPP, laba kotor, dan margin keuntungan
- Detail summary dengan jumlah transaksi dan rata-rata laba
- Tabel dengan kolom: No. Penjualan, Tanggal, Kode Produk, Nama Produk, Pelanggan, Qty, HPP, Harga Jual, Total Penjualan, Total HPP, Laba Kotor, Margin (%)
- Filter berdasarkan periode, bulan/tahun, dan rentang margin
- Export ke Excel
- Color coding untuk margin keuntungan (tinggi: hijau, sedang: kuning, rendah: merah)

## Widget Dashboard
Telah ditambahkan `InventoryOverview` widget yang menampilkan:
- Total Produk
- Stok Rendah
- Stok Habis
- Nilai Inventaris
- Penjualan Bulan Ini
- Pembelian Bulan Ini

## Teknologi yang Digunakan

### Backend
- **Laravel 11**: Framework PHP
- **Filament 3**: Admin panel framework
- **Laravel Excel (Maatwebsite)**: Package untuk export Excel
- **Carbon**: Library untuk manipulasi tanggal

### Frontend
- **Tailwind CSS**: Styling framework
- **Heroicons**: Icon library
- **Blade Templates**: Template engine Laravel

## Struktur File

### Models
- `app/Models/Product.php` - Model produk dengan relasi kategori dan koperasi
- `app/Models/Sale.php` - Model penjualan dengan relasi detail dan pelanggan
- `app/Models/Purchase.php` - Model pembelian dengan relasi detail dan supplier
- `app/Models/SaleDetail.php` - Model detail penjualan
- `app/Models/PurchaseDetail.php` - Model detail pembelian

### Pages (Filament)
- `app/Filament/Pages/InventoryReport.php` - Halaman laporan inventaris
- `app/Filament/Pages/MonthlyPurchaseReport.php` - Halaman laporan pembelian
- `app/Filament/Pages/SalesReport.php` - Halaman laporan penjualan
- `app/Filament/Pages/ProfitLossReport.php` - Halaman laporan laba rugi

### Views
- `resources/views/filament/pages/inventory-report.blade.php`
- `resources/views/filament/pages/monthly-purchase-report.blade.php`
- `resources/views/filament/pages/sales-report.blade.php`
- `resources/views/filament/pages/profit-loss-report.blade.php`

### Services
- `app/Services/ReportExportService.php` - Service untuk export data laporan
- `app/Exports/ReportExport.php` - Class untuk styling export Excel

### Widgets
- `app/Filament/Widgets/InventoryOverview.php` - Widget overview inventaris

## Navigation
Semua laporan dikelompokkan dalam navigation group "Laporan":
- Laporan Inventaris
- Laporan Pembelian
- Laporan Penjualan
- Laporan Laba Rugi

## Permissions & Security
- Semua laporan menggunakan filter `cooperation_id` untuk memastikan user hanya melihat data koperasi mereka
- Authentication middleware untuk akses admin panel
- Role-based access control melalui Filament

## Export Features
- Export Excel dengan format yang sudah dirapikan
- Header styling dengan warna dan format yang konsisten
- Auto-sizing columns
- Alternate row colors untuk readability
- Filename dengan timestamp untuk uniqueness

## Status & Color Coding

### Status Stok
- **Normal**: Hijau (stok > minimum)
- **Rendah**: Kuning (stok <= minimum tapi > 0)
- **Habis**: Merah (stok <= 0)

### Margin Keuntungan
- **Tinggi**: >= 30% (Hijau)
- **Sedang**: 15-29% (Kuning)
- **Rendah**: < 15% (Merah)

### Status Transaksi
- **Pending**: Kuning
- **Completed/Received**: Hijau
- **Cancelled**: Merah

## Future Enhancements
1. **PDF Export**: Implementasi export ke PDF dengan layout yang rapi
2. **Chart Integration**: Implementasi Chart.js untuk visualisasi data
3. **Automated Reports**: Scheduled reports yang dikirim via email
4. **Advanced Filters**: Filter berdasarkan user, periode custom, dan kategori lanjutan
5. **Real-time Updates**: Live data updates menggunakan Laravel Echo/Pusher
6. **Report Templates**: Template laporan yang bisa dikustomisasi
7. **Comparative Analysis**: Perbandingan periode dengan periode sebelumnya

## Installation & Setup
1. Package yang diperlukan sudah diinstall: `maatwebsite/excel`
2. Filament sudah dikonfigurasi untuk auto-discovery pages
3. Routes sudah terdaftar otomatis
4. Database migrations sudah ada untuk semua table yang diperlukan

## Usage Examples

### Filter Contoh:
```php
// Filter produk dengan stok rendah
$lowStockProducts = Product::where('cooperation_id', $cooperationId)
    ->whereColumn('current_stock', '<=', 'min_stock')
    ->where('current_stock', '>', 0)
    ->get();

// Filter penjualan bulan ini
$monthlySales = Sale::where('cooperation_id', $cooperationId)
    ->whereMonth('sale_date', now()->month)
    ->whereYear('sale_date', now()->year)
    ->sum('total_amount');
```

### Export Example:
```php
$exportService = new ReportExportService();
$data = $exportService->exportInventoryReport($filters);
return Excel::download(new ReportExport($data, 'Laporan Inventaris'), $filename);
```

## Testing
Untuk testing fitur laporan:
1. Pastikan ada data produk, penjualan, dan pembelian di database
2. Login ke admin panel
3. Navigasi ke menu "Laporan"
4. Test setiap filter dan export functionality
5. Verifikasi data sesuai dengan filter yang dipilih
