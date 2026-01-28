@extends('admin.layout.app')

@section('page-title', 'Category-wise Report')
@section('page-subtitle', 'Expense Analysis by Category')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-tags text-primary mr-2"></i>Category-wise Report
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Reports</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Category-wise Report</li>
                </ol>
            </nav>
        </div>
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-download mr-2"></i>Export
            </button>
            <ul class="dropdown-menu">
                <li>
                    <form action="{{ route('admin.reports.export.pdf') }}" method="POST" target="_blank">
                        @csrf
                        <input type="hidden" name="report_type" value="category_wise">
                        <input type="hidden" name="start_date" value="{{ request('start_date', date('Y-m-01')) }}">
                        <input type="hidden" name="end_date" value="{{ request('end_date', date('Y-m-t')) }}">
                        <input type="hidden" name="type" value="{{ request('type') }}">
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-file-pdf text-danger mr-2"></i>PDF Document
                        </button>
                    </form>
                </li>
                <li>
                    <form action="{{ route('admin.reports.export.excel') }}" method="POST" target="_blank">
                        @csrf
                        <input type="hidden" name="report_type" value="category_wise">
                        <input type="hidden" name="format" value="xlsx">
                        <input type="hidden" name="start_date" value="{{ request('start_date', date('Y-m-01')) }}">
                        <input type="hidden" name="end_date" value="{{ request('end_date', date('Y-m-t')) }}">
                        <input type="hidden" name="type" value="{{ request('type') }}">
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-file-excel text-success mr-2"></i>Excel Spreadsheet
                        </button>
                    </form>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#" onclick="printReport()"><i class="fas fa-print mr-2"></i>Print Report</a></li>
            </ul>
            <button class="btn btn-outline-secondary ms-2" data-bs-toggle="modal" data-bs-target="#filterModal">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4 stat-card">
        <div class="card-body">
            <form id="filterForm" action="{{ route('admin.reports.categoryWise') }}" method="GET" class="row align-items-end">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Date Range</label>
                    <div class="input-group">
                        <input type="date" class="form-control" name="start_date" 
                               value="{{ request('start_date', date('Y-m-01')) }}">
                        <span class="input-group-text">to</span>
                        <input type="date" class="form-control" name="end_date" 
                               value="{{ request('end_date', date('Y-m-t')) }}">
                    </div>
                </div>
                
                <div class="col-md-2 mb-3">
                    <label class="form-label">Transaction Type</label>
                    <select class="form-control" name="type">
                        <option value="">All Types</option>
                        <option value="Income" {{ request('type') == 'Income' ? 'selected' : '' }}>Income</option>
                        <option value="Expense" {{ request('type') == 'Expense' ? 'selected' : '' }}>Expense</option>
                    </select>
                </div>
                
                <div class="col-md-2 mb-3">
                    <label class="form-label">Sort By</label>
                    <select class="form-control" name="sort">
                        <option value="total_amount" {{ request('sort') == 'total_amount' ? 'selected' : '' }}>Amount</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name</option>
                        <option value="transaction_count" {{ request('sort') == 'transaction_count' ? 'selected' : '' }}>Transactions</option>
                    </select>
                </div>
                
                <div class="col-md-2 mb-3">
                    <label class="form-label">Order</label>
                    <select class="form-control" name="order">
                        <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Descending</option>
                        <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>Ascending</option>
                    </select>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="fas fa-filter me-2"></i>Apply Filters
                        </button>
                        <a href="{{ route('admin.reports.categoryWise') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
            </form>
            
            <!-- Quick Date Ranges -->
            @if(isset($quickRanges) && count($quickRanges) > 0)
            <div class="mt-3">
                <small class="text-muted me-3">Quick Ranges:</small>
                @foreach($quickRanges as $range)
                    <a href="{{ route('admin.reports.categoryWise', [
                        'start_date' => $range['start'], 
                        'end_date' => $range['end']
                    ]) }}" class="btn btn-sm btn-outline-info me-2 mb-2">
                        {{ $range['label'] }}
                    </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Total Categories</h6>
                            <h3 class="mb-0">{{ $summary->total_categories ?? 0 }}</h3>
                            <small class="text-muted">
                                <span class="text-success">{{ $incomeCats ?? 0 }} Income</span> • 
                                <span class="text-danger">{{ $expenseCats ?? 0 }} Expense</span>
                            </small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-tags fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Total Amount</h6>
                            <h3 class="mb-0">₹{{ number_format($summary->total_amount ?? 0, 2) }}</h3>
                            <small class="text-muted">
                                <span class="text-success">₹{{ number_format($summary->total_income ?? 0, 2) }} Income</span><br>
                                <span class="text-danger">₹{{ number_format($summary->total_expense ?? 0, 2) }} Expense</span>
                            </small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-rupee-sign fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Total Transactions</h6>
                            <h3 class="mb-0">{{ $summary->total_transactions ?? 0 }}</h3>
                            <small class="text-muted">
                                Avg: ₹{{ number_format($summary->avg_transaction ?? 0, 2) }}/transaction
                            </small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exchange-alt fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Top Category</h6>
                            <h5 class="mb-1">{{ $summary->top_category ?? 'N/A' }}</h5>
                            <h4 class="mb-0 text-warning">₹{{ number_format($summary->top_category_amount ?? 0, 2) }}</h4>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-crown fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Data Section -->
    <div class="row">
        <!-- Chart Section -->
        <div class="col-lg-8 mb-4">
            <div class="card stat-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie text-primary me-2"></i>Category Distribution
                    </h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                data-bs-toggle="dropdown">
                            <i class="fas fa-cog"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" onclick="toggleChartType()"><i class="fas fa-exchange-alt me-2"></i>Toggle Chart Type</a></li>
                            <li><a class="dropdown-item" href="#" onclick="downloadChart()"><i class="fas fa-download me-2"></i>Download Chart</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div style="height: 350px;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                    <div class="mt-3 text-center">
                        <div class="btn-group" role="group">
                            <input type="radio" class="btn-check" name="chartType" id="pieChart" value="pie" checked>
                            <label class="btn btn-outline-primary" for="pieChart">Pie Chart</label>
                            
                            <input type="radio" class="btn-check" name="chartType" id="doughnutChart" value="doughnut">
                            <label class="btn btn-outline-primary" for="doughnutChart">Doughnut</label>
                            
                            <input type="radio" class="btn-check" name="chartType" id="barChart" value="bar">
                            <label class="btn btn-outline-primary" for="barChart">Bar Chart</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Type Breakdown -->
        <div class="col-lg-4 mb-4">
            <div class="card stat-card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar text-primary me-2"></i>Type Breakdown
                    </h5>
                </div>
                <div class="card-body">
                    <div style="height: 200px; margin-bottom: 20px;">
                        <canvas id="typeChart"></canvas>
                    </div>
                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-success">
                                <i class="fas fa-circle me-1"></i> Income
                            </span>
                            <span class="fw-bold">₹{{ number_format($summary->total_income ?? 0, 2) }}</span>
                        </div>
                        <div class="progress mb-3" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ $summary->income_percentage ?? 0 }}%">
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-danger">
                                <i class="fas fa-circle me-1"></i> Expense
                            </span>
                            <span class="fw-bold">₹{{ number_format($summary->total_expense ?? 0, 2) }}</span>
                        </div>
                        <div class="progress mb-3" style="height: 10px;">
                            <div class="progress-bar bg-danger" role="progressbar" 
                                 style="width: {{ $summary->expense_percentage ?? 0 }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Details Table -->
    <div class="card stat-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list-alt text-primary me-2"></i>Category Details
            </h5>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                        data-bs-toggle="dropdown">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" onclick="exportTable()"><i class="fas fa-file-export me-2"></i>Export Table</a></li>
                    <li><a class="dropdown-item" href="#" onclick="printTable()"><i class="fas fa-print me-2"></i>Print Table</a></li>
                </ul>
            </div>
        </div>
        <div class="card-body">
            @if(isset($categories) && count($categories) > 0)
            <div class="table-responsive">
                <table class="table table-hover" id="categoryTable">
                    <thead class="table-light">
                        <tr>
                            <th>Category</th>
                            <th class="text-end">Type</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end">Transactions</th>
                            <th class="text-end">Average</th>
                            <th class="text-end">% of Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            @php
                                $categoryData = (array) $category;
                                $isIncome = isset($categoryData['type']) ? $categoryData['type'] == 'Income' : 
                                          (isset($categoryData['category_type']) ? $categoryData['category_type'] == 'Income' : false);
                                $categoryName = $categoryData['name'] ?? ($categoryData['CategoryName'] ?? 'Unknown');
                                $totalAmount = $categoryData['total_amount'] ?? 0;
                                $transactionCount = $categoryData['transaction_count'] ?? 0;
                                $averageAmount = $categoryData['average_amount'] ?? 0;
                                $percentage = $categoryData['percentage'] ?? 0;
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-2" style="width: 12px; height: 12px; background-color: {{ $isIncome ? '#28a745' : '#dc3545' }}; border-radius: 2px;"></div>
                                        <span class="fw-medium">{{ $categoryName }}</span>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <span class="badge bg-{{ $isIncome ? 'success' : 'danger' }}">
                                        {{ $isIncome ? 'Income' : 'Expense' }}
                                    </span>
                                </td>
                                <td class="text-end fw-bold {{ $isIncome ? 'text-success' : 'text-danger' }}">
                                    ₹{{ number_format($totalAmount, 2) }}
                                </td>
                                <td class="text-end">{{ $transactionCount }}</td>
                                <td class="text-end">₹{{ number_format($averageAmount, 2) }}</td>
                                <td class="text-end">
                                    <div class="d-flex align-items-center justify-content-end">
                                        <div class="progress me-2" style="width: 60px; height: 8px;">
                                            <div class="progress-bar bg-{{ $isIncome ? 'success' : 'danger' }}" 
                                                 style="width: {{ $percentage }}%">
                                            </div>
                                        </div>
                                        <span>{{ number_format($percentage, 1) }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    @if(isset($summary))
                    <tfoot class="table-light">
                        <tr class="fw-bold">
                            <td>Total</td>
                            <td class="text-end">
                                <span class="badge bg-info">{{ $summary->total_categories ?? 0 }} Categories</span>
                            </td>
                            <td class="text-end">₹{{ number_format($summary->total_amount ?? 0, 2) }}</td>
                            <td class="text-end">{{ $summary->total_transactions ?? 0 }}</td>
                            <td class="text-end">₹{{ number_format($summary->avg_transaction ?? 0, 2) }}</td>
                            <td class="text-end">100%</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-tags fa-3x text-gray-300 mb-3"></i>
                <h5 class="text-muted">No category data available</h5>
                <p class="text-muted">Try selecting a different date range or filter</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Top Categories -->
    @if((isset($topIncomeCategories) && count($topIncomeCategories) > 0) || (isset($topExpenseCategories) && count($topExpenseCategories) > 0))
    <div class="row mt-4">
        @if(isset($topIncomeCategories) && count($topIncomeCategories) > 0)
        <div class="col-lg-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-header">
                    <h5 class="mb-0 text-success">
                        <i class="fas fa-trophy me-2"></i>Top Income Categories
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($topIncomeCategories as $index => $category)
                        @php
                            $catData = (array) $category;
                            $catName = $catData['name'] ?? ($catData['CategoryName'] ?? 'Unknown');
                            $catAmount = $catData['total_amount'] ?? 0;
                            $catPercentage = $catData['percentage'] ?? 0;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-medium">
                                    {{ $index + 1 }}. {{ $catName }}
                                </span>
                                <span class="text-success fw-bold">
                                    ₹{{ number_format($catAmount, 2) }}
                                </span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: {{ $catPercentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        @if(isset($topExpenseCategories) && count($topExpenseCategories) > 0)
        <div class="col-lg-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-header">
                    <h5 class="mb-0 text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Top Expense Categories
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($topExpenseCategories as $index => $category)
                        @php
                            $catData = (array) $category;
                            $catName = $catData['name'] ?? ($catData['CategoryName'] ?? 'Unknown');
                            $catAmount = $catData['total_amount'] ?? 0;
                            $catPercentage = $catData['percentage'] ?? 0;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-medium">
                                    {{ $index + 1 }}. {{ $catName }}
                                </span>
                                <span class="text-danger fw-bold">
                                    ₹{{ number_format($catAmount, 2) }}
                                </span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-danger" style="width: {{ $catPercentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Initialize charts
    document.addEventListener('DOMContentLoaded', function() {
        @if(isset($categories) && count($categories) > 0)
            initializeCharts();
        @endif
    });

    // Initialize charts
    function initializeCharts() {
        @if(isset($categories) && count($categories) > 0)
            // Prepare data for category chart
            const categories = @json($categories);
            const labels = [];
            const data = [];
            const colors = [];
            let totalAmount = 0;
            
            // Process data
            categories.forEach(category => {
                const cat = typeof category === 'object' ? category : JSON.parse(category);
                const amount = parseFloat(cat.total_amount || 0);
                const isIncome = cat.type === 'Income' || cat.category_type === 'Income';
                
                if (amount > 0) {
                    labels.push(cat.name || cat.CategoryName || 'Unknown');
                    data.push(amount);
                    colors.push(isIncome ? '#28a745' : '#dc3545');
                    totalAmount += amount;
                }
            });
            
            // Category Chart
            const categoryCtx = document.getElementById('categoryChart').getContext('2d');
            window.categoryChart = new Chart(categoryCtx, {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: colors,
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
                                padding: 15,
                                usePointStyle: true
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const percentage = ((value / totalAmount) * 100).toFixed(1);
                                    return `${context.label}: ₹${value.toLocaleString('en-IN', {minimumFractionDigits: 2})} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
            
            // Type Chart
            const typeCtx = document.getElementById('typeChart').getContext('2d');
            let incomeTotal = 0;
            let expenseTotal = 0;
            
            categories.forEach(category => {
                const cat = typeof category === 'object' ? category : JSON.parse(category);
                const amount = parseFloat(cat.total_amount || 0);
                const isIncome = cat.type === 'Income' || cat.category_type === 'Income';
                
                if (isIncome) {
                    incomeTotal += amount;
                } else {
                    expenseTotal += amount;
                }
            });
            
            window.typeChart = new Chart(typeCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Income', 'Expense'],
                    datasets: [{
                        data: [incomeTotal, expenseTotal],
                        backgroundColor: ['#28a745', '#dc3545'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `₹${context.raw.toLocaleString('en-IN', {minimumFractionDigits: 2})}`;
                                }
                            }
                        }
                    }
                }
            });
            
            // Chart type toggle
            document.querySelectorAll('input[name="chartType"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    if (window.categoryChart) {
                        window.categoryChart.config.type = this.value;
                        window.categoryChart.update();
                    }
                });
            });
        @endif
    }
    
    // Toggle chart type
    function toggleChartType() {
        const types = ['pie', 'doughnut', 'bar'];
        const currentType = window.categoryChart.config.type;
        const currentIndex = types.indexOf(currentType);
        const nextType = types[(currentIndex + 1) % types.length];
        
        window.categoryChart.config.type = nextType;
        window.categoryChart.update();
        
        // Update radio buttons
        document.querySelector(`input[name="chartType"][value="${nextType}"]`).checked = true;
    }
    
    // Download chart
    function downloadChart() {
        if (!window.categoryChart) {
            alert('No chart available to download');
            return;
        }
        
        const link = document.createElement('a');
        link.download = 'category-chart.png';
        link.href = document.getElementById('categoryChart').toDataURL('image/png');
        link.click();
    }
    
    // Export table
    function exportTable() {
        const table = document.getElementById('categoryTable');
        const rows = table.querySelectorAll('tr');
        const csv = [];
        
        for (let i = 0; i < rows.length; i++) {
            const row = [], cols = rows[i].querySelectorAll('td, th');
            
            for (let j = 0; j < cols.length; j++) {
                let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, '').replace(/(\s\s)/gm, ' ');
                data = data.replace(/"/g, '""');
                row.push('"' + data + '"');
            }
            
            csv.push(row.join(','));
        }
        
        // Download CSV
        const csvString = csv.join('\n');
        const blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'category-report-' + new Date().toISOString().split('T')[0] + '.csv';
        a.click();
    }
    
    // Print table
    function printTable() {
        const printContent = document.getElementById('categoryTable').cloneNode(true);
        
        const printWindow = window.open('', '', 'width=900,height=600');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Category Report</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        table { width: 100%; border-collapse: collapse; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f5f5f5; }
                        .text-end { text-align: right; }
                        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
                        .bg-success { background-color: #28a745; color: white; }
                        .bg-danger { background-color: #dc3545; color: white; }
                        .text-success { color: #28a745; }
                        .text-danger { color: #dc3545; }
                        .header { text-align: center; margin-bottom: 20px; }
                        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h2>Category-wise Report</h2>
                        <p>Date Range: {{ request('start_date', date('Y-m-01')) }} to {{ request('end_date', date('Y-m-t')) }}</p>
                        <p>Generated: ${new Date().toLocaleString()}</p>
                    </div>
                    ${printContent.outerHTML}
                    <div class="footer">
                        <p>Report generated by Expense Management System</p>
                    </div>
                </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }
    
    // Print report
    function printReport() {
        window.print();
    }
</script>
@endsection

@push('styles')
<style>
    .stat-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 18px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.04);
    }
    
    .progress {
        background-color: #f1f5f9;
        border-radius: 10px;
    }
    
    .progress-bar {
        border-radius: 10px;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0,0,0,0.02);
    }
    
    .btn-check:checked + .btn-outline-primary {
        background-color: #0d6efd;
        color: white;
    }
</style>
@endpush