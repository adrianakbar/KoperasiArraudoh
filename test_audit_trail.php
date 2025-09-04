<?php

/**
 * Script untuk testing fitur Audit Trail
 * Jalankan dengan: php test_audit_trail.php
 */

require_once 'vendor/autoload.php';

use App\Services\AuditTrailService;
use App\Models\User;
use App\Models\Product;

echo "=== Testing Audit Trail Functionality ===\n\n";

// Test 1: Authentication Logging
echo "1. Testing Authentication Logging...\n";
try {
    AuditTrailService::logAuth('login', 1, 1);
    echo "✓ Login logged successfully\n";
    
    AuditTrailService::logAuth('logout', 1, 1);
    echo "✓ Logout logged successfully\n";
    
    AuditTrailService::logAuth('failed_login');
    echo "✓ Failed login logged successfully\n";
} catch (Exception $e) {
    echo "✗ Authentication logging failed: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 2: Activity Logging
echo "2. Testing Activity Logging...\n";
try {
    AuditTrailService::logActivity(
        'view',
        'dashboard',
        'User accessed dashboard',
        1,
        1
    );
    echo "✓ Activity logged successfully\n";
    
    AuditTrailService::logActivity(
        'create',
        'inventory',
        'Created new product',
        1,
        1
    );
    echo "✓ Create activity logged successfully\n";
} catch (Exception $e) {
    echo "✗ Activity logging failed: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 3: Report Generation Logging
echo "3. Testing Report Generation Logging...\n";
try {
    AuditTrailService::logReportGeneration(
        'sales_report',
        ['date_from' => '2024-01-01', 'date_to' => '2024-01-31']
    );
    echo "✓ Report generation logged successfully\n";
} catch (Exception $e) {
    echo "✗ Report generation logging failed: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 4: File Activity Logging
echo "4. Testing File Activity Logging...\n";
try {
    AuditTrailService::logFileActivity('upload', 'test.pdf', '/uploads/');
    echo "✓ File upload logged successfully\n";
    
    AuditTrailService::logFileActivity('download', 'report.xlsx', '/downloads/');
    echo "✓ File download logged successfully\n";
} catch (Exception $e) {
    echo "✗ File activity logging failed: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 5: Configuration Change Logging
echo "5. Testing Configuration Change Logging...\n";
try {
    AuditTrailService::logConfigChange('min_stock', '10', '15');
    echo "✓ Configuration change logged successfully\n";
} catch (Exception $e) {
    echo "✗ Configuration change logging failed: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 6: Bulk Operation Logging
echo "6. Testing Bulk Operation Logging...\n";
try {
    AuditTrailService::logBulkOperation(
        'update',
        'inventory',
        25,
        ['updated_fields' => ['price', 'stock']]
    );
    echo "✓ Bulk operation logged successfully\n";
} catch (Exception $e) {
    echo "✗ Bulk operation logging failed: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 7: Sensitive Data Access Logging
echo "7. Testing Sensitive Data Access Logging...\n";
try {
    AuditTrailService::logSensitiveDataAccess('member_data', 123);
    echo "✓ Sensitive data access logged successfully\n";
} catch (Exception $e) {
    echo "✗ Sensitive data access logging failed: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 8: Permission Change Logging
echo "8. Testing Permission Change Logging...\n";
try {
    AuditTrailService::logPermissionChange(2, 'manage_users', 'granted');
    echo "✓ Permission change logged successfully\n";
} catch (Exception $e) {
    echo "✗ Permission change logging failed: " . $e->getMessage() . "\n";
}

echo "\n";

echo "=== All tests completed ===\n";
echo "Check the audit_logs, auth_logs, and data_change_logs tables for the logged data.\n";
