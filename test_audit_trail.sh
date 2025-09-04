#!/bin/bash

# Test Script for Audit Trail Feature
# Run this script to test all audit trail functionality

echo "🧪 Starting Audit Trail Testing..."
echo "=================================="

# Change to project directory
cd "$(dirname "$0")"

# Function to run tests and check results
run_test() {
    local test_name="$1"
    local test_file="$2"
    
    echo ""
    echo "🔬 Running: $test_name"
    echo "-------------------"
    
    if php artisan test tests/Feature/$test_file; then
        echo "✅ $test_name: PASSED"
    else
        echo "❌ $test_name: FAILED"
        return 1
    fi
}

# Clear cache before testing
echo "🧹 Clearing caches..."
php artisan optimize:clear > /dev/null 2>&1

# Run migration to ensure database is up to date
echo "🗃️  Running migrations..."
php artisan migrate:fresh --seed > /dev/null 2>&1

echo ""
echo "🚀 Running Test Suite..."
echo "========================"

# Initialize error counter
errors=0

# Run Core Audit Trail Tests
run_test "Core Audit Trail Functionality" "AuditTrailTest.php"
if [ $? -ne 0 ]; then ((errors++)); fi

# Run Filament Resource Tests
run_test "Filament Resources" "AuditTrailFilamentTest.php"
if [ $? -ne 0 ]; then ((errors++)); fi

# Run Middleware and Observer Tests
run_test "Middleware & Observer" "AuditTrailMiddlewareObserverTest.php"
if [ $? -ne 0 ]; then ((errors++)); fi

# Run Authentication Tests
run_test "Authentication Events" "AuditTrailAuthenticationTest.php"
if [ $? -ne 0 ]; then ((errors++)); fi

echo ""
echo "📊 Test Summary"
echo "==============="

if [ $errors -eq 0 ]; then
    echo "🎉 All tests passed successfully!"
    echo ""
    echo "✅ Core audit trail functionality working"
    echo "✅ Filament resources working"
    echo "✅ Middleware and observers working"
    echo "✅ Authentication logging working"
    echo ""
    echo "🔒 Your audit trail system is ready for production!"
else
    echo "⚠️  $errors test(s) failed. Please check the output above."
    echo ""
    echo "🔧 Common fixes:"
    echo "   - Run 'php artisan migrate:fresh --seed'"
    echo "   - Check database configuration"
    echo "   - Ensure all dependencies are installed"
    echo "   - Verify audit trail configuration"
fi

echo ""
echo "🏁 Testing completed!"
exit $errors
