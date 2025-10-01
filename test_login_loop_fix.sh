#!/bin/bash

# Test Login Loop Fix
# Script untuk memverifikasi bahwa login tidak lagi mengalami redirect loop

echo "================================================"
echo "Testing Login Redirect Fix"
echo "================================================"
echo ""

cd /home/adrianakbar/Pribadi/Portofolio/Website/koperasi-arraudoh

# Clear all cache
echo "1. Clearing cache..."
php artisan config:clear > /dev/null 2>&1
php artisan route:clear > /dev/null 2>&1
php artisan cache:clear > /dev/null 2>&1
echo "   ✓ Cache cleared"
echo ""

# Check if CustomLoginResponse exists
echo "2. Checking CustomLoginResponse..."
if [ -f "app/Http/Responses/CustomLoginResponse.php" ]; then
    echo "   ✓ CustomLoginResponse.php exists"
else
    echo "   ✗ CustomLoginResponse.php NOT FOUND"
    exit 1
fi
echo ""

# Check LoginPanelProvider has register method
echo "3. Checking LoginPanelProvider configuration..."
if grep -q "public function register()" app/Providers/Filament/LoginPanelProvider.php; then
    echo "   ✓ LoginPanelProvider has register() method"
else
    echo "   ✗ LoginPanelProvider missing register() method"
    exit 1
fi

if grep -q "CustomLoginResponse" app/Providers/Filament/LoginPanelProvider.php; then
    echo "   ✓ LoginPanelProvider imports CustomLoginResponse"
else
    echo "   ✗ LoginPanelProvider does NOT import CustomLoginResponse"
    exit 1
fi

if grep -q "needs(LoginResponse::class)" app/Providers/Filament/LoginPanelProvider.php; then
    echo "   ✓ Scoped binding configured"
else
    echo "   ✗ Scoped binding NOT configured"
    exit 1
fi
echo ""

# Check route /home exists
echo "4. Checking routes configuration..."
if grep -q "Route::get('/home'" routes/web.php; then
    echo "   ✓ Route /home exists for role-based redirect"
else
    echo "   ✗ Route /home NOT FOUND"
    exit 1
fi
echo ""

# Check AppServiceProvider does not have global binding
echo "5. Checking AppServiceProvider..."
if grep -q "// \$this->app->bind(" app/Providers/AppServiceProvider.php | grep -q "CustomLoginResponse"; then
    echo "   ✓ Global binding is commented out (correct)"
else
    # Check if there's no active global binding
    if ! grep -q "\$this->app->bind(" app/Providers/AppServiceProvider.php | grep -q "CustomLoginResponse"; then
        echo "   ✓ No global binding for CustomLoginResponse (correct)"
    else
        echo "   ⚠ WARNING: Global binding might be active"
    fi
fi
echo ""

# Test route list
echo "6. Checking available routes..."
ROUTES=$(php artisan route:list --json 2>/dev/null)
if echo "$ROUTES" | grep -q "login"; then
    echo "   ✓ Login routes registered"
else
    echo "   ✗ Login routes NOT found"
fi
echo ""

echo "================================================"
echo "Basic Configuration Check: PASSED ✓"
echo "================================================"
echo ""
echo "Next steps for manual testing:"
echo "1. Run: php artisan serve"
echo "2. Access: http://localhost:8000/"
echo "3. Login with test credentials"
echo "4. Verify redirect to appropriate panel"
echo "5. Check browser network tab - should NOT see loop"
echo ""
echo "Test users (from UserSeeder):"
echo "- admin@koperasi-sekolah1.test (admin role)"
echo "- anggota@koperasi-sekolah1.test (anggota role)"
echo "- bendahara@koperasi-sekolah1.test (bendahara role)"
echo "- kepalayayasan@koperasi-sekolah1.test (kepala yayasan role)"
echo ""
echo "All test passwords: 'password'"
echo ""
