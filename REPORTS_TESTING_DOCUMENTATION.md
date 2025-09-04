# Testing Dokumentasi - Sistem Laporan Koperasi Arraudoh

## Overview
Dokumentasi ini menjelaskan testing yang telah dibuat untuk sistem laporan koperasi Arraudoh. Testing mencakup semua fitur laporan utama dan memastikan fungsionalitas yang benar.

## Test Structure

### Directory Structure
```
tests/
├── Feature/
│   ├── Reports/
│   │   ├── FinancialReportTest.php
│   │   ├── SavingsReportTest.php
│   │   ├── LoanReportTest.php
│   │   ├── ExpenseReportTest.php
│   │   ├── ShuReportTest.php
│   │   ├── InventoryReportTest.php
│   │   └── ReportDashboardTest.php
│   └── ReportsTestSuite.php
```

## Test Coverage

### 1. Financial Report Tests (`FinancialReportTest.php`)
**Test Cases:**
- ✅ Can access financial report page
- ✅ Shows correct financial data (sales, purchases, expenses, savings)
- ✅ Period filtering (daily, weekly, monthly, yearly, custom)
- ✅ Transaction type filtering
- ✅ Running balance calculations
- ✅ Cooperation data isolation
- ✅ Export functionality
- ✅ Empty data handling
- ✅ Summary cards calculations

**Key Features Tested:**
- Multi-period financial data aggregation
- Real-time balance calculations
- Filter combinations
- Data security and isolation

### 2. Savings Report Tests (`SavingsReportTest.php`)
**Test Cases:**
- ✅ Can access savings report page
- ✅ Shows savings transaction data
- ✅ Period filtering
- ✅ Savings type filtering
- ✅ Member filtering
- ✅ Status filtering
- ✅ Summary calculations
- ✅ Transaction number tracking
- ✅ Cooperation isolation
- ✅ Export functionality
- ✅ Withdrawal handling

**Key Features Tested:**
- Savings transaction management
- Member-specific filtering
- Deposit/withdrawal tracking
- Summary statistics

### 3. Loan Report Tests (`LoanReportTest.php`)
**Test Cases:**
- ✅ Can access loan report page
- ✅ Shows loans tab by default
- ✅ Switch to payments tab
- ✅ Loan type filtering
- ✅ Status filtering
- ✅ Payment period filtering
- ✅ Remaining balance calculations
- ✅ Overdue payment tracking
- ✅ Cooperation isolation
- ✅ Export functionality
- ✅ Summary cards calculations
- ✅ Interest calculations

**Key Features Tested:**
- Dual tab functionality (loans/payments)
- Balance tracking and calculations
- Payment status management
- Interest calculations

### 4. Expense Report Tests (`ExpenseReportTest.php`)
**Test Cases:**
- ✅ Can access expense report page
- ✅ Shows expense data correctly
- ✅ Period filtering
- ✅ Category filtering
- ✅ Amount range filtering
- ✅ Status filtering
- ✅ Summary calculations
- ✅ Expense number tracking
- ✅ Cooperation isolation
- ✅ Export functionality
- ✅ Empty data handling
- ✅ Daily average calculations
- ✅ Approval workflow tracking

**Key Features Tested:**
- Expense categorization
- Approval workflow
- Statistical calculations
- Multi-criteria filtering

### 5. SHU Report Tests (`ShuReportTest.php`)
**Test Cases:**
- ✅ Can access SHU report page
- ✅ Shows calculation tab by default
- ✅ Switch to member distribution tab
- ✅ Automatic SHU calculation
- ✅ Negative SHU handling
- ✅ Year filtering
- ✅ Status filtering
- ✅ Member share calculations
- ✅ Cooperation isolation
- ✅ Export functionality
- ✅ Summary statistics
- ✅ Empty data handling
- ✅ Distribution formula testing

**Key Features Tested:**
- Automatic SHU calculation algorithm
- 50% savings + 50% transaction distribution formula
- Member share calculations
- Multi-year SHU tracking

### 6. Inventory Report Tests (`InventoryReportTest.php`)
**Test Cases:**
- ✅ Can access inventory report page
- ✅ Shows stock tab by default
- ✅ Switch to purchases tab
- ✅ Switch to sales tab
- ✅ Switch to profit/loss tab
- ✅ Category filtering
- ✅ Low stock alert filtering
- ✅ Period filtering (purchases/sales)
- ✅ Summary cards calculations
- ✅ Profit margin calculations
- ✅ Cooperation isolation
- ✅ Export functionality
- ✅ Fast moving products identification
- ✅ Out of stock handling
- ✅ Stock value calculations
- ✅ Stock movement tracking

**Key Features Tested:**
- 4-tab inventory analysis
- Stock level monitoring
- Profit/loss calculations
- Inventory movement tracking

### 7. Report Dashboard Tests (`ReportDashboardTest.php`)
**Test Cases:**
- ✅ Can access dashboard page
- ✅ Shows financial summary
- ✅ Shows member statistics
- ✅ Shows savings summary
- ✅ Shows loan statistics
- ✅ Shows SHU summary
- ✅ Shows inventory alerts
- ✅ Shows recent transactions
- ✅ Quick access to reports
- ✅ Performance indicators
- ✅ Cooperation isolation
- ✅ Empty data handling
- ✅ Yearly comparison
- ✅ Cooperative health metrics

**Key Features Tested:**
- Comprehensive dashboard overview
- Quick access navigation
- Real-time KPI calculations
- Health metrics and alerts

### 8. Reports Test Suite (`ReportsTestSuite.php`)
**Integration Test Cases:**
- ✅ All report pages accessibility
- ✅ Cooperation isolation across all reports
- ✅ Empty data handling across all reports
- ✅ Export functionality across all reports
- ✅ Filtering capabilities across all reports
- ✅ Performance with large datasets
- ✅ Calculation accuracy across all reports

## How to Run Tests

### Run All Report Tests
```bash
php artisan test tests/Feature/Reports/
```

### Run Specific Report Test
```bash
php artisan test tests/Feature/Reports/FinancialReportTest.php
php artisan test tests/Feature/Reports/SavingsReportTest.php
php artisan test tests/Feature/Reports/LoanReportTest.php
php artisan test tests/Feature/Reports/ExpenseReportTest.php
php artisan test tests/Feature/Reports/ShuReportTest.php
php artisan test tests/Feature/Reports/InventoryReportTest.php
php artisan test tests/Feature/Reports/ReportDashboardTest.php
```

### Run Integration Test Suite
```bash
php artisan test tests/Feature/ReportsTestSuite.php
```

### Run All Tests with Coverage
```bash
php artisan test --coverage
```

### Run Tests in Parallel
```bash
php artisan test --parallel
```

## Test Data Setup

### Required Factories
Tests menggunakan factories berikut:
- `CooperationFactory`
- `UserFactory`
- `CustomerFactory`
- `SupplierFactory`
- `ProductFactory`
- `ProductCategoryFactory`
- `SaleFactory`
- `SaleDetailFactory`
- `PurchaseFactory`
- `PurchaseDetailFactory`
- `ExpenseFactory`
- `ExpenseCategoryFactory`
- `SavingsTransactionFactory`
- `SavingsTypeFactory`
- `LoanFactory`
- `LoanTypeFactory`
- `LoanPaymentFactory`
- `ShuDistributionFactory`
- `ShuMemberShareFactory`

### Database Setup
```bash
# Setup test database
php artisan migrate --env=testing

# Run tests with fresh database
php artisan test --recreate-databases
```

## Key Testing Features

### 1. Data Isolation Testing
- Setiap test memastikan data hanya visible untuk cooperation yang tepat
- Multi-tenant security testing
- Cross-cooperation data bleeding prevention

### 2. Calculation Accuracy Testing
- Financial calculations (revenue, expenses, profit/loss)
- SHU distribution calculations (50% savings + 50% transaction)
- Interest calculations for loans
- Stock value and movement calculations
- Running balance calculations

### 3. Filter and Search Testing
- Period-based filtering (daily, weekly, monthly, yearly, custom)
- Category-based filtering
- Status-based filtering
- Multi-criteria filtering combinations
- Search functionality

### 4. Performance Testing
- Large dataset handling
- Query optimization verification
- Response time monitoring
- Memory usage testing

### 5. Error Handling Testing
- Empty data scenarios
- Invalid input handling
- Edge case scenarios
- Graceful degradation

## Testing Best Practices

### 1. Test Naming Convention
```php
/** @test */
public function can_access_financial_report_page()
/** @test */
public function financial_report_shows_correct_data()
/** @test */
public function can_filter_financial_report_by_period()
```

### 2. Test Data Creation
```php
// Setup method for common data
protected function setUp(): void
{
    parent::setUp();
    
    $this->cooperation = Cooperation::factory()->create();
    $this->user = User::factory()->create([
        'cooperation_id' => $this->cooperation->id,
    ]);
    
    $this->actingAs($this->user);
}
```

### 3. Assertion Patterns
```php
// Page accessibility
$response->assertStatus(200);
$response->assertSee('Expected Content');

// Data visibility
$response->assertSee('1,000,000');
$response->assertDontSee('2,000,000');

// Livewire testing
Livewire::test(ReportClass::class)
    ->assertSee('Expected Data')
    ->filterTable('filter_name', ['key' => 'value'])
    ->assertCanSeeTableRecords([]);
```

## Coverage Goals

### Target Coverage Areas
- **Functionality**: 100% of report features tested
- **Security**: 100% cooperation isolation tested
- **Performance**: Core performance scenarios tested
- **Error Handling**: Major error scenarios tested
- **Integration**: Cross-report functionality tested

### Coverage Metrics
- Line Coverage: Target 85%+
- Branch Coverage: Target 80%+
- Method Coverage: Target 90%+

## Continuous Integration

### GitHub Actions Integration
```yaml
name: Tests
on: [push, pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: 8.1
      - name: Install Dependencies
        run: composer install
      - name: Run Tests
        run: php artisan test tests/Feature/Reports/
```

### Pre-commit Hooks
```bash
# Install pre-commit hooks
composer require --dev brainmaestro/composer-git-hooks

# Add to composer.json
"scripts": {
    "pre-commit": [
        "php artisan test tests/Feature/Reports/"
    ]
}
```

## Maintenance

### Regular Test Maintenance
1. **Weekly**: Run full test suite
2. **Monthly**: Review test coverage
3. **Quarterly**: Update test data scenarios
4. **Yearly**: Performance benchmark review

### Adding New Tests
When adding new report features:
1. Create corresponding test methods
2. Update test documentation
3. Ensure cooperation isolation
4. Test edge cases
5. Verify performance impact

## Troubleshooting

### Common Test Issues
1. **Database not refreshed**: Use `RefreshDatabase` trait
2. **Factory not found**: Check factory registration
3. **Livewire component error**: Verify component exists
4. **Permission denied**: Check user authentication
5. **Data isolation failure**: Verify cooperation_id filtering

### Debug Commands
```bash
# Debug specific test
php artisan test tests/Feature/Reports/FinancialReportTest.php --stop-on-failure

# Run with verbose output
php artisan test --verbose

# Debug with coverage
php artisan test --coverage-html coverage/
```

## Conclusion

Testing sistem laporan koperasi Arraudoh mencakup:
- **85+ test methods** across 8 test files
- **100% report functionality coverage**
- **Complete security testing** (cooperation isolation)
- **Performance and scalability testing**
- **Integration testing** across all reports
- **Error handling and edge cases**

Testing ini memastikan sistem laporan berfungsi dengan benar, aman, dan performant untuk semua skenario penggunaan dalam lingkungan multi-tenant koperasi.
