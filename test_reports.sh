#!/bin/bash

# Report Testing Script for Koperasi Arraudoh
# This script runs all report-related tests with various options

echo "🚀 Starting Report Testing Suite for Koperasi Arraudoh"
echo "=================================================="

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if Laravel is installed
if [ ! -f "artisan" ]; then
    print_error "Laravel artisan not found. Please run this script from the Laravel root directory."
    exit 1
fi

# Function to run specific test category
run_test_category() {
    local test_file=$1
    local description=$2
    
    print_status "Running $description..."
    echo "----------------------------------------"
    
    if php artisan test "$test_file" --stop-on-failure; then
        print_status "✅ $description completed successfully"
    else
        print_error "❌ $description failed"
        exit 1
    fi
    echo ""
}

# Main execution based on parameter
case "${1:-all}" in
    "financial")
        print_status "🏦 Testing Financial Reports Only"
        run_test_category "tests/Feature/Reports/FinancialReportTest.php" "Financial Report Tests"
        run_test_category "tests/Feature/Reports/FinancialReportEnhancedTest.php" "Enhanced Financial Report Tests"
        ;;
    
    "savings")
        print_status "💰 Testing Savings Reports Only"
        run_test_category "tests/Feature/Reports/SavingsReportTest.php" "Savings Report Tests"
        run_test_category "tests/Feature/Reports/SavingsReportEnhancedTest.php" "Enhanced Savings Report Tests"
        ;;
    
    "loans")
        print_status "💳 Testing Loan Reports Only"
        run_test_category "tests/Feature/Reports/LoanReportTest.php" "Loan Report Tests"
        run_test_category "tests/Feature/Reports/LoanReportEnhancedTest.php" "Enhanced Loan Report Tests"
        ;;
    
    "expenses")
        print_status "💸 Testing Expense Reports Only"
        run_test_category "tests/Feature/Reports/ExpenseReportTest.php" "Expense Report Tests"
        run_test_category "tests/Feature/Reports/ExpenseReportEnhancedTest.php" "Enhanced Expense Report Tests"
        ;;
    
    "shu")
        print_status "📊 Testing SHU Reports Only"
        run_test_category "tests/Feature/Reports/ShuReportTest.php" "SHU Report Tests"
        run_test_category "tests/Feature/Reports/ShuReportEnhancedTest.php" "Enhanced SHU Report Tests"
        ;;
    
    "inventory")
        print_status "📦 Testing Inventory Reports Only"
        run_test_category "tests/Feature/Reports/InventoryReportTest.php" "Inventory Report Tests"
        run_test_category "tests/Feature/Reports/InventoryReportEnhancedTest.php" "Enhanced Inventory Report Tests"
        ;;
    
    "dashboard")
        print_status "🎛️ Testing Dashboard Only"
        run_test_category "tests/Feature/Reports/ReportDashboardTest.php" "Report Dashboard Tests"
        ;;
    
    "integration")
        print_status "🔗 Testing Integration Suite Only"
        run_test_category "tests/Feature/ReportsTestSuite.php" "Integration Test Suite"
        ;;
    
    "enhanced")
        print_status "🚀 Testing Enhanced Report Features"
        echo "Testing comprehensive report functionality..."
        echo "----------------------------------------"
        
        # Run enhanced report tests only
        run_test_category "tests/Feature/Reports/FinancialReportEnhancedTest.php" "Enhanced Financial Report Tests"
        run_test_category "tests/Feature/Reports/SavingsReportEnhancedTest.php" "Enhanced Savings Report Tests"
        run_test_category "tests/Feature/Reports/LoanReportEnhancedTest.php" "Enhanced Loan Report Tests"
        run_test_category "tests/Feature/Reports/ExpenseReportEnhancedTest.php" "Enhanced Expense Report Tests"
        run_test_category "tests/Feature/Reports/InventoryReportEnhancedTest.php" "Enhanced Inventory Report Tests"
        run_test_category "tests/Feature/Reports/ShuReportEnhancedTest.php" "Enhanced SHU Report Tests"
        ;;
    
    "simple")
        print_status "⚡ Running Simple Report Tests"
        run_test_category "tests/Feature/Reports/SimpleReportTest.php" "Simple Report Tests"
        ;;
    
    "quick")
        print_status "⚡ Running Quick Test Suite"
        echo "Testing basic functionality across all reports..."
        echo "----------------------------------------"
        
        # Run simple accessibility tests
        php artisan test tests/Feature/Reports/SimpleReportTest.php --stop-on-failure
        if [ $? -eq 0 ]; then
            print_status "✅ Quick tests passed - All report pages are accessible"
        else
            print_error "❌ Quick tests failed"
            exit 1
        fi
        ;;
    
    "coverage")
        print_status "📈 Running Tests with Coverage Report"
        echo "Generating coverage report..."
        echo "----------------------------------------"
        
        if command -v php >/dev/null 2>&1; then
            php artisan test tests/Feature/Reports/ --coverage-html coverage/reports --coverage-clover coverage/clover.xml
            print_status "✅ Coverage report generated in coverage/ directory"
        else
            print_error "PHP not found in PATH"
            exit 1
        fi
        ;;
    
    "parallel")
        print_status "⚡ Running Tests in Parallel"
        echo "Running all report tests concurrently..."
        echo "----------------------------------------"
        
        php artisan test tests/Feature/Reports/ --parallel
        if [ $? -eq 0 ]; then
            print_status "✅ All parallel tests completed successfully"
        else
            print_error "❌ Some parallel tests failed"
            exit 1
        fi
        ;;
    
    "all")
        print_status "🎯 Running Complete Report Testing Suite"
        echo "This will run all report tests in sequence..."
        echo "----------------------------------------"
        
        # Run individual report tests
        run_test_category "tests/Feature/Reports/FinancialReportTest.php" "Financial Report Tests"
        run_test_category "tests/Feature/Reports/FinancialReportEnhancedTest.php" "Enhanced Financial Report Tests"
        run_test_category "tests/Feature/Reports/SavingsReportTest.php" "Savings Report Tests"
        run_test_category "tests/Feature/Reports/SavingsReportEnhancedTest.php" "Enhanced Savings Report Tests"
        run_test_category "tests/Feature/Reports/LoanReportTest.php" "Loan Report Tests"
        run_test_category "tests/Feature/Reports/LoanReportEnhancedTest.php" "Enhanced Loan Report Tests"
        run_test_category "tests/Feature/Reports/ExpenseReportTest.php" "Expense Report Tests"
        run_test_category "tests/Feature/Reports/ExpenseReportEnhancedTest.php" "Enhanced Expense Report Tests"
        run_test_category "tests/Feature/Reports/ShuReportTest.php" "SHU Report Tests"
        run_test_category "tests/Feature/Reports/ShuReportEnhancedTest.php" "Enhanced SHU Report Tests"
        run_test_category "tests/Feature/Reports/InventoryReportTest.php" "Inventory Report Tests"
        run_test_category "tests/Feature/Reports/InventoryReportEnhancedTest.php" "Enhanced Inventory Report Tests"
        run_test_category "tests/Feature/Reports/ReportDashboardTest.php" "Dashboard Report Tests"
        run_test_category "tests/Feature/ReportsTestSuite.php" "Integration Test Suite"
        
        print_status "🎉 All report tests completed successfully!"
        print_status "📊 Test Summary:"
        echo "   • Financial Reports: ✅"
        echo "   • Savings Reports: ✅"
        echo "   • Loan Reports: ✅"
        echo "   • Expense Reports: ✅"
        echo "   • SHU Reports: ✅"
        echo "   • Inventory Reports: ✅"
        echo "   • Dashboard Reports: ✅"
        echo "   • Integration Tests: ✅"
        ;;
    
    "help"|"--help"|"-h")
        echo "📚 Report Testing Script Usage"
        echo "============================="
        echo ""
        echo "Usage: ./test_reports.sh [option]"
        echo ""
        echo "Options:"
        echo "  simple       Run simple report tests (recommended first)"
        echo "  enhanced     Run enhanced report feature tests"
        echo "  quick        Run quick accessibility tests"
        echo "  all          Run all report tests (default)"
        echo "  financial    Test Financial Reports only"
        echo "  savings      Test Savings Reports only"
        echo "  loans        Test Loan Reports only"
        echo "  expenses     Test Expense Reports only"
        echo "  shu          Test SHU Reports only"
        echo "  inventory    Test Inventory Reports only"
        echo "  dashboard    Test Dashboard only"
        echo "  integration  Test Integration Suite only"
        echo "  coverage     Generate coverage report"
        echo "  parallel     Run tests in parallel"
        echo "  help         Show this help message"
        echo ""
        echo "Examples:"
        echo "  ./test_reports.sh simple      # Simple report page tests (start here)"
        echo "  ./test_reports.sh quick       # Quick sanity check"
        echo "  ./test_reports.sh all         # Run all tests"
        echo "  ./test_reports.sh financial   # Test financial reports only"
        echo "  ./test_reports.sh coverage    # Generate coverage report"
        echo ""
        ;;
    
    *)
        print_error "Unknown option: $1"
        print_warning "Use './test_reports.sh help' to see available options"
        exit 1
        ;;
esac

echo ""
print_status "🏁 Testing completed at $(date)"
echo "=================================================="
