#!/bin/bash

echo "🧪 Running Stock Management Tests - Koperasi Arraudoh"
echo "=================================================="
echo ""

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    print_error "artisan file not found. Please run this script from the Laravel project root."
    exit 1
fi

print_status "Preparing test environment..."

# Check if .env.testing exists
if [ ! -f ".env.testing" ]; then
    print_warning ".env.testing not found. Creating from .env..."
    cp .env .env.testing
    
    # Update database name for testing
    if command -v sed >/dev/null 2>&1; then
        sed -i 's/DB_DATABASE=.*/DB_DATABASE=koperasi_arraudoh_testing/' .env.testing
    else
        print_warning "sed command not found. Please manually update DB_DATABASE in .env.testing"
    fi
fi

# Clear any cached config
print_status "Clearing application cache..."
php artisan config:clear --env=testing

# Run database migrations for testing
print_status "Setting up test database..."
php artisan migrate:fresh --env=testing --seed

if [ $? -ne 0 ]; then
    print_error "Failed to migrate test database. Please check your database configuration."
    exit 1
fi

print_success "Test database setup complete!"
echo ""

# Run Unit Tests
print_status "Running Unit Tests..."
echo "----------------------------------------"
echo ""

print_status "🔧 Testing Stock Management Core..."
vendor/bin/phpunit tests/Unit/StockManagementTest.php --testdox

if [ $? -eq 0 ]; then
    print_success "Stock Management Unit Tests passed!"
else
    print_error "Stock Management Unit Tests failed!"
fi

echo ""

print_status "🔧 Testing Stock Movement Service..."
vendor/bin/phpunit tests/Unit/StockMovementServiceTest.php --testdox

if [ $? -eq 0 ]; then
    print_success "Stock Movement Service Tests passed!"
else
    print_error "Stock Movement Service Tests failed!"
fi

echo ""

# Run Feature Tests
print_status "Running Feature Tests..."
echo "----------------------------------------"
echo ""

print_status "🌐 Testing Stock Management Features..."
vendor/bin/phpunit tests/Feature/StockManagementFeatureTest.php --testdox

if [ $? -eq 0 ]; then
    print_success "Stock Management Feature Tests passed!"
else
    print_error "Stock Management Feature Tests failed!"
fi

echo ""

# Run all stock-related tests together
print_status "Running Complete Stock Test Suite..."
echo "----------------------------------------"
echo ""

vendor/bin/phpunit tests/Unit/StockManagementTest.php tests/Unit/StockMovementServiceTest.php tests/Feature/StockManagementFeatureTest.php --coverage-html reports/coverage

if [ $? -eq 0 ]; then
    print_success "All Stock Tests passed! 🎉"
    echo ""
    print_status "Test coverage report generated in: reports/coverage/index.html"
else
    print_error "Some tests failed. Please check the output above."
fi

echo ""

# Optional: Run specific test scenarios
print_status "Additional Test Scenarios Available:"
echo "------------------------------------"
echo ""
echo "1. Test Low Stock Alerts:"
echo "   php artisan db:seed --class=ProductLowStockTestSeeder --env=testing"
echo ""
echo "2. Generate Stock Movement Test Data:"
echo "   php artisan db:seed --class=StockMovementTestSeeder --env=testing"
echo ""
echo "3. Run specific test method:"
echo "   vendor/bin/phpunit --filter=test_method_name"
echo ""
echo "4. Run tests with detailed output:"
echo "   vendor/bin/phpunit tests/Unit/StockManagementTest.php --verbose"
echo ""

# Performance Tests
print_status "Running Performance Tests..."
echo "----------------------------------------"
echo ""

print_status "Creating large dataset for performance testing..."

# Create many products and movements for performance testing
php artisan tinker --execute="
\$cooperation = App\Models\Cooperation::first();
\$category = App\Models\ProductCategory::first();
\$user = App\Models\User::first();

if (\$cooperation && \$category && \$user) {
    // Create 100 test products
    \$products = App\Models\Product::factory(100)->create([
        'cooperation_id' => \$cooperation->id,
        'product_category_id' => \$category->id
    ]);
    
    // Create 1000 stock movements
    \$products->each(function(\$product) use (\$user) {
        App\Models\StockMovementLog::factory(10)
            ->forProduct(\$product)
            ->byUser(\$user)
            ->create();
    });
    
    echo 'Performance test data created: 100 products, 1000 movements';
} else {
    echo 'Please ensure basic data exists (cooperation, category, user)';
}
"

print_status "Testing query performance..."

# Test query performance
php artisan tinker --execute="
\$start = microtime(true);

// Test complex query performance
\$cooperation = App\Models\Cooperation::first();
if (\$cooperation) {
    \$result = App\Models\StockMovementLog::with(['product', 'creator'])
        ->where('cooperation_id', \$cooperation->id)
        ->whereBetween('created_at', [now()->subDays(30), now()])
        ->orderBy('created_at', 'desc')
        ->paginate(50);
        
    \$end = microtime(true);
    \$duration = round((\$end - \$start) * 1000, 2);
    
    echo \"Query executed in {\$duration}ms\";
    echo \"Found {\$result->total()} movements\";
} else {
    echo 'No cooperation found for testing';
}
"

echo ""
print_success "Stock Management Testing Complete!"
echo ""
print_status "Summary:"
echo "- Unit tests for core stock functionality"
echo "- Service layer testing"
echo "- Feature tests for UI integration"
echo "- Performance testing with large datasets"
echo ""
print_status "For continuous testing, you can add these tests to your CI/CD pipeline:"
echo "vendor/bin/phpunit tests/Unit/Stock* tests/Feature/Stock*"
echo ""

# Clean up test environment
print_status "Cleaning up test environment..."
php artisan config:clear --env=testing

print_success "Testing script completed! 🚀"
