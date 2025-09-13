# Dokumentasi Sistem Login Multi-Role (Unified Login)

## Overview
Sistem login multi-role telah berhasil diimplementasi dengan **SATU halaman login** yang akan otomatis mendeteksi role pengguna setelah login dan mengarahkan ke panel yang sesuai:
- `/admin` - untuk role admin
- `/anggota` - untuk role anggota  
- `/bendahara` - untuk role bendahara
- `/kepalayayasan` - untuk role kepalayayasan

## Cara Kerja Sistem

### 1. Unified Login System
- **Hanya ada SATU halaman login**: `/login`
- Setelah user berhasil login, sistem otomatis mendeteksi role dan redirect ke panel yang sesuai
- Tidak perlu memilih role saat login

### 2. Auto-Redirect Berdasarkan Role
```
User Login → System deteksi role → Redirect otomatis:
- admin → /admin
- anggota → /anggota  
- bendahara → /bendahara
- kepalayayasan → /kepalayayasan
```

### 3. Root Access Protection
- Akses `/` → otomatis redirect ke `/login` jika belum login
- Akses `/` → otomatis redirect ke dashboard sesuai role jika sudah login

## Struktur yang Dibuat

### 1. Panel Providers
- `LoginPanelProvider.php` - Panel utama untuk login (default)
- `AdminPanelProvider.php` - Panel untuk admin (warna hijau, tanpa login)
- `AnggotaPanelProvider.php` - Panel untuk anggota (warna biru, tanpa login)
- `BendaharaPanelProvider.php` - Panel untuk bendahara (warna amber, tanpa login)
- `KepalayayasanPanelProvider.php` - Panel untuk kepala yayasan (warna purple, tanpa login)

### 2. Custom Login Response
- `CustomLoginResponse.php` - Menangani redirect otomatis setelah login berdasarkan role

### 3. Role Permissions
Role baru yang ditambahkan:
- **bendahara**: Akses ke keuangan, transaksi, dan laporan
- **kepalayayasan**: Akses monitoring dan laporan
- **anggota**: Akses terbatas untuk anggota

## Akses Sistem

### URL Utama:
- **Login**: `http://127.0.0.1:8000/login` (SATU-SATUNYA halaman login)
- **Root**: `http://127.0.0.1:8000/` (otomatis redirect)

### Panel Dashboard (setelah login):
- Admin: `http://127.0.0.1:8000/admin`
- Anggota: `http://127.0.0.1:8000/anggota`
- Bendahara: `http://127.0.0.1:8000/bendahara`
- Kepala Yayasan: `http://127.0.0.1:8000/kepalayayasan`

### User Testing:
1. **Admin**: admin@koperasi-sekolah1.test / password
2. **Bendahara**: bendahara@test.com / password
3. **Kepala Yayasan**: kepalayayasan@test.com / password
4. **Anggota**: anggota@test.com / password

## Workflow Login

1. **User mengakses `/`** → redirect ke `/login`
2. **User mengisi form login** di `/login`
3. **Sistem validasi** username/password
4. **Setelah login berhasil** → sistem deteksi role user
5. **Auto redirect** ke panel sesuai role:
   - Admin → `/admin`
   - Bendahara → `/bendahara`
   - Kepala Yayasan → `/kepalayayasan`
   - Anggota → `/anggota`

## Features per Role

### Admin
- Akses penuh ke semua fitur sistem
- Manage users, roles, permissions
- Semua resources dan reports

### Bendahara  
- Dashboard keuangan
- Produk dan transaksi
- Simpanan dan pinjaman
- Pengeluaran
- Reports keuangan

### Kepala Yayasan
- Dashboard monitoring
- View users dan produk
- Reports dan laporan

### Anggota
- Dashboard anggota
- View produk
- View transaksi pribadi

## Keunggulan Sistem Baru

✅ **Unified Login**: Hanya satu halaman login untuk semua role
✅ **Auto-Detection**: Sistem otomatis deteksi role setelah login
✅ **Seamless UX**: User tidak perlu pilih role saat login
✅ **Secure**: Setiap panel hanya dapat diakses oleh role yang sesuai
✅ **Maintainable**: Lebih mudah maintenance dan development

## Testing
Server berjalan di: **http://127.0.0.1:8000**

### Cara Testing:
1. Akses http://127.0.0.1:8000
2. Login dengan salah satu user di atas
3. Sistem otomatis redirect ke panel yang sesuai dengan role
4. Coba logout dan login dengan user role berbeda

## Debug
URL debug untuk cek permissions: http://127.0.0.1:8000/debug-permissions

## Technical Notes

### Login Response Flow:
```php
Login Success → CustomLoginResponse::toResponse() 
             → Deteksi role user
             → Redirect berdasarkan role
```

### Panel Protection:
- Setiap panel (admin, anggota, bendahara, kepalayayasan) tidak memiliki halaman login sendiri
- Akses langsung ke panel tanpa login akan diarahkan ke halaman login utama
- Setelah login, user otomatis diarahkan ke panel yang sesuai dengan role-nya
