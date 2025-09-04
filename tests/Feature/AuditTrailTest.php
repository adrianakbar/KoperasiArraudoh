<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Cooperation;
use App\Models\ActivityLog;
use App\Models\AuthLog;
use App\Models\DataChangeLog;
use App\Services\AuditTrailService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AuditTrailTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $cooperation;
    protected $auditService;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test cooperation
        $this->cooperation = Cooperation::create([
            'code' => 'TEST001',
            'name' => 'Test Cooperation',
            'address' => 'Test Address',
            'phone' => '08123456789',
            'email' => 'test@cooperation.com',
        ]);

        // Create test user
        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt(env('SEED_DEFAULT_PASSWORD')),
            'cooperation_id' => $this->cooperation->id,
        ]);

        $this->auditService = new AuditTrailService();
    }

    /** @test */
    public function it_can_log_user_authentication()
    {
        // Test login logging
        $this->auditService->logAuth($this->user, 'login', '127.0.0.1', 'Test User Agent');

        $this->assertDatabaseHas('auth_logs', [
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'action' => 'login',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test User Agent',
        ]);

        // Test logout logging
        $this->auditService->logAuth($this->user, 'logout', '127.0.0.1', 'Test User Agent');

        $this->assertDatabaseHas('auth_logs', [
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'action' => 'logout',
        ]);

        // Test failed login logging
        $this->auditService->logAuth(null, 'failed_login', '127.0.0.1', 'Test User Agent', 'test@example.com');

        $this->assertDatabaseHas('auth_logs', [
            'user_id' => null,
            'cooperation_id' => null,
            'action' => 'failed_login',
            'email' => 'test@example.com',
        ]);
    }

    /** @test */
    public function it_can_log_user_activity()
    {
        Auth::login($this->user);

        // Test activity logging
        $this->auditService->logActivity(
            $this->user,
            'view',
            'dashboard',
            'Dashboard',
            '127.0.0.1',
            'Test User Agent'
        );

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'action' => 'view',
            'module' => 'dashboard',
            'description' => 'Dashboard',
            'ip_address' => '127.0.0.1',
        ]);
    }

    /** @test */
    public function it_can_log_data_changes()
    {
        Auth::login($this->user);

        $oldData = ['name' => 'Old Name', 'email' => 'old@example.com'];
        $newData = ['name' => 'New Name', 'email' => 'new@example.com'];

        $this->auditService->logDataChange(
            $this->user,
            'users',
            1,
            'update',
            $oldData,
            $newData
        );

        $this->assertDatabaseHas('data_change_logs', [
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'table_name' => 'users',
            'record_id' => 1,
            'action' => 'update',
        ]);

        $log = DataChangeLog::where('table_name', 'users')->first();
        $this->assertNotNull($log);
        $this->assertEquals($oldData, json_decode($log->old_values, true));
        $this->assertEquals($newData, json_decode($log->new_values, true));
    }

    /** @test */
    public function it_can_log_report_generation()
    {
        Auth::login($this->user);

        $this->auditService->logReportGeneration(
            $this->user,
            'sales_report',
            'Laporan Penjualan Bulanan',
            ['month' => '2025-09']
        );

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'action' => 'generate_report',
            'module' => 'reports',
            'description' => 'Generate Laporan Penjualan Bulanan',
        ]);
    }

    /** @test */
    public function activity_log_has_correct_formatted_action()
    {
        $log = ActivityLog::create([
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'action' => 'view',
            'module' => 'dashboard',
            'description' => 'Dashboard',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test Agent',
        ]);

        $this->assertEquals('Melihat Dashboard', $log->formatted_action);
    }

    /** @test */
    public function auth_log_has_correct_formatted_action()
    {
        $loginLog = AuthLog::create([
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'action' => 'login',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test Agent',
        ]);

        $this->assertEquals('Login', $loginLog->formatted_action);

        $logoutLog = AuthLog::create([
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'action' => 'logout',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test Agent',
        ]);

        $this->assertEquals('Logout', $logoutLog->formatted_action);

        $failedLog = AuthLog::create([
            'cooperation_id' => null,
            'action' => 'failed_login',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test Agent',
            'email' => 'test@example.com',
        ]);

        $this->assertEquals('Login Gagal', $failedLog->formatted_action);
    }

    /** @test */
    public function data_change_log_has_correct_formatted_action()
    {
        $createLog = DataChangeLog::create([
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'table_name' => 'users',
            'record_id' => 1,
            'action' => 'create',
            'old_values' => null,
            'new_values' => json_encode(['name' => 'Test']),
            'changed_at' => now(),
        ]);

        $this->assertEquals('Tambah', $createLog->formatted_action);

        $updateLog = DataChangeLog::create([
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'table_name' => 'users',
            'record_id' => 1,
            'action' => 'update',
            'old_values' => json_encode(['name' => 'Old']),
            'new_values' => json_encode(['name' => 'New']),
            'changed_at' => now(),
        ]);

        $this->assertEquals('Ubah', $updateLog->formatted_action);

        $deleteLog = DataChangeLog::create([
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'table_name' => 'users',
            'record_id' => 1,
            'action' => 'delete',
            'old_values' => json_encode(['name' => 'Test']),
            'new_values' => null,
            'changed_at' => now(),
        ]);

        $this->assertEquals('Hapus', $deleteLog->formatted_action);
    }

    /** @test */
    public function it_filters_logs_by_cooperation()
    {
        // Create another cooperation and user
        $otherCooperation = Cooperation::create([
            'code' => 'OTHER001',
            'name' => 'Other Cooperation',
            'address' => 'Other Address',
            'phone' => '08987654321',
            'email' => 'other@cooperation.com',
        ]);

        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other@example.com',
            'password' => bcrypt(env('SEED_DEFAULT_PASSWORD')),
            'cooperation_id' => $otherCooperation->id,
        ]);

        // Create logs for both cooperations
        ActivityLog::create([
            'user_id' => $this->user->id,
            'cooperation_id' => $this->cooperation->id,
            'action' => 'view',
            'module' => 'dashboard',
            'description' => 'Test Cooperation Log',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test Agent',
        ]);

        ActivityLog::create([
            'user_id' => $otherUser->id,
            'cooperation_id' => $otherCooperation->id,
            'action' => 'view',
            'module' => 'dashboard',
            'description' => 'Other Cooperation Log',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test Agent',
        ]);

        // Test cooperation filtering
        $testCooperationLogs = ActivityLog::forCooperation($this->cooperation->id)->get();
        $otherCooperationLogs = ActivityLog::forCooperation($otherCooperation->id)->get();

        $this->assertCount(1, $testCooperationLogs);
        $this->assertCount(1, $otherCooperationLogs);
        $this->assertEquals('Test Cooperation Log', $testCooperationLogs->first()->description);
        $this->assertEquals('Other Cooperation Log', $otherCooperationLogs->first()->description);
    }

    /** @test */
    public function it_handles_configuration_settings()
    {
        // Test with audit disabled
        config(['audit_trail.enabled' => false]);
        
        $initialCount = ActivityLog::count();
        
        $this->auditService->logActivity(
            $this->user,
            'view',
            'dashboard',
            'Dashboard',
            '127.0.0.1',
            'Test User Agent'
        );

        $this->assertEquals($initialCount, ActivityLog::count());

        // Test with audit enabled
        config(['audit_trail.enabled' => true]);
        
        $this->auditService->logActivity(
            $this->user,
            'view',
            'dashboard',
            'Dashboard',
            '127.0.0.1',
            'Test User Agent'
        );

        $this->assertEquals($initialCount + 1, ActivityLog::count());
    }
}
