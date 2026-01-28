@extends('admin.layout.app')

@section('title','Admin Dashboard')
@section('page-title','Admin Dashboard')
@section('page-subtitle','Expense Management System Overview')

@section('content')

{{-- ===== SUMMARY CARDS ===== --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="ms-3">
                    <h6>Total Income</h6>
                    <h3 class="text-success">₹ {{ number_format($totalIncome) }}</h3>
                    <small class="text-muted">Overall recorded income</small>
                </div>
            </div>
            <div class="mt-3">
                <small class="text-success">
                    <i class="fas fa-arrow-up me-1"></i>
                    {{ $incomeChange }}% from last month
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-danger">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="ms-3">
                    <h6>Total Expenses</h6>
                    <h3 class="text-danger">₹ {{ number_format($totalExpenses) }}</h3>
                    <small class="text-muted">Overall recorded expenses</small>
                </div>
            </div>
            <div class="mt-3">
                <small class="text-danger">
                    <i class="fas fa-arrow-up me-1"></i>
                    {{ $expenseChange }}% from last month
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-success">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="ms-3">
                    <h6>Current Balance</h6>
                    <h3 class="text-primary">₹ {{ number_format($currentBalance) }}</h3>
                    <small class="text-muted">Income − Expenses</small>
                </div>
            </div>
            <div class="mt-3">
                <small class="{{ $balanceChange >= 0 ? 'text-success' : 'text-danger' }}">
                    <i class="fas {{ $balanceChange >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} me-1"></i>
                    {{ abs($balanceChange) }}% change
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="ms-3">
                    <h6>Transactions</h6>
                    <h3 class="text-warning">{{ $totalTransactions }}</h3>
                    <small class="text-muted">Total transactions</small>
                </div>
            </div>
            <div class="mt-3">
                <small class="text-info">
                    <i class="fas fa-exchange-alt me-1"></i>
                    {{ $todayTransactions }} today
                </small>
            </div>
        </div>
    </div>
</div>

{{-- ===== SECONDARY STATS ===== --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Avg. Expense</h6>
                        <h4 class="mb-0">₹ {{ number_format($avgExpense) }}</h4>
                    </div>
                    <div class="stat-icon-sm bg-info">
                        <i class="fas fa-calculator"></i>
                    </div>
                </div>
                <small class="text-muted">Per transaction</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Top Category</h6>
                        <h4 class="mb-0">{{ $topCategory->name ?? 'N/A' }}</h4>
                    </div>
                    <div class="stat-icon-sm bg-success">
                        <i class="fas fa-tag"></i>
                    </div>
                </div>
                <small class="text-muted">₹ {{ number_format($topCategory->total ?? 0) }}</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">This Month</h6>
                        <h4 class="mb-0">₹ {{ number_format($monthExpenses) }}</h4>
                    </div>
                    <div class="stat-icon-sm bg-primary">
                        <i class="fas fa-calendar"></i>
                    </div>
                </div>
                <small class="text-muted">{{ $monthName }} expenses</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Savings Rate</h6>
                        <h4 class="mb-0">{{ number_format($savingsRate, 1) }}%</h4>
                    </div>
                    <div class="stat-icon-sm bg-warning">
                        <i class="fas fa-percentage"></i>
                    </div>
                </div>
                <small class="text-muted">Of total income</small>
            </div>
        </div>
    </div>
</div>

{{-- ===== CATEGORY SUMMARY & CHART ===== --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-tags text-primary me-2"></i>
                    Expense by Category
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Percentage</th>
                                <th>Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categoryExpenses as $category)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="category-color me-2" style="background-color: {{ $category->color ?? '#3498db' }}"></div>
                                        <span>{{ $category->name }}</span>
                                    </div>
                                </td>
                                <td>₹ {{ number_format($category->total) }}</td>
                                <td>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar" 
                                             role="progressbar" 
                                             style="width: {{ $category->percentage }}%; background-color: {{ $category->color ?? '#3498db' }}"></div>
                                    </div>
                                    <small class="text-muted">{{ number_format($category->percentage, 1) }}%</small>
                                </td>
                                <td>
                                    @if($category->trend > 0)
                                        <span class="text-success">
                                            <i class="fas fa-arrow-up"></i> {{ $category->trend }}%
                                        </span>
                                    @elseif($category->trend < 0)
                                        <span class="text-danger">
                                            <i class="fas fa-arrow-down"></i> {{ abs($category->trend) }}%
                                        </span>
                                    @else
                                        <span class="text-muted">
                                            <i class="fas fa-minus"></i> 0%
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3">
                                    <div class="empty-state">
                                        <i class="fas fa-tags fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">No expense categories found</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(count($categoryExpenses) > 0)
                    <div class="text-end mt-2">
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye me-1"></i> View All Categories
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ===== CHART ===== --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie text-success me-2"></i>
                    Expense Distribution
                </h5>
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-secondary active" data-period="month">
                        Month
                    </button>
                    <button type="button" class="btn btn-outline-secondary" data-period="quarter">
                        Quarter
                    </button>
                    <button type="button" class="btn btn-outline-secondary" data-period="year">
                        Year
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id="expenseChart" style="height: 300px;"></div>
                <div class="text-center mt-3">
                    <div class="row" id="chartLegend">
                        <!-- Chart legend will be inserted here by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== MONTHLY TREND ===== --}}
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line text-info me-2"></i>
                    Monthly Income vs Expenses
                </h5>
            </div>
            <div class="card-body">
                <div id="monthlyTrendChart" style="height: 300px;"></div>
            </div>
        </div>
    </div>
</div>

{{-- ===== RECENT TRANSACTIONS ===== --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-exchange-alt text-warning me-2"></i>
                    Recent Transactions
                </h5>
                <a href="#" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-list me-1"></i> View All
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $transaction)
                            <tr>
                                <td>
                                    <small class="text-muted d-block">{{ $transaction->date->format('d M') }}</small>
                                    <small class="text-muted">{{ $transaction->date->format('Y') }}</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="transaction-icon me-2 bg-{{ $transaction->type == 'income' ? 'success' : 'danger' }}-subtle">
                                            <i class="fas {{ $transaction->type == 'income' ? 'fa-money-bill-wave' : 'fa-shopping-cart' }} text-{{ $transaction->type == 'income' ? 'success' : 'danger' }}"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $transaction->description }}</h6>
                                            <small class="text-muted">#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge" style="background-color: {{ $transaction->category->color ?? '#3498db' }}20; color: {{ $transaction->category->color ?? '#3498db' }};">
                                        {{ $transaction->category->name ?? 'Uncategorized' }}
                                    </span>
                                </td>
                                <td>
                                    <h6 class="mb-0 text-{{ $transaction->type == 'income' ? 'success' : 'danger' }}">
                                        ₹ {{ number_format($transaction->amount) }}
                                    </h6>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $transaction->type == 'income' ? 'success' : 'danger' }}">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $transaction->status == 'completed' ? 'success' : ($transaction->status == 'pending' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="#" 
                                           class="btn btn-outline-primary" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="#" 
                                           class="btn btn-outline-info" 
                                           title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                                        <h5>No Transactions Found</h5>
                                        <p class="text-muted">Start by adding your first transaction</p>
                                        <a href="{{ route('admin.transactions.index') }}"" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i> Add Transaction
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== QUICK ACTIONS & RECENT ACTIVITY ===== --}}
    <div class="col-lg-4">
        <div class="sticky-top" style="top: 20px;">
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="#" class="btn btn-outline-primary btn-sm text-start">
                            <i class="fas fa-plus me-2"></i> Add Transaction
                        </a>
                        <a href="#" class="btn btn-outline-success btn-sm text-start">
                            <i class="fas fa-tag me-2"></i> Add Category
                        </a>
                        <a href="#" class="btn btn-outline-info btn-sm text-start">
                            <i class="fas fa-chart-bar me-2"></i> Generate Report
                        </a>
                        <a href="#" class="btn btn-outline-secondary btn-sm text-start">
                            <i class="fas fa-file-export me-2"></i> Export Data
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-history text-secondary me-2"></i>
                        Recent Activity
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @forelse($recentActivities as $activity)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-{{ $activity['color'] ?? 'primary' }}"></div>
                                <div class="timeline-content">
                                    <small class="text-muted">{{ $activity['time'] }}</small>
                                    <p class="mb-0 small">{{ $activity['description'] }}</p>
                                    @if(isset($activity['amount']))
                                        <small class="text-{{ $activity['type'] ?? 'muted' }}">
                                            ₹ {{ number_format($activity['amount']) }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-3">
                                <i class="fas fa-clock fa-2x text-muted mb-2"></i>
                                <p class="small text-muted">No recent activity</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Expense Distribution Chart
    var expenseChartOptions = {
        series: @json($chartData['series']),
        chart: {
            type: 'donut',
            height: 300,
        },
        colors: @json($chartData['colors']),
        labels: @json($chartData['labels']),
        legend: {
            show: false,
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total',
                            formatter: function (w) {
                                return '₹ ' + w.globals.seriesTotals.reduce((a, b) => a + b, 0).toLocaleString()
                            }
                        }
                    }
                }
            }
        },
        dataLabels: {
            enabled: false
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    height: 250
                },
                legend: {
                    position: 'bottom'
                }
            }
        }]
    };

    var expenseChart = new ApexCharts(document.querySelector("#expenseChart"), expenseChartOptions);
    expenseChart.render();

    // Update chart legend
    updateChartLegend();

    function updateChartLegend() {
        const legendContainer = document.getElementById('chartLegend');
        const labels = @json($chartData['labels']);
        const colors = @json($chartData['colors']);
        const series = @json($chartData['series']);
        
        let html = '';
        labels.forEach((label, index) => {
            const percentage = (series[index] / series.reduce((a, b) => a + b, 0) * 100).toFixed(1);
            html += `
                <div class="col-6 mb-2">
                    <div class="d-flex align-items-center">
                        <div class="legend-color me-2" style="width: 12px; height: 12px; background-color: ${colors[index]}; border-radius: 2px;"></div>
                        <div class="flex-grow-1">
                            <small class="d-block text-truncate" style="max-width: 100px;" title="${label}">${label}</small>
                            <small class="text-muted">${percentage}%</small>
                        </div>
                    </div>
                </div>
            `;
        });
        legendContainer.innerHTML = html;
    }

    // Monthly Trend Chart
    var monthlyTrendOptions = {
        series: [{
            name: 'Income',
            data: @json($monthlyData['income'])
        }, {
            name: 'Expenses',
            data: @json($monthlyData['expenses'])
        }],
        chart: {
            type: 'line',
            height: 300,
            toolbar: {
                show: true
            }
        },
        colors: ['#2ecc71', '#e74c3c'],
        stroke: {
            curve: 'smooth',
            width: 3
        },
        markers: {
            size: 5
        },
        xaxis: {
            categories: @json($monthlyData['months']),
            labels: {
                style: {
                    colors: '#6b7280',
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            labels: {
                formatter: function(value) {
                    return '₹ ' + value.toLocaleString();
                },
                style: {
                    colors: '#6b7280',
                    fontSize: '12px'
                }
            }
        },
        tooltip: {
            y: {
                formatter: function(value) {
                    return '₹ ' + value.toLocaleString();
                }
            }
        },
        grid: {
            borderColor: '#e5e7eb',
            strokeDashArray: 4
        },
        legend: {
            position: 'top',
            horizontalAlign: 'right'
        }
    };

    var monthlyTrendChart = new ApexCharts(document.querySelector("#monthlyTrendChart"), monthlyTrendOptions);
    monthlyTrendChart.render();

    // Period toggle for charts
    const periodButtons = document.querySelectorAll('[data-period]');
    periodButtons.forEach(button => {
        button.addEventListener('click', function() {
            const period = this.getAttribute('data-period');
            
            // Update active state
            periodButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Fetch new data for selected period
            fetchChartData(period);
        });
    });

    function fetchChartData(period) {
        fetch(`/admin/dashboard/chart-data?period=${period}`)
            .then(response => response.json())
            .then(data => {
                // Update expense chart
                expenseChart.updateSeries(data.chartData.series);
                
                // Update labels and colors
                expenseChart.updateOptions({
                    colors: data.chartData.colors,
                    labels: data.chartData.labels
                });
                
                // Update legend
                updateChartLegend();
                
                // Update monthly trend chart if needed
                if (data.monthlyData) {
                    monthlyTrendChart.updateOptions({
                        xaxis: {
                            categories: data.monthlyData.months
                        }
                    });
                    monthlyTrendChart.updateSeries([
                        { data: data.monthlyData.income },
                        { data: data.monthlyData.expenses }
                    ]);
                }
            })
            .catch(error => console.error('Error fetching chart data:', error));
    }

    // Auto-refresh dashboard every 5 minutes
    setInterval(() => {
        fetch('/admin/dashboard/stats')
            .then(response => response.json())
            .then(data => {
                updateDashboardStats(data);
            })
            .catch(error => console.error('Error refreshing stats:', error));
    }, 300000); // 5 minutes
});

function updateDashboardStats(data) {
    // Update summary cards
    document.querySelector('.stat-card:nth-child(1) h3').textContent = '₹ ' + data.totalIncome.toLocaleString();
    document.querySelector('.stat-card:nth-child(2) h3').textContent = '₹ ' + data.totalExpenses.toLocaleString();
    document.querySelector('.stat-card:nth-child(3) h3').textContent = '₹ ' + data.currentBalance.toLocaleString();
    document.querySelector('.stat-card:nth-child(4) h3').textContent = data.totalTransactions;
}
</script>
@endsection

@section('styles')
<style>
.page-header {
    padding: 1.5rem 0;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    border: 1px solid #e5e7eb;
    transition: transform 0.2s, box-shadow 0.2s;
    height: 100%;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 15px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-icon-sm {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: white;
}

.stat-card-sm {
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    transition: all 0.2s;
}

.stat-card-sm:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.category-color {
    width: 12px;
    height: 12px;
    border-radius: 3px;
}

.transaction-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.timeline {
    position: relative;
    padding-left: 20px;
}

.timeline-item {
    position: relative;
    margin-bottom: 1rem;
}

.timeline-marker {
    position: absolute;
    left: -20px;
    top: 5px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.timeline-content {
    padding-left: 10px;
}

.empty-state {
    padding: 2rem 1rem;
    text-align: center;
}

.empty-state i {
    opacity: 0.5;
}

.sticky-top {
    position: sticky;
    z-index: 1000;
}

.badge {
    font-weight: 500;
}

.btn-group .btn.active {
    background-color: #0d6efd;
    color: white;
    border-color: #0d6efd;
}

.flex-grow-1 {
    flex-grow: 1;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .sticky-top {
        position: static;
    }
    
    .card-header .btn-group {
        margin-top: 1rem;
        width: 100%;
        justify-content: center;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
}

/* Animation for numbers */
@keyframes countUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.stat-card h3 {
    animation: countUp 0.5s ease-out;
}
</style>
@endsection