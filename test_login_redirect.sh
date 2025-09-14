#!/bin/bash

# Test script untuk memverifikasi login redirect functionality
echo "=== Testing Login Redirect Functionality ==="
echo ""

# Test 1: Check if CustomLoginResponse is properly bound
echo "1. Checking if CustomLoginResponse is properly bound..."
php artisan tinker --execute="
\$binding = app()->make(\Filament\Http\Responses\Auth\Contracts\LoginResponse::class);
echo 'LoginResponse binding: ' . get_class(\$binding) . PHP_EOL;
"

echo ""

# Test 2: Check if CustomLogoutResponse is properly bound
echo "2. Checking if CustomLogoutResponse is properly bound..."
php artisan tinker --execute="
\$binding = app()->make(\Filament\Http\Responses\Auth\Contracts\LogoutResponse::class);
echo 'LogoutResponse binding: ' . get_class(\$binding) . PHP_EOL;
"

echo ""

# Test 3: Check if routes are working
echo "3. Checking if panel routes are available..."
php artisan route:list | grep -E "(admin|anggota|bendahara|kepalayayasan|login)" | head -10

echo ""
echo "=== Test completed ==="
echo ""
echo "To manually test login redirect:"
echo "1. Open http://127.0.0.1:8001 in your browser"
echo "2. Login with any valid user credentials"
echo "3. Check if it redirects immediately to the correct panel based on user role"
echo "4. No refresh should be needed"
