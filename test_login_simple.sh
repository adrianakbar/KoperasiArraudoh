#!/bin/bash

# Simple test script untuk memverifikasi login redirect tanpa database testing
echo "=== Simple Login Redirect System Test ==="
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}1. Testing Routes Availability...${NC}"

# Test if admin login route exists
if php artisan route:list | grep -q "admin/login"; then
    echo "✅ Admin login route available"
else
    echo "❌ Admin login route not found"
fi

# Test if redirect routes work
if php artisan route:list | grep -q "login.*admin/login"; then
    echo "✅ Login redirect route available"
else
    echo "⚠️  Login redirect route might not be available"
fi

echo ""
echo -e "${BLUE}2. Testing CustomLoginResponse Binding...${NC}"

# Test CustomLoginResponse binding
php artisan tinker --execute="
try {
    \$binding = app('Filament\Http\Responses\Auth\Contracts\LoginResponse');
    if (\$binding instanceof \App\Http\Responses\CustomLoginResponse) {
        echo '✅ CustomLoginResponse is properly bound' . PHP_EOL;
    } else {
        echo '❌ CustomLoginResponse binding failed: ' . get_class(\$binding) . PHP_EOL;
    }
} catch (Exception \$e) {
    echo '❌ Error testing binding: ' . \$e->getMessage() . PHP_EOL;
}
"

echo ""
echo -e "${BLUE}3. Testing Middleware Registration...${NC}"

# Test middleware registration
php artisan tinker --execute="
try {
    \$middleware = app()->make('router')->getMiddleware();
    if (isset(\$middleware['redirect.role'])) {
        echo '✅ RedirectBasedOnRole middleware is registered' . PHP_EOL;
    } else {
        echo '❌ RedirectBasedOnRole middleware not found' . PHP_EOL;
    }
} catch (Exception \$e) {
    echo '❌ Error testing middleware: ' . \$e->getMessage() . PHP_EOL;
}
"

echo ""
echo -e "${BLUE}4. Testing Role Data Availability...${NC}"

# Test if roles and users exist
php artisan tinker --execute="
try {
    \$userCount = \App\Models\User::count();
    \$roleCount = \App\Models\Roles::count();
    \$userRoleCount = \App\Models\UserRole::count();
    
    echo 'Database Status:' . PHP_EOL;
    echo '- Users: ' . \$userCount . PHP_EOL;
    echo '- Roles: ' . \$roleCount . PHP_EOL;
    echo '- User Role Assignments: ' . \$userRoleCount . PHP_EOL;
    
    if (\$userCount > 0 && \$roleCount > 0 && \$userRoleCount > 0) {
        echo '✅ Test data is available' . PHP_EOL;
    } else {
        echo '⚠️  Limited test data available' . PHP_EOL;
    }
} catch (Exception \$e) {
    echo '❌ Error checking database: ' . \$e->getMessage() . PHP_EOL;
}
"

echo ""
echo -e "${BLUE}5. Testing Core Files Existence...${NC}"

# Check if core files exist
files=(
    "app/Http/Responses/CustomLoginResponse.php"
    "app/Http/Middleware/RedirectBasedOnRole.php"
    "app/Providers/Filament/AdminPanelProvider.php"
    "resources/views/filament/head.blade.php"
)

for file in "${files[@]}"; do
    if [ -f "$file" ]; then
        echo "✅ $file exists"
    else
        echo "❌ $file not found"
    fi
done

echo ""
echo -e "${YELLOW}=== Manual Testing Checklist ===${NC}"
echo ""
echo "To verify the login redirect system works:"
echo ""
echo "1. Start server: php artisan serve"
echo "2. Go to: http://127.0.0.1:8000/admin/login"
echo "3. Test these login scenarios:"
echo ""
echo "   Test Users:"
echo "   ├── admin@koperasi-arraudoh.test"
echo "   ├── anggota@test.com"  
echo "   ├── bendahara@test.com"
echo "   └── kepalayayasan@test.com"
echo ""
echo "   Expected Results:"
echo "   ├── Admin should stay in /admin"
echo "   ├── Anggota should redirect to /anggota/simpanan"
echo "   ├── Bendahara should redirect to /bendahara"
echo "   └── Kepala Yayasan should redirect to /kepalayayasan/financial-report"
echo ""
echo "4. Verify:"
echo "   ✓ No refresh needed after login"
echo "   ✓ No 'Login berhasil!' message appears"
echo "   ✓ Redirect happens immediately"
echo "   ✓ Non-admin users cannot access /admin dashboard"
echo ""
echo -e "${GREEN}=== Testing Complete ===${NC}"

echo ""
echo "For detailed testing, you can also run:"
echo "php artisan test --filter=CustomLoginResponse"
echo "(Note: May require database setup for full test suite)"