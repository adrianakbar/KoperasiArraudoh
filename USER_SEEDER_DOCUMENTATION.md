# User Seeder Documentation

## Overview
User Seeder untuk sistem Koperasi Ar-Raudhoh yang membuat user untuk setiap role yang tersedia dalam sistem.

## Seeder Files

### 1. UserSeeder.php
**Purpose**: Membuat user lengkap untuk production/development dengan data yang realistis

**Users Created**:
- **Administrator** (admin@koperasi-arraudoh.test) - Role: admin
- **Manager** (manager@koperasi-arraudoh.test) - Role: manager  
- **Kasir** (kasir@koperasi-arraudoh.test) - Role: cashier
- **Bendahara** (bendahara@koperasi-arraudoh.test) - Role: bendahara
- **Kepala Yayasan** (kepalayayasan@koperasi-arraudoh.test) - Role: kepalayayasan
- **Anggota 1** (anggota1@koperasi-arraudoh.test) - Role: anggota
- **Anggota 2** (anggota2@koperasi-arraudoh.test) - Role: anggota
- **Anggota 3** (anggota3@koperasi-arraudoh.test) - Role: anggota

### 2. TestUserSeeder.php
**Purpose**: Membuat user khusus untuk testing login redirect system

**Users Created**:
- **Test Admin** (admin@test.com) - Role: admin
- **Test Anggota** (anggota@test.com) - Role: anggota
- **Test Bendahara** (bendahara@test.com) - Role: bendahara
- **Test Kepala Yayasan** (kepalayayasan@test.com) - Role: kepalayayasan

## Features

### ✅ Smart Creation
- **Duplicate Prevention**: Cek existing users sebelum create
- **Role Assignment**: Otomatis assign role berdasarkan cooperation_id
- **Validation**: Verify role exists sebelum assignment

### ✅ Comprehensive Data
- **Complete Profile**: Name, email, phone, address, birth_date, gender, job
- **Member Numbers**: Unique member numbers per role (ADM001, MGR001, dll)
- **Security**: Encrypted passwords, email verification
- **Timestamps**: Proper join_date dan created_at

### ✅ Role Coverage
- **Admin**: Full system access
- **Manager**: Management functions
- **Cashier**: Transaction operations
- **Bendahara**: Financial operations
- **Kepala Yayasan**: Reports and oversight
- **Anggota**: Member savings and loans

## Usage

### Run Individual Seeders
```bash
# Production/Development users
php artisan db:seed --class=UserSeeder

# Test users for login redirect testing
php artisan db:seed --class=TestUserSeeder
```

### Run All Seeders
```bash
php artisan db:seed
```

### Refresh Database with Seeds
```bash
php artisan migrate:refresh --seed
```

## Login Credentials

### All Users Password: `password`

### Production Users (@koperasi-arraudoh.test)
- **admin@koperasi-arraudoh.test** - Administrator
- **manager@koperasi-arraudoh.test** - Manager
- **kasir@koperasi-arraudoh.test** - Kasir
- **bendahara@koperasi-arraudoh.test** - Bendahara
- **kepalayayasan@koperasi-arraudoh.test** - Kepala Yayasan
- **anggota1@koperasi-arraudoh.test** - Anggota Pertama
- **anggota2@koperasi-arraudoh.test** - Anggota Kedua
- **anggota3@koperasi-arraudoh.test** - Anggota Ketiga

### Test Users (@test.com)
- **admin@test.com** - Test Admin
- **anggota@test.com** - Test Anggota
- **bendahara@test.com** - Test Bendahara
- **kepalayayasan@test.com** - Test Kepala Yayasan

## Login Redirect Testing

### Expected Redirects (setelah login di /admin/login):
- **admin@test.com** → `/admin` (stays in admin panel)
- **anggota@test.com** → `/anggota/simpanan`
- **bendahara@test.com** → `/bendahara`
- **kepalayayasan@test.com** → `/kepalayayasan/financial-report`

## Data Structure

### User Fields
```php
[
    'cooperation_id' => 1,
    'member_number' => 'Unique_Code',
    'name' => 'Full Name',
    'email' => 'email@domain.test',
    'phone' => '08XXXXXXXXX',
    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD')),
    'address' => 'Complete Address',
    'birth_date' => 'YYYY-MM-DD',
    'gender' => 'male/female',
    'job' => 'Job Title',
    'profile_photo' => null,
    'join_date' => now(),
    'is_active' => true,
    'email_verified_at' => now(),
]
```

### Role Assignment
```php
UserRole::create([
    'user_id' => $user->id,
    'role_id' => $role->id,
]);
```

## Verification Commands

### Check Created Users
```bash
php artisan tinker --execute="
\$users = \App\Models\User::with('roles')->get();
foreach (\$users as \$user) {
    \$userRole = \App\Models\UserRole::where('user_id', \$user->id)->first();
    \$role = \$userRole ? \App\Models\Roles::find(\$userRole->role_id) : null;
    echo \$user->name . ' | ' . \$user->email . ' | ' . (\$role ? \$role->name : 'No Role') . PHP_EOL;
}
"
```

### Count Users by Role
```bash
php artisan tinker --execute="
\$roles = \App\Models\Roles::all();
foreach (\$roles as \$role) {
    \$count = \App\Models\UserRole::where('role_id', \$role->id)->count();
    echo \$role->name . ': ' . \$count . ' users' . PHP_EOL;
}
"
```

## Integration with Testing

### Login Redirect Tests
Test users dapat digunakan untuk:
- **Feature Tests**: `tests/Feature/LoginRedirectTest.php`
- **Manual Testing**: Browser testing dengan credentials di atas
- **Automated Testing**: PHPUnit test suite

### Test Script Integration
```bash
# Simple test dengan existing users
./test_login_simple.sh

# Comprehensive test
./test_login_redirect_complete.sh
```

## Database Dependencies

### Required Models
- `App\Models\User`
- `App\Models\Roles`
- `App\Models\UserRole`
- `App\Models\Cooperation`

### Required Seeders (run first)
1. `CooperationSeeder` - Creates cooperation data
2. `PermissionAndRoleSeeder` - Creates roles and permissions

## Error Handling

### Common Issues
- **Cooperation not found**: Seeder falls back to cooperation_id = 1
- **Role not found**: Skip role assignment with warning
- **Duplicate users**: Skip creation with notification
- **Missing cooperation_id**: Database error - ensure CooperationSeeder runs first

### Troubleshooting
```bash
# Check if cooperations exist
php artisan tinker --execute="echo 'Cooperations: ' . \App\Models\Cooperation::count();"

# Check if roles exist
php artisan tinker --execute="echo 'Roles: ' . \App\Models\Roles::count();"

# Reset and reseed
php artisan migrate:refresh --seed
```

---

**Last Updated**: October 1, 2025  
**Files**: UserSeeder.php, TestUserSeeder.php  
**Total Users**: 12 (8 production + 4 test users)  
**Roles Covered**: All 6 system roles