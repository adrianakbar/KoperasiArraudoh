#!/bin/bash

# Test script untuk memverifikasi login redirect functionality
echo "=== Testing Login Redirect System ==="
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}1. Running PHP Unit Tests for Login Redirect...${NC}"
echo ""

# Run the specific test class
php artisan test tests/Feature/LoginRedirectTest.php --verbose

echo ""
echo -e "${BLUE}2. Testing Manual Login Flow...${NC}"
echo ""

# Test basic route availability
echo "Checking if routes are available:"
echo "- Admin login route:"
php artisan route:list | grep "admin/login" || echo "  ❌ Admin login route not found"

echo "- Redirect routes:"
php artisan route:list | grep -E "(login|admin)" | head -3

echo ""
echo -e "${BLUE}3. Testing Role Detection...${NC}"
echo ""

# Test role detection with tinker
php artisan tinker --execute="
echo 'Testing role detection for existing users:' . PHP_EOL;
\$users = \App\Models\User::with('roles')->take(3)->get();
foreach (\$users as \$user) {
    \$userRole = \App\Models\UserRole::where('user_id', \$user->id)->first();
    \$role = \$userRole ? \App\Models\Roles::find(\$userRole->role_id) : null;
    echo '- ' . \$user->email . ' => Role: ' . (\$role ? \$role->name : 'No role') . PHP_EOL;
}
"

echo ""
echo -e "${BLUE}4. Testing CustomLoginResponse Binding...${NC}"
echo ""

php artisan tinker --execute="
\$binding = app('Filament\Http\Responses\Auth\Contracts\LoginResponse');
echo 'LoginResponse is bound to: ' . get_class(\$binding) . PHP_EOL;
if (\$binding instanceof \App\Http\Responses\CustomLoginResponse) {
    echo '✅ CustomLoginResponse is properly bound' . PHP_EOL;
} else {
    echo '❌ CustomLoginResponse binding failed' . PHP_EOL;
}
"

echo ""
echo -e "${BLUE}5. Testing Middleware Registration...${NC}"
echo ""

php artisan tinker --execute="
\$middleware = app()->make('router')->getMiddleware();
if (isset(\$middleware['redirect.role'])) {
    echo '✅ RedirectBasedOnRole middleware is registered' . PHP_EOL;
} else {
    echo '❌ RedirectBasedOnRole middleware not found' . PHP_EOL;
}
"

echo ""
echo -e "${YELLOW}=== Manual Testing Instructions ===${NC}"
echo ""
echo "To manually test the login redirect system:"
echo ""
echo "1. Start the development server:"
echo "   php artisan serve"
echo ""
echo "2. Open your browser and go to: http://127.0.0.1:8000/admin/login"
echo ""
echo "3. Test with these credentials:"
echo "   - admin@koperasi-arraudoh.test / password (should stay in /admin)"
echo "   - anggota@test.com / password (should redirect to /anggota/simpanan)"
echo "   - bendahara@test.com / password (should redirect to /bendahara)"
echo "   - kepalayayasan@test.com / password (should redirect to /kepalayayasan/financial-report)"
echo ""
echo "4. Verify that:"
echo "   - Login happens without refresh"
echo "   - No 'Login berhasil!' message appears"
echo "   - Redirect happens immediately after successful login"
echo "   - Users cannot access admin panel unless they have admin role"
echo ""
echo -e "${GREEN}=== Test Complete ===${NC}"