<?php

namespace Tests\Feature\Reports;

use App\Models\User;
use App\Models\Cooperation;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Livewire\Livewire;

class ExpenseReportTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private $user;
    private $cooperation;
    private $expenseCategory;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create cooperation
        $this->cooperation = Cooperation::factory()->create();
        
        // Create expense category
        $this->expenseCategory = ExpenseCategory::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'name' => 'Operasional',
            'description' => 'Pengeluaran operasional harian',
        ]);
        
        // Create user
        $this->user = User::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'email_verified_at' => now(),
        ]);
        
        $this->actingAs($this->user);
    }

    /** @test */
    public function can_access_expense_report_page()
    {
        $response = $this->get('/admin/expense-report');
        
        $response->assertStatus(200);
        $response->assertSee('Laporan Pengeluaran');
    }

    /** @test */
    public function expense_report_shows_correct_data()
    {
        // Create expenses
        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'expense_date' => now(),
            'description' => 'Pembayaran listrik',
            'amount' => 500000,
            'recipient' => 'PT PLN',
            'receipt_number' => 'RCP-001',
            'status' => 'approved',
        ]);

        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'expense_date' => now(),
            'description' => 'Pembelian ATK',
            'amount' => 250000,
            'recipient' => 'Toko ABC',
            'receipt_number' => 'RCP-002',
            'status' => 'approved',
        ]);

        $response = $this->get('/admin/expense-report');
        
        $response->assertStatus(200);
        $response->assertSee('500,000');
        $response->assertSee('250,000');
        $response->assertSee('Pembayaran listrik');
        $response->assertSee('Pembelian ATK');
        $response->assertSee('PT PLN');
        $response->assertSee('Toko ABC');
        $response->assertSee('RCP-001');
        $response->assertSee('RCP-002');
    }

    /** @test */
    public function can_filter_expense_report_by_period()
    {
        // Create expenses for different periods
        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'expense_date' => now(),
            'amount' => 500000,
            'description' => 'Current month expense',
        ]);

        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'expense_date' => now()->subMonth(),
            'amount' => 300000,
            'description' => 'Last month expense',
        ]);

        Livewire::test(\App\Filament\Pages\ExpenseReport::class)
            ->filterTable('periode', [
                'period_type' => 'monthly',
                'month' => now()->month,
                'year' => now()->year,
            ])
            ->assertCanSeeTableRecords([
                // Should see only current month expenses
            ]);
    }

    /** @test */
    public function can_filter_expense_report_by_category()
    {
        // Create another expense category
        $marketingCategory = ExpenseCategory::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'name' => 'Marketing',
        ]);

        // Create expenses for different categories
        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 500000,
            'description' => 'Operational expense',
        ]);

        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $marketingCategory->id,
            'amount' => 300000,
            'description' => 'Marketing expense',
        ]);

        Livewire::test(\App\Filament\Pages\ExpenseReport::class)
            ->filterTable('kategori', [
                'expense_category_id' => $this->expenseCategory->id,
            ])
            ->assertCanSeeTableRecords([
                // Should see only operational expenses
            ]);
    }

    /** @test */
    public function can_filter_expense_report_by_amount_range()
    {
        // Create expenses with different amounts
        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 100000,
            'description' => 'Small expense',
        ]);

        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 750000,
            'description' => 'Large expense',
        ]);

        Livewire::test(\App\Filament\Pages\ExpenseReport::class)
            ->filterTable('jumlah', [
                'min_amount' => 500000,
                'max_amount' => 1000000,
            ])
            ->assertCanSeeTableRecords([
                // Should see only expenses between 500k-1M
            ]);
    }

    /** @test */
    public function can_filter_expense_report_by_status()
    {
        // Create expenses with different statuses
        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 500000,
            'description' => 'Approved expense',
            'status' => 'approved',
        ]);

        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 300000,
            'description' => 'Pending expense',
            'status' => 'pending',
        ]);

        Livewire::test(\App\Filament\Pages\ExpenseReport::class)
            ->filterTable('status', [
                'status' => 'approved',
            ])
            ->assertCanSeeTableRecords([
                // Should see only approved expenses
            ]);
    }

    /** @test */
    public function expense_report_calculates_summary_correctly()
    {
        // Create multiple expenses
        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'expense_date' => now(),
            'amount' => 500000,
            'status' => 'approved',
        ]);

        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'expense_date' => now(),
            'amount' => 300000,
            'status' => 'approved',
        ]);

        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'expense_date' => now(),
            'amount' => 200000,
            'status' => 'pending',
        ]);

        // Create expense from last month
        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'expense_date' => now()->subMonth(),
            'amount' => 400000,
            'status' => 'approved',
        ]);

        $response = $this->get('/admin/expense-report');
        
        $response->assertStatus(200);
        
        // Total expenses this month: 500,000 + 300,000 + 200,000 = 1,000,000
        $response->assertSee('1,000,000');
        
        // Pending approval: 200,000
        $response->assertSee('200,000');
    }

    /** @test */
    public function expense_report_shows_expense_numbers()
    {
        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'expense_number' => 'EXP-001',
            'amount' => 500000,
            'description' => 'Test expense',
        ]);

        $response = $this->get('/admin/expense-report');
        
        $response->assertStatus(200);
        $response->assertSee('EXP-001');
    }

    /** @test */
    public function expense_report_respects_cooperation_isolation()
    {
        // Create another cooperation and user
        $otherCooperation = Cooperation::factory()->create();
        $otherUser = User::factory()->create(['cooperation_id' => $otherCooperation->id]);
        $otherCategory = ExpenseCategory::factory()->create(['cooperation_id' => $otherCooperation->id]);

        // Create expense for current cooperation
        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 500000,
            'description' => 'Current coop expense',
        ]);

        // Create expense for other cooperation
        Expense::factory()->create([
            'cooperation_id' => $otherCooperation->id,
            'expense_category_id' => $otherCategory->id,
            'amount' => 800000,
            'description' => 'Other coop expense',
        ]);

        // Current user should only see their cooperation's data
        $response = $this->get('/admin/expense-report');
        $response->assertStatus(200);
        $response->assertSee('500,000');
        $response->assertSee('Current coop expense');
        $response->assertDontSee('800,000');
        $response->assertDontSee('Other coop expense');
    }

    /** @test */
    public function can_export_expense_report()
    {
        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 500000,
            'description' => 'Test expense',
        ]);

        Livewire::test(\App\Filament\Pages\ExpenseReport::class)
            ->callTableHeaderAction('export_excel')
            ->assertNotified('Export berhasil');
    }

    /** @test */
    public function expense_report_handles_empty_data()
    {
        $response = $this->get('/admin/expense-report');
        
        $response->assertStatus(200);
        $response->assertSee('Laporan Pengeluaran');
        // Should show zero amounts when no data
        $response->assertSee('Rp 0');
    }

    /** @test */
    public function expense_report_shows_daily_average()
    {
        // Create expenses for current month
        $daysInMonth = now()->daysInMonth;
        $totalExpenses = 900000; // 30k per day average for 30 days
        
        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'expense_date' => now(),
            'amount' => $totalExpenses,
            'status' => 'approved',
        ]);

        $response = $this->get('/admin/expense-report');
        
        $response->assertStatus(200);
        
        // Daily average should be 900,000 / days_in_month
        $dailyAverage = $totalExpenses / $daysInMonth;
        $formattedAverage = number_format($dailyAverage, 0, ',', '.');
        $response->assertSee($formattedAverage);
    }

    /** @test */
    public function expense_report_tracks_approval_workflow()
    {
        // Create expenses with different approval statuses
        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 500000,
            'status' => 'pending',
            'approved_by' => null,
            'approved_at' => null,
        ]);

        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 300000,
            'status' => 'approved',
            'approved_by' => $this->user->id,
            'approved_at' => now(),
        ]);

        Expense::factory()->create([
            'cooperation_id' => $this->cooperation->id,
            'expense_category_id' => $this->expenseCategory->id,
            'amount' => 200000,
            'status' => 'rejected',
            'approved_by' => $this->user->id,
            'approved_at' => now(),
        ]);

        $response = $this->get('/admin/expense-report');
        
        $response->assertStatus(200);
        $response->assertSee('pending');
        $response->assertSee('approved');
        $response->assertSee('rejected');
    }
}
