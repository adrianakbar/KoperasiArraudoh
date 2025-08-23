<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @php
                $cooperationId = auth()->user()->cooperation_id;
                $currentMonth = now();
                
                // Total Pemasukan
                $totalIncome = \App\Models\Sale::where('cooperation_id', $cooperationId)
                    ->whereMonth('sale_date', $currentMonth->month)
                    ->whereYear('sale_date', $currentMonth->year)
                    ->sum('total_amount') +
                    \App\Models\SavingsTransaction::where('cooperation_id', $cooperationId)
                    ->whereMonth('transaction_date', $currentMonth->month)
                    ->whereYear('transaction_date', $currentMonth->year)
                    ->sum('amount');
                
                // Total Pengeluaran
                $totalExpense = \App\Models\Purchase::where('cooperation_id', $cooperationId)
                    ->whereMonth('purchase_date', $currentMonth->month)
                    ->whereYear('purchase_date', $currentMonth->year)
                    ->sum('total_amount') +
                    \App\Models\Expense::where('cooperation_id', $cooperationId)
                    ->whereMonth('expense_date', $currentMonth->month)
                    ->whereYear('expense_date', $currentMonth->year)
                    ->sum('amount');
                
                // Laba Rugi
                $netIncome = $totalIncome - $totalExpense;
                
                // Saldo Kas (perkiraan berdasarkan transaksi)
                $cashBalance = \App\Models\Sale::where('cooperation_id', $cooperationId)
                    ->where('payment_method', 'cash')
                    ->sum('total_amount') - 
                    \App\Models\Purchase::where('cooperation_id', $cooperationId)
                    ->sum('total_amount') -
                    \App\Models\Expense::where('cooperation_id', $cooperationId)
                    ->sum('amount');
            @endphp

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 dark:bg-green-900 rounded-lg">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Pemasukan</p>
                        <p class="text-lg font-semibold text-green-600 dark:text-green-400">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-red-100 dark:bg-red-900 rounded-lg">
                        <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Pengeluaran</p>
                        <p class="text-lg font-semibold text-red-600 dark:text-red-400">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-{{ $netIncome >= 0 ? 'blue' : 'orange' }}-100 dark:bg-{{ $netIncome >= 0 ? 'blue' : 'orange' }}-900 rounded-lg">
                        <svg class="w-6 h-6 text-{{ $netIncome >= 0 ? 'blue' : 'orange' }}-600 dark:text-{{ $netIncome >= 0 ? 'blue' : 'orange' }}-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Laba/Rugi</p>
                        <p class="text-lg font-semibold text-{{ $netIncome >= 0 ? 'blue' : 'orange' }}-600 dark:text-{{ $netIncome >= 0 ? 'blue' : 'orange' }}-400">
                            Rp {{ number_format($netIncome, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 dark:bg-purple-900 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Saldo Kas</p>
                        <p class="text-lg font-semibold text-purple-600 dark:text-purple-400">Rp {{ number_format($cashBalance, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Grafik Pemasukan vs Pengeluaran -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Pemasukan vs Pengeluaran (6 Bulan Terakhir)</h3>
                <div class="h-64">
                    <canvas id="incomeExpenseChart"></canvas>
                </div>
            </div>

            <!-- Grafik Komposisi Pemasukan -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Komposisi Pemasukan</h3>
                <div class="h-64">
                    <canvas id="incomeCompositionChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Detail Table akan ditampilkan di bawah melalui Livewire table -->
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Grafik Pemasukan vs Pengeluaran
        const incomeExpenseCtx = document.getElementById('incomeExpenseChart').getContext('2d');
        new Chart(incomeExpenseCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'Pemasukan',
                    data: [12000000, 15000000, 13500000, 16000000, 14500000, 18000000],
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4
                }, {
                    label: 'Pengeluaran',
                    data: [8000000, 9500000, 10000000, 11000000, 9800000, 12000000],
                    borderColor: 'rgb(239, 68, 68)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // Grafik Komposisi Pemasukan
        const incomeCompositionCtx = document.getElementById('incomeCompositionChart').getContext('2d');
        new Chart(incomeCompositionCtx, {
            type: 'doughnut',
            data: {
                labels: ['Penjualan', 'Simpanan', 'Cicilan Pinjaman', 'Lainnya'],
                datasets: [{
                    data: [65, 20, 10, 5],
                    backgroundColor: [
                        'rgb(59, 130, 246)',
                        'rgb(34, 197, 94)',
                        'rgb(168, 85, 247)',
                        'rgb(251, 146, 60)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                    }
                }
            }
        });
    </script>
    @endpush
</x-filament-panels::page>
