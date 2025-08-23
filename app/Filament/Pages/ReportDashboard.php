<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Expense;
use App\Models\SavingsTransaction;
use App\Models\Loan;
use App\Models\Product;
use App\Models\User;
use App\Models\ShuDistribution;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationLabel = 'Dashboard Laporan';
    protected static string $view = 'filament.pages.report-dashboard';
    protected static ?string $title = 'Dashboard Laporan Koperasi';
    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return 'Laporan';
    }

    public function getFinancialSummary()
    {
        $cooperationId = auth()->user()->cooperation_id;
        $currentMonth = now();
        
        return [
            'monthly_revenue' => Sale::where('cooperation_id', $cooperationId)
                ->whereMonth('sale_date', $currentMonth->month)
                ->whereYear('sale_date', $currentMonth->year)
                ->sum('total_amount'),
            'monthly_expenses' => Purchase::where('cooperation_id', $cooperationId)
                ->whereMonth('purchase_date', $currentMonth->month)
                ->whereYear('purchase_date', $currentMonth->year)
                ->sum('total_amount') +
                Expense::where('cooperation_id', $cooperationId)
                ->whereMonth('expense_date', $currentMonth->month)
                ->whereYear('expense_date', $currentMonth->year)
                ->sum('amount'),
            'yearly_revenue' => Sale::where('cooperation_id', $cooperationId)
                ->whereYear('sale_date', $currentMonth->year)
                ->sum('total_amount'),
            'yearly_expenses' => Purchase::where('cooperation_id', $cooperationId)
                ->whereYear('purchase_date', $currentMonth->year)
                ->sum('total_amount') +
                Expense::where('cooperation_id', $cooperationId)
                ->whereYear('expense_date', $currentMonth->year)
                ->sum('amount'),
        ];
    }

    public function getSavingsLoanSummary()
    {
        $cooperationId = auth()->user()->cooperation_id;
        
        return [
            'total_savings' => SavingsTransaction::where('cooperation_id', $cooperationId)
                ->where('status', 'approved')
                ->sum('amount'),
            'monthly_savings' => SavingsTransaction::where('cooperation_id', $cooperationId)
                ->where('status', 'approved')
                ->whereMonth('transaction_date', now()->month)
                ->whereYear('transaction_date', now()->year)
                ->sum('amount'),
            'active_loans' => Loan::where('cooperation_id', $cooperationId)
                ->where('status', 'active')
                ->count(),
            'total_outstanding' => Loan::where('cooperation_id', $cooperationId)
                ->where('status', 'active')
                ->sum('remaining_balance'),
        ];
    }

    public function getInventorySummary()
    {
        $cooperationId = auth()->user()->cooperation_id;
        
        return [
            'total_products' => Product::where('cooperation_id', $cooperationId)->count(),
            'low_stock_items' => Product::where('cooperation_id', $cooperationId)
                ->whereColumn('current_stock', '<=', 'min_stock')
                ->where('current_stock', '>', 0)
                ->count(),
            'out_of_stock' => Product::where('cooperation_id', $cooperationId)
                ->where('current_stock', 0)
                ->count(),
            'total_stock_value' => Product::where('cooperation_id', $cooperationId)
                ->selectRaw('SUM(current_stock * purchase_price) as total_value')
                ->first()
                ->total_value ?? 0,
        ];
    }

    public function getMembershipSummary()
    {
        $cooperationId = auth()->user()->cooperation_id;
        
        return [
            'total_members' => User::where('cooperation_id', $cooperationId)->count(),
            'active_members' => User::where('cooperation_id', $cooperationId)
                ->where('is_active', true)
                ->count(),
            'new_members_this_month' => User::where('cooperation_id', $cooperationId)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];
    }

    public function getShuSummary()
    {
        $cooperationId = auth()->user()->cooperation_id;
        $lastYear = now()->year - 1;
        
        $lastYearShu = ShuDistribution::where('cooperation_id', $cooperationId)
            ->where('year', $lastYear)
            ->first();
            
        // Proyeksi SHU tahun ini
        $currentRevenue = Sale::where('cooperation_id', $cooperationId)
            ->whereYear('sale_date', now()->year)
            ->sum('total_amount');
            
        $currentExpenses = Purchase::where('cooperation_id', $cooperationId)
            ->whereYear('purchase_date', now()->year)
            ->sum('total_amount') +
            Expense::where('cooperation_id', $cooperationId)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');
        
        return [
            'last_year_shu' => $lastYearShu->total_shu ?? 0,
            'projected_shu' => $currentRevenue - $currentExpenses,
            'distribution_status' => $lastYearShu->status ?? 'not_calculated',
        ];
    }

    public function getRecentTransactions()
    {
        $cooperationId = auth()->user()->cooperation_id;
        
        // Ambil 5 transaksi terakhir dari berbagai jenis
        $sales = Sale::where('cooperation_id', $cooperationId)
            ->with('customer')
            ->latest('sale_date')
            ->limit(5)
            ->get()
            ->map(function ($sale) {
                return [
                    'type' => 'Penjualan',
                    'description' => 'Penjualan - ' . $sale->sale_number,
                    'amount' => $sale->total_amount,
                    'date' => $sale->sale_date,
                    'status' => $sale->status,
                    'color' => 'green'
                ];
            });

        $expenses = Expense::where('cooperation_id', $cooperationId)
            ->latest('expense_date')
            ->limit(5)
            ->get()
            ->map(function ($expense) {
                return [
                    'type' => 'Pengeluaran',
                    'description' => $expense->description,
                    'amount' => $expense->amount,
                    'date' => $expense->expense_date,
                    'status' => $expense->status,
                    'color' => 'red'
                ];
            });

        return $sales->concat($expenses)
            ->sortByDesc('date')
            ->take(10)
            ->values();
    }

    public function getTitle(): string
    {
        return 'Dashboard Laporan Koperasi';
    }
}
