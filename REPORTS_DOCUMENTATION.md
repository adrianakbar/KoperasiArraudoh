# Dokumentasi Sistem Laporan Koperasi Arraudoh

## Overview
Sistem laporan koperasi Arraudoh menyediakan fitur laporan yang komprehensif untuk semua aspek operasional koperasi, mulai dari keuangan, simpanan, pinjaman, pengeluaran, SHU, hingga inventaris.

## Fitur Laporan

### 1. Dashboard Laporan (`ReportDashboard`)
**File:** `app/Filament/Pages/ReportDashboard.php`
**View:** `resources/views/filament/pages/report-dashboard.blade.php`
**URL:** `/admin/report-dashboard`

**Fitur:**
- Ringkasan komprehensif semua aspek koperasi
- Quick stats untuk pendapatan, anggota, simpanan, dan pinjaman
- Grafik kinerja keuangan
- Status SHU dan proyeksi
- Alert inventaris (stok habis/rendah)
- Transaksi terbaru
- Akses cepat ke semua laporan

### 2. Laporan Keuangan (`FinancialReport`)
**File:** `app/Filament/Pages/FinancialReport.php`
**View:** `resources/views/filament/pages/financial-report.blade.php`
**URL:** `/admin/financial-report`

**Fitur:**
- Laporan keuangan harian, bulanan, dan tahunan
- Summary cards untuk pemasukan, pengeluaran, laba/rugi, dan saldo kas
- Grafik pemasukan vs pengeluaran (6 bulan terakhir)
- Grafik komposisi pemasukan (pie chart)
- Filter berdasarkan periode (harian, mingguan, bulanan, tahunan, custom)
- Filter berdasarkan jenis transaksi
- Export Excel dan PDF
- Print functionality

**Data Source:**
- Sales (Penjualan)
- Purchases (Pembelian)
- Expenses (Pengeluaran)
- SavingsTransactions (Simpanan)
- LoanPayments (Cicilan Pinjaman)

### 3. Laporan Simpanan (`SavingsReport`)
**File:** `app/Filament/Pages/SavingsReport.php`
**View:** `resources/views/filament/pages/savings-report.blade.php`
**URL:** `/admin/savings-report`

**Fitur:**
- Detail transaksi simpanan per anggota
- Summary total anggota, total simpanan, dan simpanan bulanan
- Grafik simpanan per jenis (pie chart)
- Grafik trend simpanan (6 bulan terakhir)
- Top 10 penyimpan terbesar
- Filter berdasarkan periode, jenis simpanan, anggota, dan status
- Export Excel dan PDF

**Kolom Tabel:**
- Tanggal transaksi
- Nomor transaksi
- Nama anggota dan nomor anggota
- Jenis simpanan (Pokok, Wajib, Sukarela)
- Jumlah simpanan
- Status transaksi
- Catatan

### 4. Laporan Pinjaman & Cicilan (`LoanReport`)
**File:** `app/Filament/Pages/LoanReport.php`
**View:** `resources/views/filament/pages/loan-report.blade.php`
**URL:** `/admin/loan-report`

**Fitur:**
- Dual tab: Data Pinjaman dan Riwayat Cicilan
- Summary pinjaman aktif, total outstanding, cicilan bulan ini, dan tunggakan
- Grafik pinjaman per jenis dan status
- Grafik trend pembayaran cicilan
- Top 10 peminjam terbesar
- Filter berdasarkan periode, jenis pinjaman, dan status
- Export Excel dan PDF

**Tab Data Pinjaman:**
- Nomor pinjaman
- Data anggota
- Jenis pinjaman
- Jumlah, bunga, tenor
- Cicilan bulanan
- Sisa pinjaman
- Status dan tanggal

**Tab Riwayat Cicilan:**
- Data pembayaran cicilan
- Rincian pokok dan bunga
- Status pembayaran
- Sisa pinjaman setelah bayar

### 5. Laporan Pengeluaran (`ExpenseReport`)
**File:** `app/Filament/Pages/ExpenseReport.php`
**View:** `resources/views/filament/pages/expense-report.blade.php`
**URL:** `/admin/expense-report`

**Fitur:**
- Detail pengeluaran operasional koperasi
- Summary total pengeluaran, pengeluaran bulanan, rata-rata harian, dan pending approval
- Grafik pengeluaran per kategori
- Grafik trend pengeluaran (6 bulan terakhir)
- Breakdown pengeluaran per kategori
- Top 10 pengeluaran terbesar bulan ini
- Filter periode (harian, mingguan, bulanan, tahunan, custom)
- Filter kategori, rentang jumlah, dan status
- Export Excel dan PDF

**Kolom Tabel:**
- Tanggal dan nomor pengeluaran
- Kategori pengeluaran
- Keterangan detail
- Jumlah pengeluaran
- Penerima
- Nomor kuitansi
- Status approval

### 6. Laporan SHU (`ShuReport`)
**File:** `app/Filament/Pages/ShuReport.php`
**View:** `resources/views/filament/pages/shu-report.blade.php`
**URL:** `/admin/shu-report`

**Fitur:**
- Dual tab: Perhitungan SHU dan Distribusi Anggota
- Perhitungan SHU otomatis berdasarkan pendapatan dan pengeluaran
- Summary SHU tahun lalu, proyeksi tahun ini, anggota penerima, dan rata-rata
- Grafik trend SHU (5 tahun terakhir)
- Aturan distribusi SHU (50% simpanan, 50% transaksi)
- Top 10 penerima SHU
- Status pembayaran SHU
- Filter berdasarkan tahun dan status

**Formula Distribusi:**
- **Bagian Simpanan (50%):** `(Simpanan Anggota / Total Simpanan) × 50% × Total SHU`
- **Bagian Transaksi (50%):** `(Transaksi Anggota / Total Transaksi) × 50% × Total SHU`

**Tab Perhitungan SHU:**
- Tahun perhitungan
- Total pendapatan dan pengeluaran
- Total SHU yang dihasilkan
- Status distribusi
- Penanggung jawab

**Tab Distribusi Anggota:**
- Bagian simpanan dan transaksi per anggota
- Total bagian dan persentase
- Status pembayaran
- Tanggal pembayaran

### 7. Laporan Inventaris (Enhanced)
**File:** `app/Filament/Pages/InventoryReport.php` (existing, enhanced)
**URL:** `/admin/inventory-report`

**Existing Features:**
- Laporan persediaan barang lengkap
- Status stok (normal, rendah, habis)
- Nilai inventaris
- Filter kategori dan status stok
- Export Excel dan PDF

## Technical Implementation

### Database Models Used
- `Sale` - Data penjualan
- `Purchase` - Data pembelian
- `Expense` - Data pengeluaran
- `SavingsTransaction` - Transaksi simpanan
- `Loan` - Data pinjaman
- `LoanPayment` - Pembayaran cicilan
- `ShuDistribution` - Distribusi SHU
- `ShuMemberShare` - Bagian SHU per anggota
- `Product` - Data produk/inventaris
- `User` - Data anggota

### Key Features
1. **Multi-period Filtering:** Harian, mingguan, bulanan, tahunan, custom range
2. **Real-time Calculations:** Otomatis menghitung proyeksi dan trend
3. **Interactive Charts:** Menggunakan Chart.js untuk visualisasi data
4. **Export Functionality:** Excel dan PDF export untuk semua laporan
5. **Responsive Design:** Mobile-friendly interface
6. **Role-based Access:** Berdasarkan cooperation_id user yang login

### File Structure
```
app/Filament/Pages/
├── ReportDashboard.php
├── FinancialReport.php
├── SavingsReport.php
├── LoanReport.php
├── ExpenseReport.php
├── ShuReport.php
└── InventoryReport.php (existing)

resources/views/filament/pages/
├── report-dashboard.blade.php
├── financial-report.blade.php
├── savings-report.blade.php
├── loan-report.blade.php
├── expense-report.blade.php
├── shu-report.blade.php
└── inventory-report.blade.php (existing)
```

### Navigation Structure
Semua laporan diorganisir dalam navigation group "Laporan" dengan urutan:
1. Dashboard Laporan (navigationSort: 1)
2. Laporan Keuangan
3. Laporan Simpanan
4. Laporan Pinjaman
5. Laporan Pengeluaran
6. Laporan SHU
7. Laporan Inventaris

### Security & Performance
- Semua query difilter berdasarkan `cooperation_id` user yang login
- Pagination otomatis untuk tabel besar
- Lazy loading untuk chart data
- Caching untuk query yang complex (recommended untuk production)

## Usage Instructions

### Accessing Reports
1. Login ke admin panel Filament
2. Navigate ke menu "Laporan"
3. Pilih laporan yang diinginkan
4. Gunakan filter untuk menyesuaikan data
5. Export atau print sesuai kebutuhan

### SHU Calculation
1. Buka Laporan SHU
2. Tab "Perhitungan SHU"
3. Klik "Hitung SHU Otomatis"
4. System akan menghitung SHU berdasarkan data tahun sebelumnya
5. Review hasil dan distribusi per anggota

### Dashboard Overview
Dashboard laporan memberikan snapshot lengkap kondisi koperasi:
- Financial performance
- Member statistics
- Inventory alerts
- Recent transactions
- Quick access to detailed reports

## Future Enhancements
1. Email/WhatsApp notification untuk laporan berkala
2. Advanced analytics dan forecasting
3. Comparative analysis antar periode
4. Custom report builder
5. API endpoints untuk integrasi external
6. Automated backup dan archiving

## Dependencies
- Filament PHP
- Laravel Excel (Maatwebsite)
- Chart.js
- Carbon (Date manipulation)
- DomPDF (PDF export)
