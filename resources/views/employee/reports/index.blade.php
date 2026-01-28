@extends('employee.layout.app')

@section('title', 'Reports & Analytics - Expense Management')

@push('styles')
<style>
    .report-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
    }
    
    .card-header-custom {
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin: 0 auto 15px;
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .chart-container {
        height: 400px;
        position: relative;
        margin: 20px 0;
    }
    
    .category-bar {
        height: 8px;
        border-radius: 4px;
        background: #e2e8f0;
        overflow: hidden;
        margin-top: 5px;
        margin-bottom: 15px;
    }
    
    .category-fill {
        height: 100%;
        border-radius: 4px;
        transition: width 0.3s ease;
    }
    
    .export-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .month-selector {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        padding: 15px;
        background: #f8fafc;
        border-radius: 10px;
    }
    
    .month-nav-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .month-nav-btn:hover {
        background: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }
    
    .current-month {
        font-size: 1.2rem;
        font-weight: 600;
        color: #374151;
        min-width: 200px;
        text-align: center;
    }
    
    .table-container {
        overflow-x: auto;
    }
    
    .percentage-badge {
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        background: #dbeafe;
        color: #1e40af;
    }
    
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #64748b;
    }
    
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.5;
    }
    
    .tab-content {
        padding: 20px 0;
    }
    
    .report-section {
        margin-bottom: 30px;
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-2">Reports & Analytics</h1>
            <p class="text-muted mb-0">Track and analyze your expense patterns</p>
        </div>
        <div class="export-buttons">
            <button type="button" class="btn btn-success" onclick="showExportModal()">
                <i class="fa-solid fa-file-export me-2"></i> Export Report
            </button>
        </div>
    </div>

    <!-- Statistics Summary -->
    <div class="report-card">
        <div class="card-header-custom">
            <h4 class="fw-bold mb-0">Financial Summary</h4>
            <p class="text-muted mb-0">Overview of your expense analytics</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <div class="stat-value">₹{{ number_format($stats['total_amount'], 2) }}</div>
                <div class="text-muted">Total Expenses</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <div class="stat-value">{{ $stats['current_month_count'] }}</div>
                <div class="text-muted">This Month</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-value">{{ $stats['pending_count'] }}</div>
                <div class="text-muted">Pending</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <div class="stat-value">₹{{ number_format($stats['average_expense'], 2) }}</div>
                <div class="text-muted">Average per Expense</div>
            </div>
        </div>
    </div>

    <!-- Monthly Report Section -->
    <div class="report-card report-section">
        <div class="section-header">
            <div>
                <h4 class="fw-bold mb-1">
                    <i class="fa-solid fa-calendar-days me-2 text-primary"></i>
                    Monthly Expense Report
                </h4>
                <p class="text-muted mb-0">Track your expenses by month</p>
            </div>
            <div class="month-selector">
                <button class="month-nav-btn" onclick="changeMonth(-1)">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <div class="current-month" id="currentMonth">
                    {{ $currentMonth }}
                </div>
                <button class="month-nav-btn" onclick="changeMonth(1)">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </div>

        @if(count($monthlyData) > 0)
            <div class="chart-container">
                <canvas id="monthlyChart"></canvas>
            </div>
            
            <div class="table-responsive mt-4">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Month</th>
                            <th>Total Expenses</th>
                            <th>Amount</th>
                            <th>Average per Expense</th>
                            <th>Status Breakdown</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monthlyData as $data)
                        <tr>
                            <td>
                                <strong>{{ $data['month'] }}</strong>
                            </td>
                            <td>{{ $data['count'] }} expenses</td>
                            <td class="fw-bold text-danger">
                                ₹{{ number_format($data['amount'], 2) }}
                            </td>
                            <td>
                                ₹{{ number_format($data['average'], 2) }}
                            </td>
                            <td>
                                <div class="d-flex gap-2 flex-wrap">
                                    @foreach($data['statuses'] as $status => $count)
                                        @if($count > 0)
                                            @php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'approved' => 'success',
                                                    'rejected' => 'danger',
                                                    'paid' => 'info'
                                                ];
                                                $statusIcons = [
                                                    'pending' => 'fa-clock',
                                                    'approved' => 'fa-check-circle',
                                                    'rejected' => 'fa-times-circle',
                                                    'paid' => 'fa-money-check'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $statusColors[$status] ?? 'secondary' }}">
                                                <i class="fa-solid {{ $statusIcons[$status] ?? 'fa-circle' }} me-1"></i>
                                                {{ $count }} {{ ucfirst($status) }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fa-solid fa-chart-bar"></i>
                <p>No expense data available for monthly report</p>
                <small class="text-muted">Start adding expenses to see monthly analytics</small>
            </div>
        @endif
    </div>

    <!-- Category-wise Report Section -->
    <div class="report-card report-section">
        <div class="section-header">
            <div>
                <h4 class="fw-bold mb-1">
                    <i class="fa-solid fa-tags me-2 text-primary"></i>
                    Category-wise Expense Report
                </h4>
                <p class="text-muted mb-0">Breakdown of expenses by category</p>
            </div>
            <button class="btn btn-outline-primary" onclick="exportCategoryReport()">
                <i class="fa-solid fa-download me-2"></i> Export Category Report
            </button>
        </div>

        @if(count($categoryData) > 0)
            <div class="row">
                <div class="col-lg-8">
                    <div class="chart-container">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Category</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categoryData as $data)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle me-2" 
                                                 style="width: 12px; height: 12px; background: {{ $data['color'] }}"></div>
                                            <span class="fw-medium">{{ $data['name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold">
                                        ₹{{ number_format($data['amount'], 2) }}
                                    </td>
                                    <td class="text-end">
                                        <span class="percentage-badge">
                                            {{ number_format($data['percentage'], 1) }}%
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td class="fw-bold">Total</td>
                                    <td class="text-end fw-bold text-danger">
                                        ₹{{ number_format(array_sum(array_column($categoryData, 'amount')), 2) }}
                                    </td>
                                    <td class="text-end fw-bold">100%</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Detailed Category Breakdown -->
            <div class="mt-4">
                <h5 class="fw-bold mb-3">Detailed Category Breakdown</h5>
                @foreach($categoryData as $data)
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle me-2" 
                                 style="width: 12px; height: 12px; background: {{ $data['color'] }}"></div>
                            <h6 class="fw-bold mb-0">{{ $data['name'] }}</h6>
                            <span class="badge bg-light text-dark ms-2">
                                {{ $data['count'] }} expenses
                            </span>
                        </div>
                        <div class="text-end">
                            <span class="fw-bold">₹{{ number_format($data['amount'], 2) }}</span>
                            <span class="percentage-badge ms-2">
                                {{ number_format($data['percentage'], 1) }}%
                            </span>
                        </div>
                    </div>
                    <div class="category-bar">
                        <div class="category-fill" 
                             style="width: {{ $data['percentage'] }}%; background: {{ $data['color'] }}"></div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-3">
                            <small class="text-muted">Average:</small>
                            <div class="fw-medium">₹{{ number_format($data['average'], 2) }}</div>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Highest:</small>
                            <div class="fw-medium">₹{{ number_format($data['max_amount'], 2) }}</div>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Lowest:</small>
                            <div class="fw-medium">₹{{ number_format($data['min_amount'], 2) }}</div>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Last Expense:</small>
                            <div class="fw-medium">
                                @if($data['last_expense_date'])
                                    {{ \Carbon\Carbon::parse($data['last_expense_date'])->format('d M') }}
                                @else
                                    N/A
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fa-solid fa-tags"></i>
                <p>No category data available</p>
                <small class="text-muted">Start adding expenses with categories to see analytics</small>
            </div>
        @endif
    </div>

    <!-- Recent Expenses -->
    <div class="report-card">
        <div class="section-header">
            <h4 class="fw-bold mb-1">
                <i class="fa-solid fa-history me-2 text-primary"></i>
                Recent Expenses
            </h4>
            <a href="{{ route('employee.expenses.index') }}" class="btn btn-outline-primary btn-sm">
                View All <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
        
        @if(count($recentExpenses) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentExpenses as $expense)
                        <tr>
                            <!-- ✅ FIXED LINE 465 -->
                            <td>{{ \Carbon\Carbon::parse($expense->date)->format('d M') }}</td>
                            
                            <td class="text-truncate" style="max-width: 200px;" title="{{ $expense->description }}">
                                {{ $expense->description }}
                            </td>
                            <td>
                                @if($expense->category)
                                    <span class="badge" style="background: {{ $expense->category->color }}; color: white;">
                                        {{ $expense->category->name }}
                                    </span>
                                @endif
                            </td>
                            <td class="fw-bold text-danger">
                                ₹{{ number_format($expense->amount, 2) }}
                            </td>
                            <td>
                                @if($expense->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($expense->status == 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($expense->status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @elseif($expense->status == 'paid')
                                    <span class="badge bg-info">Paid</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-3">
                <i class="fa-solid fa-receipt fa-2x text-muted mb-3"></i>
                <p class="text-muted mb-0">No recent expenses</p>
            </div>
        @endif
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa-solid fa-file-export me-2"></i> Export Report
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-medium">Report Type</label>
                    <select class="form-select" id="exportType">
                        <option value="monthly">Monthly Expense Report</option>
                        <option value="category">Category-wise Report</option>
                        <option value="detailed">Detailed Expense Report</option>
                        <option value="summary">Financial Summary Report</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Date Range</label>
                    <div class="input-group">
                        <input type="date" class="form-control" id="exportStartDate" 
                               value="{{ date('Y-m-01') }}">
                        <span class="input-group-text">to</span>
                        <input type="date" class="form-control" id="exportEndDate" 
                               value="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Export Format</label>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-danger flex-fill" onclick="exportAsPDF()">
                            <i class="fa-solid fa-file-pdf me-2"></i> PDF
                        </button>
                        <button type="button" class="btn btn-outline-success flex-fill" onclick="exportAsExcel()">
                            <i class="fa-solid fa-file-excel me-2"></i> Excel
                        </button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Global variables
let monthlyChart = null;
let categoryChart = null;

document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts
    initializeMonthlyChart();
    initializeCategoryChart();
});

function initializeMonthlyChart() {
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    const months = @json(array_column($monthlyData, 'month'));
    const amounts = @json(array_column($monthlyData, 'amount'));

    monthlyChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Expense Amount (₹)',
                data: amounts,
                backgroundColor: 'rgba(59, 130, 246, 0.7)',
                borderColor: 'rgb(59, 130, 246)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Amount: ₹' + context.parsed.y.toLocaleString('en-IN');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₹' + value.toLocaleString('en-IN');
                        }
                    }
                }
            }
        }
    });
}

function initializeCategoryChart() {
    const ctx = document.getElementById('categoryChart').getContext('2d');
    const categories = @json(array_column($categoryData, 'name'));
    const amounts = @json(array_column($categoryData, 'amount'));
    const colors = @json(array_column($categoryData, 'color'));

    categoryChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: categories,
            datasets: [{
                data: amounts,
                backgroundColor: colors,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label;
                            const value = context.parsed;
                            const total = context.chart._metasets[context.datasetIndex].total;
                            const percentage = ((value / total) * 100).toFixed(1);
                            return `${label}: ₹${value.toLocaleString('en-IN')} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

function showExportModal() {
    const modal = new bootstrap.Modal(document.getElementById('exportModal'));
    modal.show();
}

function exportAsPDF() {
    const type = document.getElementById('exportType').value;
    const startDate = document.getElementById('exportStartDate').value;
    const endDate = document.getElementById('exportEndDate').value;
    
    if (!startDate || !endDate) {
        alert('Please select date range');
        return;
    }
    
    // Generate PDF export URL
    const params = new URLSearchParams({
        type: type,
        start_date: startDate,
        end_date: endDate,
        format: 'pdf'
    });
    
    window.open(`/employee/reports/export?${params.toString()}`, '_blank');
}

function exportAsExcel() {
    const type = document.getElementById('exportType').value;
    const startDate = document.getElementById('exportStartDate').value;
    const endDate = document.getElementById('exportEndDate').value;
    
    if (!startDate || !endDate) {
        alert('Please select date range');
        return;
    }
    
    // Generate Excel export URL
    const params = new URLSearchParams({
        type: type,
        start_date: startDate,
        end_date: endDate,
        format: 'excel'
    });
    
    window.open(`/employee/reports/export?${params.toString()}`, '_blank');
}

function exportCategoryReport() {
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
    
    const params = new URLSearchParams({
        type: 'category',
        start_date: formatDate(firstDay),
        end_date: formatDate(lastDay),
        format: 'excel'
    });
    
    window.open(`/employee/reports/export?${params.toString()}`, '_blank');
}

function formatDate(date) {
    return date.toISOString().split('T')[0];
}

function changeMonth(direction) {
    // Implement month navigation if needed
    console.log('Month navigation:', direction);
}
</script>
@endpush