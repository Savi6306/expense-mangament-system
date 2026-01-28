@extends('manager.layout.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-gray-800 mb-1">Reports & Analytics</h1>
            <p class="text-muted mb-0">Comprehensive expense analysis and insights</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Print Report
            </button>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="fas fa-filter text-primary me-2"></i>
                Filter Options
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-medium">Select Month</label>
                    <input type="month" 
                           name="month" 
                           value="{{ $month ?? '' }}" 
                           class="form-control" 
                           onchange="this.form.submit()">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-medium">From Date</label>
                    <input type="date" 
                           name="from" 
                           value="{{ $fromDate ?? '' }}" 
                           class="form-control" 
                           onchange="this.form.submit()">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-medium">To Date</label>
                    <input type="date" 
                           name="to" 
                           value="{{ $toDate ?? '' }}" 
                           class="form-control" 
                           onchange="this.form.submit()">
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="fas fa-sync-alt me-2"></i>Apply Filters
                    </button>
                    @if(request()->anyFilled(['month', 'from', 'to']))
                    <a href="{{ route('manager.reports') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Total Approved</div>
                            <div class="h4 fw-bold mb-0">₹{{ number_format($totalAmount, 2) }}</div>
                        </div>
                        <div class="icon-circle bg-primary text-white">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-success small">
                            <i class="fas fa-calendar-alt me-1"></i>
                            {{ $month ? Carbon\Carbon::parse($month)->format('F Y') : 'All Time' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Total Expenses</div>
                            <div class="h4 fw-bold mb-0">{{ $expenses->total() }}</div>
                        </div>
                        <div class="icon-circle bg-success text-white">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-muted small">
                            <i class="fas fa-check-circle me-1"></i>
                            Approved expenses only
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Categories</div>
                            <div class="h4 fw-bold mb-0">{{ count($categoryReport) }}</div>
                        </div>
                        <div class="icon-circle bg-info text-white">
                            <i class="fas fa-tags"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-info small">
                            <i class="fas fa-chart-pie me-1"></i>
                            {{ count($categoryReport) }} active categories
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Avg. Expense</div>
                            <div class="h4 fw-bold mb-0">
                                ₹{{ $expenses->count() > 0 ? number_format($totalAmount / $expenses->count(), 2) : '0.00' }}
                            </div>
                        </div>
                        <div class="icon-circle bg-warning text-white">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-warning small">
                            <i class="fas fa-calculator me-1"></i>
                            Average per expense
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="row mb-4">
        {{-- Category Chart --}}
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie text-primary me-2"></i>
                        Category Distribution
                    </h5>
                </div>
                <div class="card-body">
                    @if(!empty($categoryReport) && count($categoryReport))
                        <canvas id="categoryChart" height="250"></canvas>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No category data available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Monthly Trend --}}
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line text-success me-2"></i>
                        Monthly Trend (Last 6 Months)
                    </h5>
                </div>
                <div class="card-body">
                    @if(!empty($monthlyTrend) && count($monthlyTrend))
                        <canvas id="monthlyTrendChart" height="250"></canvas>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No monthly trend data available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Detailed Reports Row --}}
    <div class="row mb-4">
        {{-- Category Wise Report --}}
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-tags text-info me-2"></i>
                            Category-wise Summary
                        </h5>
                        <span class="badge bg-primary">{{ count($categoryReport) }}</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Category</th>
                                    <th class="text-end pe-4">Amount</th>
                                    <th class="text-end pe-4">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categoryReport as $category => $amount)
                                    @php
                                        $percentage = $totalAmount > 0 ? ($amount / $totalAmount) * 100 : 0;
                                    @endphp
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="category-color me-3" style="background-color: {{ $colors[$loop->index % count($colors)] ?? '#007bff' }}"></div>
                                                {{ $category }}
                                            </div>
                                        </td>
                                        <td class="text-end pe-4 fw-semibold">₹{{ number_format($amount, 2) }}</td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex align-items-center justify-content-end">
                                                <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                                    <div class="progress-bar" 
                                                         role="progressbar" 
                                                         style="width: {{ $percentage }}%; background-color: {{ $colors[$loop->index % count($colors)] ?? '#007bff' }}">
                                                    </div>
                                                </div>
                                                <span class="ms-2">{{ number_format($percentage, 1) }}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-3"></i>
                                            <p>No category data available</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if(!empty($categoryReport))
                                <tfoot class="table-light">
                                    <tr>
                                        <th class="ps-4">Total</th>
                                        <th class="text-end pe-4">₹{{ number_format($totalAmount, 2) }}</th>
                                        <th class="text-end pe-4">100%</th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Top Employees --}}
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-users text-warning me-2"></i>
                            Top Employees
                        </h5>
                        <span class="badge bg-warning">{{ count($topEmployees) }}</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Employee</th>
                                    <th class="text-end pe-4">Expenses</th>
                                    <th class="text-end pe-4">Total Amount</th>
                                    <th class="text-end pe-4">Avg. Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topEmployees as $employee)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3">
                                                    <div class="avatar-title bg-light rounded-circle">
                                                        <i class="fas fa-user text-primary"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $employee->user->name ?? 'Unknown' }}</h6>
                                                    <small class="text-muted">{{ $employee->user->employee_id ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            <span class="badge bg-info">{{ $employee->count }}</span>
                                        </td>
                                        <td class="text-end pe-4 fw-semibold">
                                            ₹{{ number_format($employee->total, 2) }}
                                        </td>
                                        <td class="text-end pe-4">
                                            ₹{{ number_format($employee->total / max($employee->count, 1), 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="fas fa-user-friends fa-2x mb-3"></i>
                                            <p>No employee data available</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Detailed Expense List --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list-alt text-secondary me-2"></i>
                    Expense Details
                </h5>
                <span class="badge bg-secondary">{{ $expenses->total() }} expenses</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Employee</th>
                            <th>Category</th>
                            <th class="text-end">Amount</th>
                            <th>Expense Date</th>
                            <th>Approved On</th>
                            <th class="text-center">Receipt</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                            <tr>
                                <td class="ps-4">{{ $loop->iteration + ($expenses->currentPage() - 1) * $expenses->perPage() }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-3">
                                            <div class="avatar-title bg-light rounded-circle">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $expense->user->name ?? 'N/A' }}</h6>
                                            <small class="text-muted">{{ $expense->user->email ?? '' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                        <i class="fas fa-tag me-1"></i>
                                        {{ $expense->category->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="text-end fw-semibold">
                                    ₹{{ number_format($expense->amount, 2) }}
                                </td>
                                <td>
                                    {{ $expense->expense_date ? $expense->expense_date->format('d M, Y') : 'N/A' }}
                                </td>
                                <td>
                                    {{ $expense->approved_at ? $expense->approved_at->format('d M, Y') : 'N/A' }}
                                </td>
                                <td class="text-center">
                                    @if($expense->attachment_path)
                                        <a href="{{ Storage::url($expense->attachment_path) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary"
                                           title="View Receipt">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">No receipt</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <div class="py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No expenses found</h5>
                                        <p class="text-muted">Try adjusting your filters</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            @if($expenses->hasPages())
            <div class="card-footer bg-white border-top-0 pt-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Showing {{ $expenses->firstItem() }} to {{ $expenses->lastItem() }} of {{ $expenses->total() }} entries
                    </div>
                    {{ $expenses->withQueryString()->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    
    .category-color {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
    }
    
    .card {
        border: none;
        transition: transform 0.2s;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
    
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        color: #6c757d;
    }
    
    .progress {
        background-color: #e9ecef;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Define colors for charts
    const colors = [
        '#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1',
        '#20c997', '#fd7e14', '#e83e8c', '#17a2b8', '#6c757d'
    ];
    
    @if(!empty($categoryReport) && count($categoryReport))
    // Category Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryChart = new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($categoryReport->toArray())) !!},
            datasets: [{
                data: {!! json_encode(array_values($categoryReport->toArray())) !!},
                backgroundColor: colors.slice(0, {{ count($categoryReport) }}),
                borderWidth: 1,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        boxWidth: 12,
                        padding: 20
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.raw || 0;
                            let total = context.dataset.data.reduce((a, b) => a + b, 0);
                            let percentage = Math.round((value / total) * 100);
                            return `${label}: ₹${value.toLocaleString('en-IN')} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
    @endif
    
    @if(!empty($monthlyTrend) && count($monthlyTrend))
    // Monthly Trend Chart
    const trendCtx = document.getElementById('monthlyTrendChart').getContext('2d');
    const trendChart = new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($monthlyTrend->pluck('month')->map(function($month) {
                return \Carbon\Carbon::parse($month)->format('M Y');
            })) !!},
            datasets: [{
                label: 'Expense Amount',
                data: {!! json_encode($monthlyTrend->pluck('total')) !!},
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `₹${context.raw.toLocaleString('en-IN')}`;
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
    @endif
</script>
@endpush