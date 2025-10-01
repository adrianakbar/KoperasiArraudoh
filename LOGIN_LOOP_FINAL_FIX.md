# Login Redirect Loop Fix - FINAL SOLUTION - Oktober 2025

## Timeline Masalah

### Masalah 1: Login Loop ke Root `/`
Setelah user klik "Sign In", terjadi redirect loop ke `/` berulang kali.

### Masalah 2: Type Mismatch dengan Livewire
```
CustomLoginResponse::toResponse(): Return value must be of type 
Illuminate\Http\RedirectResponse, Livewire\Redirector returned
```
Scoped binding gagal karena Livewire mengembalikan `Redirector` bukan `RedirectResponse`.

### Masalah 3: Authenticated User Loop (ERR_TOO_MANY_REDIRECTS)
Setelah fix dengan `getRedirectUrl()`, user authenticated mengakses `/` loop kembali ke `/` karena Filament home route conflict.

## Solusi Final (3-Layer Defense)

### Layer 1: Custom Login Page dengan getRedirectUrl()

**File**: `app/Filament/Pages/Auth/Login.php`

```php
<?php

namespace App\Filament\Pages\Auth;

use App\Models\Roles;
use App\Models\UserRole;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Login extends BaseLogin
{
    /**
     * Override redirect URL after successful login.
     * Return type: string (compatible with Livewire)
     */
    protected function getRedirectUrl(): string
    {
        $user = Auth::user();
        
        if (!$user) {
            return '/anggota/simpanan';
        }
        
        $userRole = UserRole::where('user_id', $user->id)->first();
        
        if ($userRole) {
            $role = Roles::find($userRole->role_id);
            
            if ($role) {
                return match ($role->name) {
                    'admin' => '/admin',
                    'anggota' => '/anggota/simpanan',
                    'bendahara' => '/bendahara',
                    'kepala_yayasan', 'kepalayayasan' => '/kepalayayasan/financial-report',
                    default => '/anggota/simpanan'
                };
            }
        }
        
        return '/anggota/simpanan';
    }
}
```

**Fungsi**: Menentukan redirect URL **setelah** authentication berhasil.

### Layer 2: RedirectIfAuthenticated Middleware

**File**: `app/Http/Middleware/RedirectIfAuthenticated.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserRole;
use App\Models\Roles;

class RedirectIfAuthenticated
{
    /**
     * Redirect authenticated users away from login page.
     * Prevents ERR_TOO_MANY_REDIRECTS.
     */
    public function handle(Request $request, Closure $next)
    {
        // Only intercept root path or login path
        if (Auth::check() && ($request->is('/') || $request->is('login'))) {
            $user = Auth::user();
            $userRole = UserRole::where('user_id', $user->id)->first();
            
            if ($userRole) {
                $role = Roles::find($userRole->role_id);
                
                if ($role) {
                    $redirectUrl = match ($role->name) {
                        'admin' => '/admin',
                        'anggota' => '/anggota/simpanan',
                        'bendahara' => '/bendahara',
                        'kepala_yayasan', 'kepalayayasan' => '/kepalayayasan/financial-report',
                        default => '/anggota/simpanan'
                    };
                    
                    return redirect($redirectUrl);
                }
            }
            
            return redirect('/anggota/simpanan');
        }
        
        return $next($request);
    }
}
```

**Fungsi**: Mencegah authenticated user mengakses `/` atau `/login`, langsung redirect ke dashboard mereka.

### Layer 3: LoginPanelProvider Configuration

**File**: `app/Providers/Filament/LoginPanelProvider.php`

```php
use App\Filament\Pages\Auth\Login;

public function panel(Panel $panel): Panel
{
    return $panel
        ->id('login')
        ->path('/')
        ->login(Login::class)  // Custom Login page
        ->loginRouteSlug('login')
        ->middleware([
            EncryptCookies::class,
            AddQueuedCookiesToResponse::class,
            StartSession::class,
            AuthenticateSession::class,
            ShareErrorsFromSession::class,
            VerifyCsrfToken::class,
            SubstituteBindings::class,
            DisableBladeIconComponents::class,
            DispatchServingFilamentEvent::class,
            \App\Http\Middleware\RedirectIfAuthenticated::class, // ← KEY FIX
        ])
        ->authMiddleware([
            Authenticate::class,
        ]);
}
```

**Fungsi**: Mendaftarkan custom Login page dan middleware.

## Flow Lengkap

### Scenario 1: User Belum Login Mengakses `/`

1. User akses `/`
2. `RedirectIfAuthenticated` middleware: `Auth::check()` = false → pass
3. Tampilkan login form
4. User submit credentials
5. Filament validasi → success
6. `Login::getRedirectUrl()` dipanggil → return `/admin` (misal)
7. Redirect ke `/admin`
8. `RedirectBasedOnRole` middleware verifikasi access
9. User lihat admin dashboard

### Scenario 2: User Sudah Login Mengakses `/`

1. User akses `/` (misal: refresh atau bookmark)
2. `RedirectIfAuthenticated` middleware: `Auth::check()` = true
3. Baca role dari database
4. **Langsung redirect ke dashboard** (misal: `/admin`)
5. User lihat admin dashboard
6. **Tidak ada loop!**

### Scenario 3: User Sudah Login Mengakses `/login`

1. User akses `/login`
2. `RedirectIfAuthenticated` middleware: `Auth::check()` = true AND `$request->is('login')` = true
3. **Langsung redirect ke dashboard**
4. Tidak perlu tampilkan login form lagi

## Kenapa 3 Layer?

| Layer | Fungsi | Kapan Aktif |
|-------|--------|-------------|
| **getRedirectUrl()** | Handle redirect **setelah** login berhasil | POST login submit |
| **RedirectIfAuthenticated** | Prevent authenticated users dari access login page | GET `/` atau `/login` |
| **RedirectBasedOnRole** | Security: Verify access ke panel | Setiap request ke panel |

**Defense-in-depth**: Setiap layer punya tanggung jawab spesifik, tidak saling overlap.

## File yang Dimodifikasi

1. ✅ `app/Filament/Pages/Auth/Login.php` - Custom login dengan getRedirectUrl()
2. ✅ `app/Http/Middleware/RedirectIfAuthenticated.php` - NEW middleware
3. ✅ `app/Providers/Filament/LoginPanelProvider.php` - Register Login + Middleware
4. ✅ `routes/web.php` - Fallback `/home` route (tidak diubah)

## Testing

### Test 1: Login Baru
```bash
1. Akses http://localhost:8000/
2. Login dengan admin@koperasi-sekolah1.test / password
3. Harusnya redirect langsung ke /admin
4. Verifikasi: Tidak ada loop, lihat admin dashboard
```

### Test 2: User Sudah Login
```bash
1. Login sebagai admin
2. Akses http://localhost:8000/ di tab baru
3. Harusnya LANGSUNG redirect ke /admin
4. Tidak melihat login form
5. Verifikasi: Tidak ada loop
```

### Test 3: Logout dan Login Lagi
```bash
1. Logout dari admin panel
2. Harusnya redirect ke /login
3. Login lagi
4. Harusnya redirect ke /admin
5. Verifikasi: Semua berjalan mulus
```

### Test 4: Different Roles
```bash
Test dengan setiap role:
- admin@koperasi-sekolah1.test → /admin
- anggota@koperasi-sekolah1.test → /anggota/simpanan
- bendahara@koperasi-sekolah1.test → /bendahara
- kepalayayasan@koperasi-sekolah1.test → /kepalayayasan/financial-report
```

## Troubleshooting

### Masih Loop?
```bash
# Clear semua cache
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan view:clear

# Clear browser cache
Ctrl+Shift+Delete → Clear cookies untuk localhost
```

### Redirect ke /home?
Itu normal! `/home` route adalah fallback yang kemudian redirect ke dashboard sesuai role.

### Error 500?
```bash
# Check log
tail -50 storage/logs/laravel.log

# Common issues:
# - Typo di class name
# - Import statements salah
# - Cache tidak clear
```

## Kesimpulan

**Root Cause**: Filament default home route conflict dengan authenticated users → loop

**Solution**: Middleware `RedirectIfAuthenticated` mencegat request ke `/` dari authenticated users dan redirect ke dashboard mereka **sebelum** Filament home controller dijalankan.

**Result**: ✅ Tidak ada loop, ✅ Clean UX, ✅ Security terjaga

## References

- Filament v3 Authentication Documentation
- Laravel Middleware Documentation
- MULTI_ROLE_LOGIN_DOCUMENTATION.md
- LOGIN_REDIRECT_FIX_DOCUMENTATION.md (previous attempts)
