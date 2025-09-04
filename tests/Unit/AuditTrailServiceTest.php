<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Cooperation;
use App\Services\AuditTrailService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditTrailServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $auditService;
    protected $user;
    protected $cooperation;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->cooperation = Cooperation::create([
            'code' => 'TEST001',
            'name' => 'Test Cooperation',
            'address' => 'Test Address',
            'phone' => '08123456789',
            'email' => 'test@cooperation.com',
        ]);

        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt(env('SEED_DEFAULT_PASSWORD')),
            'cooperation_id' => $this->cooperation->id,
        ]);

        $this->auditService = new AuditTrailService();
    }

    /** @test */
    public function service_can_be_instantiated()
    {
        $this->assertInstanceOf(AuditTrailService::class, $this->auditService);
    }

    /** @test */
    public function log_auth_creates_auth_log_record()
    {
        $result = $this->auditService->logAuth(
            $this->user,
            'login',
            '127.0.0.1',
            'Test User Agent'
        );

        $this->assertTrue($result);
        $this->assertDatabaseHas('auth_logs', [
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'action' => 'login',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test User Agent',
        ]);
    }

    /** @test */
    public function log_auth_handles_null_user()
    {
        $result = $this->auditService->logAuth(
            null,
            'failed_login',
            '127.0.0.1',
            'Test User Agent',
            'failed@example.com'
        );

        $this->assertTrue($result);
        $this->assertDatabaseHas('auth_logs', [
            'user_id' => null,
            'cooperation_id' => null,
            'action' => 'failed_login',
            'email' => 'failed@example.com',
        ]);
    }

    /** @test */
    public function log_activity_creates_activity_log_record()
    {
        $result = $this->auditService->logActivity(
            $this->user,
            'view',
            'dashboard',
            'Dashboard Access',
            '127.0.0.1',
            'Test User Agent'
        );

        $this->assertTrue($result);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'action' => 'view',
            'module' => 'dashboard',
            'description' => 'Dashboard Access',
        ]);
    }

    /** @test */
    public function log_activity_handles_null_user()
    {
        $result = $this->auditService->logActivity(
            null,
            'system',
            'maintenance',
            'System Maintenance',
            '127.0.0.1',
            'System Agent'
        );

        $this->assertTrue($result);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => null,
            'cooperation_id' => null,
            'action' => 'system',
            'module' => 'maintenance',
        ]);
    }

    /** @test */
    public function log_data_change_creates_data_change_log_record()
    {
        $oldData = ['name' => 'Old Name'];
        $newData = ['name' => 'New Name'];

        $result = $this->auditService->logDataChange(
            $this->user,
            'users',
            1,
            'update',
            $oldData,
            $newData
        );

        $this->assertTrue($result);
        $this->assertDatabaseHas('data_change_logs', [
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'table_name' => 'users',
            'record_id' => 1,
            'action' => 'update',
        ]);
    }

    /** @test */
    public function log_data_change_handles_create_action()
    {
        $newData = ['name' => 'New Record', 'email' => 'new@example.com'];

        $result = $this->auditService->logDataChange(
            $this->user,
            'users',
            2,
            'create',
            null,
            $newData
        );

        $this->assertTrue($result);
        
        $log = \App\Models\DataChangeLog::where('table_name', 'users')
            ->where('record_id', 2)
            ->where('action', 'create')
            ->first();

        $this->assertNotNull($log);
        $this->assertNull($log->old_values);
        $this->assertEquals($newData, json_decode($log->new_values, true));
    }

    /** @test */
    public function log_data_change_handles_delete_action()
    {
        $oldData = ['name' => 'Deleted Record', 'email' => 'deleted@example.com'];

        $result = $this->auditService->logDataChange(
            $this->user,
            'users',
            3,
            'delete',
            $oldData,
            null
        );

        $this->assertTrue($result);
        
        $log = \App\Models\DataChangeLog::where('table_name', 'users')
            ->where('record_id', 3)
            ->where('action', 'delete')
            ->first();

        $this->assertNotNull($log);
        $this->assertEquals($oldData, json_decode($log->old_values, true));
        $this->assertNull($log->new_values);
    }

    /** @test */
    public function log_report_generation_creates_activity_log()
    {
        $filters = ['month' => '2025-09', 'category' => 'electronics'];

        $result = $this->auditService->logReportGeneration(
            $this->user,
            'sales_report',
            'Monthly Sales Report',
            $filters
        );

        $this->assertTrue($result);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'action' => 'generate_report',
            'module' => 'reports',
            'description' => 'Generate Monthly Sales Report',
        ]);

        $log = \App\Models\ActivityLog::where('action', 'generate_report')->first();
        $this->assertNotNull($log);
        $this->assertEquals($filters, json_decode($log->metadata, true));
    }

    /** @test */
    public function service_respects_configuration_settings()
    {
        // Test with audit disabled
        config(['audit_trail.enabled' => false]);
        
        $result = $this->auditService->logActivity(
            $this->user,
            'view',
            'test',
            'Test Description',
            '127.0.0.1',
            'Test Agent'
        );

        $this->assertFalse($result);
        $this->assertDatabaseMissing('activity_logs', [
            'description' => 'Test Description',
        ]);

        // Test with audit enabled
        config(['audit_trail.enabled' => true]);
        
        $result = $this->auditService->logActivity(
            $this->user,
            'view',
            'test2',
            'Test Description 2',
            '127.0.0.1',
            'Test Agent'
        );

        $this->assertTrue($result);
        $this->assertDatabaseHas('activity_logs', [
            'description' => 'Test Description 2',
        ]);
    }

    /** @test */
    public function service_handles_exceptions_gracefully()
    {
        // Test with invalid data that might cause database errors
        $result = $this->auditService->logActivity(
            $this->user,
            str_repeat('a', 1000), // Very long action string
            'test',
            'Test Description',
            '127.0.0.1',
            'Test Agent'
        );

        // Should return false but not throw exception
        $this->assertFalse($result);
    }

    /** @test */
    public function service_handles_large_data_changes()
    {
        $largeOldData = array_fill(0, 100, ['field' => 'old_value']);
        $largeNewData = array_fill(0, 100, ['field' => 'new_value']);

        $result = $this->auditService->logDataChange(
            $this->user,
            'test_table',
            1,
            'update',
            $largeOldData,
            $largeNewData
        );

        $this->assertTrue($result);
        $this->assertDatabaseHas('data_change_logs', [
            'table_name' => 'test_table',
            'record_id' => 1,
            'action' => 'update',
        ]);
    }
}
