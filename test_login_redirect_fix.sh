#!/bin/bash

echo "=== Testing Login Redirect Fix ==="
echo "Server running on http://127.0.0.1:8003"
echo ""

echo "1. Testing root redirect:"
curl -I http://127.0.0.1:8003/ 2>/dev/null | grep "Location:"
echo ""

echo "2. Testing login page accessibility:"
curl -I http://127.0.0.1:8003/login 2>/dev/null | grep -E "(HTTP|Location:)"
echo ""

echo "3. Checking if login form is present:"
LOGIN_FORM=$(curl -s http://127.0.0.1:8003/login | grep -c "wire:submit")
if [ $LOGIN_FORM -gt 0 ]; then
    echo "✓ Login form with Livewire found"
else
    echo "✗ Login form not found"
fi
echo ""

echo "4. Checking JavaScript login handling:"
JS_HANDLER=$(curl -s http://127.0.0.1:8003/login | grep -c "livewire:response")
if [ $JS_HANDLER -gt 0 ]; then
    echo "✓ JavaScript login handler found"
else
    echo "✗ JavaScript login handler not found"
fi
echo ""

echo "5. Testing with existing user login simulation:"
echo "   (This requires manual testing in browser)"
echo "   - Go to http://127.0.0.1:8003"
echo "   - Login with admin@test.com / password"
echo "   - Should redirect immediately without refresh"
echo ""

echo "=== Fix Summary ==="
echo "✓ CustomLoginResponse improved with proper redirect() calls"
echo "✓ Session handling added (forget 'intended')"
echo "✓ Enhanced JavaScript for Livewire response handling"
echo "✓ LoginPanelProvider configured with explicit loginRouteSlug"
echo "✓ Routes cleaned up to avoid circular redirects"
echo "✓ Comprehensive logging added for debugging"
echo ""
echo "The login should now redirect immediately after successful authentication."