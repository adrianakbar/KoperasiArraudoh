<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Tabs -->
        <div class="border-b border-gray-200 dark:border-gray-700">
            <nav class="-mb-px flex space-x-8">
                <button 
                    wire:click="setActiveTab('loans')"
                    class="py-2 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'loans' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Data Pinjaman
                </button>
                <button 
                    wire:click="setActiveTab('payments')"
                    class="py-2 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'payments' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Riwayat Cicilan
                </button>
            </nav>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @php
                $cooperationId = auth()->user()->cooperation_id;
                
                // Total Pinjaman Aktif
                $activeLoans = \App\Models\Loan::where('cooperation_id', $cooperationId)
                    ->where('status', 'active')
                    ->count();
                
                // Total Outstanding
                $totalOutstanding = \App\Models\Loan::where('cooperation_id', $cooperationId)
                    ->where('status', 'active')
                    ->sum('remaining_balance');
                
                // Cicilan Bulan Ini
                $monthlyPayments = \App\Models\LoanPayment::whereHas('loan', function($query) use ($cooperationId) {
                        $query->where('cooperation_id', $cooperationId);
                    })
                    ->whereMonth('payment_date', now()->month)
                    ->whereYear('payment_date', now()->year)
                    ->sum('total_amount');
                
                // Tunggakan
                $overdueLoans = \App\Models\Loan::where('cooperation_id', $cooperationId)
                    ->where('status', 'active')
                    ->where('due_date', '<', now())
                    ->count();
            @endphp

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 dark:bg-blue-900 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Pinjaman Aktif</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ number_format($activeLoans) }} Pinjaman</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-red-100 dark:bg-red-900 rounded-lg">
                        <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Outstanding</p>
                        <p class="text-lg font-semibold text-red-600 dark:text-red-400">Rp {{ number_format($totalOutstanding, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 dark:bg-green-900 rounded-lg">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Cicilan Bulan Ini</p>
                        <p class="text-lg font-semibold text-green-600 dark:text-green-400">Rp {{ number_format($monthlyPayments, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-orange-100 dark:bg-orange-900 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Tunggakan</p>
                        <p class="text-lg font-semibold text-orange-600 dark:text-orange-400">{{ number_format($overdueLoans) }} Pinjaman</p>
                    </div>
                </div>
            </div>
        </div>

        @if($activeTab === 'loans')
        <!-- Charts Section for Loans -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Grafik Pinjaman per Jenis -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Pinjaman per Jenis</h3>
                <div class="h-64">
                    <canvas id="loanTypeChart"></canvas>
                </div>
            </div>

            <!-- Grafik Status Pinjaman -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Status Pinjaman</h3>
                <div class="h-64">
                    <canvas id="loanStatusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Borrowers -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Top 10 Peminjam Terbesar</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ranking</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nama Anggota</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">No. Anggota</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Pinjaman</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sisa Pinjaman</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                        @php
                            $topBorrowers = \App\Models\Loan::where('cooperation_id', $cooperationId)
                                ->with('user')
                                ->select('user_id', \DB::raw('SUM(principal_amount) as total_loans'), \DB::raw('SUM(remaining_balance) as total_remaining'))
                                ->groupBy('user_id')
                                ->orderByDesc('total_loans')
                                ->limit(10)
                                ->get();
                        @endphp
                        
                        @foreach($topBorrowers as $index => $borrower)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $borrower->user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $borrower->user->member_number ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600 dark:text-blue-400">
                                Rp {{ number_format($borrower->total_loans, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-red-600 dark:text-red-400">
                                Rp {{ number_format($borrower->total_remaining, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($borrower->total_remaining > 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Lunas
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <!-- Charts Section for Payments -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Grafik Trend Pembayaran -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Trend Pembayaran Cicilan</h3>
                <div class="h-64">
                    <canvas id="paymentTrendChart"></canvas>
                </div>
            </div>

            <!-- Grafik Komposisi Pembayaran -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Komposisi Pembayaran</h3>
                <div class="h-64">
                    <canvas id="paymentCompositionChart"></canvas>
                </div>
            </div>
        </div>
        @endif

        <!-- Detail Table akan ditampilkan di bawah melalui Livewire table -->
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initializeCharts();
        });

        function initializeCharts() {
            @if($activeTab === 'loans')
            // Grafik Pinjaman per Jenis
            const loanTypeCtx = document.getElementById('loanTypeChart')?.getContext('2d');
            if (loanTypeCtx) {
                new Chart(loanTypeCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Produktif', 'Konsumtif', 'Modal Kerja', 'Darurat'],
                        datasets: [{
                            data: [40, 30, 20, 10],
                            backgroundColor: [
                                'rgb(59, 130, 246)',
                                'rgb(34, 197, 94)',
                                'rgb(251, 146, 60)',
                                'rgb(168, 85, 247)'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                            }
                        }
                    }
                });
            }

            // Grafik Status Pinjaman
            const loanStatusCtx = document.getElementById('loanStatusChart')?.getContext('2d');
            if (loanStatusCtx) {
                new Chart(loanStatusCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Aktif', 'Lunas', 'Pending', 'Ditolak'],
                        datasets: [{
                            label: 'Jumlah Pinjaman',
                            data: [25, 45, 8, 3],
                            backgroundColor: [
                                'rgb(59, 130, 246)',
                                'rgb(34, 197, 94)',
                                'rgb(251, 146, 60)',
                                'rgb(239, 68, 68)'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
            @else
            // Grafik Trend Pembayaran
            const paymentTrendCtx = document.getElementById('paymentTrendChart')?.getContext('2d');
            if (paymentTrendCtx) {
                new Chart(paymentTrendCtx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                        datasets: [{
                            label: 'Total Pembayaran',
                            data: [15000000, 18000000, 16500000, 20000000, 19000000, 22000000],
                            borderColor: 'rgb(34, 197, 94)',
                            backgroundColor: 'rgba(34, 197, 94, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + (value / 1000000).toFixed(0) + 'M';
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Grafik Komposisi Pembayaran
            const paymentCompositionCtx = document.getElementById('paymentCompositionChart')?.getContext('2d');
            if (paymentCompositionCtx) {
                new Chart(paymentCompositionCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Pokok', 'Bunga', 'Denda'],
                        datasets: [{
                            data: [70, 25, 5],
                            backgroundColor: [
                                'rgb(59, 130, 246)',
                                'rgb(251, 146, 60)',
                                'rgb(239, 68, 68)'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                            }
                        }
                    }
                });
            }
            @endif
        }

        // Re-initialize charts when tab changes
        Livewire.on('tabChanged', () => {
            setTimeout(() => {
                initializeCharts();
            }, 100);
        });
    </script>
    @endpush
</x-filament-panels::page>
