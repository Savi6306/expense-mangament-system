@extends('admin.layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-chart-bar text-primary mr-2"></i>Reports & Analytics
            </h1>
            <p class="text-muted">Generate, view, and analyze financial reports</p>
        </div>
        <div>
            <button class="btn btn-primary" data-toggle="modal" data-target="#quickReportModal">
                <i class="fas fa-plus mr-2"></i>Quick Report
            </button>
            <a href="{{ route('admin.reports.history') }}" class="btn btn-outline-secondary">
                <i class="fas fa-history mr-2"></i>Report History
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Reports Generated</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_reports'] ?? 0 }}</div>
                            <div class="mt-2 mb-0 text-muted text-xs">
                                <span class="text-success mr-2"><i class="fas fa-arrow-up"></i> 12%</span>
                                <span>From last month</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                This Month's Income</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['monthly_income'] ?? 0) }}</div>
                            <div class="mt-2 mb-0 text-muted text-xs">
                                <span class="{{ ($stats['income_growth'] ?? 0) >= 0 ? 'text-success' : 'text-danger' }} mr-2">
                                    <i class="fas fa-arrow-{{ ($stats['income_growth'] ?? 0) >= 0 ? 'up' : 'down' }}"></i> {{ abs($stats['income_growth'] ?? 0) }}%
                                </span>
                                <span>From last month</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                This Month's Expense</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['monthly_expense'] ?? 0) }}</div>
                            <div class="mt-2 mb-0 text-muted text-xs">
                                <span class="{{ ($stats['expense_growth'] ?? 0) >= 0 ? 'text-danger' : 'text-success' }} mr-2">
                                    <i class="fas fa-arrow-{{ ($stats['expense_growth'] ?? 0) >= 0 ? 'up' : 'down' }}"></i> {{ abs($stats['expense_growth'] ?? 0) }}%
                                </span>
                                <span>From last month</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Net Balance</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['net_balance'] ?? 0) }}</div>
                            <div class="mt-2 mb-0 text-muted text-xs">
                                @if(($stats['net_balance'] ?? 0) >= 0)
                                    <span class="text-success mr-2"><i class="fas fa-smile"></i> Positive</span>
                                @else
                                    <span class="text-danger mr-2"><i class="fas fa-frown"></i> Negative</span>
                                @endif
                                <span>This month</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-balance-scale fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Report Types Section -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-file-contract mr-2"></i>Available Report Types
                    </h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" 
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                             aria-labelledby="dropdownMenuLink">
                            <a class="dropdown-item" href="{{ route('admin.reports.custom') }}">
                                <i class="fas fa-cog mr-2"></i>Custom Report Builder
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.reports.scheduled') }}">
                                <i class="fas fa-clock mr-2"></i>Scheduled Reports
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-question-circle mr-2"></i>Help & Documentation
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Monthly Report -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-left-primary h-100 report-card" 
                                 onclick="window.location.href='{{ route('admin.reports.monthly') }}'"
                                 style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-calendar-alt text-white"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h5 class="font-weight-bold text-primary mb-0">Monthly Report</h5>
                                            <small class="text-muted">Income & Expense Summary</small>
                                        </div>
                                    </div>
                                    <p class="card-text text-muted">Detailed monthly financial summary with income, expense, and net balance analysis.</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="badge badge-primary">PDF, Excel, CSV</span>
                                        <small class="text-muted">
                                            <i class="fas fa-clock mr-1"></i>2 min ago
                                        </small>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-top-0">
                                    <a href="{{ route('admin.reports.monthly') }}" class="btn btn-outline-primary btn-sm btn-block">
                                        <i class="fas fa-play-circle mr-2"></i>Generate Report
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Category-wise Report -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-left-success h-100 report-card"
                                 onclick="window.location.href='{{ route('admin.reports.categoryWise') }}'"
                                 style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-tags text-white"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h5 class="font-weight-bold text-success mb-0">Category-wise Report</h5>
                                            <small class="text-muted">Spending by Categories</small>
                                        </div>
                                    </div>
                                    <p class="card-text text-muted">Analyze expenses and income across different categories with visual breakdown.</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="badge badge-success">PDF, Excel, CSV</span>
                                        <small class="text-muted">
                                            <i class="fas fa-clock mr-1"></i>1 hour ago
                                        </small>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-top-0">
                                    <a href="{{ route('admin.reports.categoryWise') }}" class="btn btn-outline-success btn-sm btn-block">
                                        <i class="fas fa-play-circle mr-2"></i>Generate Report
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Custom Report -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-left-warning h-100 report-card"
                                 onclick="window.location.href='{{ route('admin.reports.custom') }}'"
                                 style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-sliders-h text-white"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h5 class="font-weight-bold text-warning mb-0">Custom Report</h5>
                                            <small class="text-muted">Build Your Own Report</small>
                                        </div>
                                    </div>
                                    <p class="card-text text-muted">Create customized reports with advanced filters, date ranges, and specific criteria.</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="badge badge-warning">All Formats</span>
                                        <small class="text-muted">
                                            <i class="fas fa-clock mr-1"></i>Today
                                        </small>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-top-0">
                                    <a href="{{ route('admin.reports.custom') }}" class="btn btn-outline-warning btn-sm btn-block">
                                        <i class="fas fa-cogs mr-2"></i>Build Report
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Budget Alert Report -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-left-danger h-100 report-card"
                                 onclick="window.location.href='{{ route('admin.reports.budgetAlerts') }}'"
                                 style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="icon-circle bg-danger">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h5 class="font-weight-bold text-danger mb-0">Budget Alert Report</h5>
                                            <small class="text-muted">Budget vs Actual</small>
                                        </div>
                                    </div>
                                    <p class="card-text text-muted">Monitor budget utilization and get alerts for categories exceeding budget limits.</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="badge badge-danger">PDF, Email</span>
                                        @if($stats['budget_alerts'] ?? 0)
                                            <span class="badge badge-pill badge-danger">{{ $stats['budget_alerts'] }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-top-0">
                                    <a href="{{ route('admin.reports.budgetAlerts') }}" class="btn btn-outline-danger btn-sm btn-block">
                                        <i class="fas fa-bell mr-2"></i>Check Alerts
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Yearly Summary -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-left-info h-100 report-card"
                                 onclick="window.location.href='{{ route('admin.reports.yearly') }}'"
                                 style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="icon-circle bg-info">
                                            <i class="fas fa-chart-line text-white"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h5 class="font-weight-bold text-info mb-0">Yearly Summary</h5>
                                            <small class="text-muted">Annual Performance</small>
                                        </div>
                                    </div>
                                    <p class="card-text text-muted">Annual financial overview with month-by-month comparison and trend analysis.</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="badge badge-info">PDF, Excel</span>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar mr-1"></i>2024
                                        </small>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-top-0">
                                    <a href="{{ route('admin.reports.yearly') }}" class="btn btn-outline-info btn-sm btn-block">
                                        <i class="fas fa-chart-bar mr-2"></i>View Annual
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Transaction Report -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-left-secondary h-100 report-card"
                                 onclick="window.location.href='{{ route('admin.reports.transactions') }}'"
                                 style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="icon-circle bg-secondary">
                                            <i class="fas fa-exchange-alt text-white"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h5 class="font-weight-bold text-secondary mb-0">Transaction Report</h5>
                                            <small class="text-muted">Detailed Transactions</small>
                                        </div>
                                    </div>
                                    <p class="card-text text-muted">Complete transaction listing with search, filter, and export capabilities.</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="badge badge-secondary">CSV, Excel</span>
                                        <small class="text-muted">
                                            <i class="fas fa-database mr-1"></i>{{ $stats['total_transactions'] ?? 0 }} records
                                        </small>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-top-0">
                                    <a href="{{ route('admin.reports.transactions') }}" class="btn btn-outline-secondary btn-sm btn-block">
                                        <i class="fas fa-list mr-2"></i>View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats & Recent Reports -->
        <div class="col-lg-4 mb-4">
            <!-- Quick Stats -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bolt mr-2"></i>Quick Stats
                    </h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex align-items-center justify-content-between px-0 py-3 border-0">
                            <div>
                                <i class="fas fa-file-pdf text-danger mr-2"></i>
                                <span>PDF Reports</span>
                            </div>
                            <span class="badge badge-danger badge-pill">{{ $stats['pdf_count'] ?? 0 }}</span>
                        </div>
                        <div class="list-group-item d-flex align-items-center justify-content-between px-0 py-3 border-0">
                            <div>
                                <i class="fas fa-file-excel text-success mr-2"></i>
                                <span>Excel Reports</span>
                            </div>
                            <span class="badge badge-success badge-pill">{{ $stats['excel_count'] ?? 0 }}</span>
                        </div>
                        <div class="list-group-item d-flex align-items-center justify-content-between px-0 py-3 border-0">
                            <div>
                                <i class="fas fa-file-csv text-info mr-2"></i>
                                <span>CSV Reports</span>
                            </div>
                            <span class="badge badge-info badge-pill">{{ $stats['csv_count'] ?? 0 }}</span>
                        </div>
                        <div class="list-group-item d-flex align-items-center justify-content-between px-0 py-3 border-0">
                            <div>
                                <i class="fas fa-user-clock text-warning mr-2"></i>
                                <span>Pending Reports</span>
                            </div>
                            <span class="badge badge-warning badge-pill">{{ $stats['pending_reports'] ?? 0 }}</span>
                        </div>
                        <div class="list-group-item d-flex align-items-center justify-content-between px-0 py-3 border-0">
                            <div>
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <span>Completed Today</span>
                            </div>
                            <span class="badge badge-success badge-pill">{{ $stats['completed_today'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Reports -->
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history mr-2"></i>Recent Reports
                    </h6>
                    <a href="{{ route('admin.reports.history') }}" class="btn btn-sm btn-link">View All</a>
                </div>
                <div class="card-body">
                    @if(count($recentReports ?? []) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentReports as $report)
                                <a href="{{ route('admin.reports.view', $report->id) }}" 
                                   class="list-group-item list-group-item-action flex-column align-items-start border-0 px-0 py-3">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1 text-primary">{{ $report->report_name }}</h6>
                                        <small class="text-muted">{{ $report->created_at->diffForHumans() }}</small>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-{{ $report->format === 'pdf' ? 'file-pdf text-danger' : ($report->format === 'excel' ? 'file-excel text-success' : 'file-csv text-info') }} mr-1"></i>
                                            {{ strtoupper($report->format) }}
                                        </small>
                                        <span class="badge badge-{{ $report->status === 'completed' ? 'success' : ($report->status === 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($report->status) }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-file-alt fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">No reports generated yet</p>
                            <a href="{{ route('admin.reports.monthly') }}" class="btn btn-sm btn-primary">
                                Generate First Report
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-rocket mr-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.reports.export.all') }}" class="btn btn-outline-primary btn-block">
                                <i class="fas fa-download mr-2"></i>Export All Data
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-outline-success btn-block" data-toggle="modal" data-target="#scheduleReportModal">
                                <i class="fas fa-clock mr-2"></i>Schedule Report
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.reports.templates') }}" class="btn btn-outline-info btn-block">
                                <i class="fas fa-templates mr-2"></i>Report Templates
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.reports.settings') }}" class="btn btn-outline-secondary btn-block">
                                <i class="fas fa-cog mr-2"></i>Report Settings
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Report Modal -->
<div class="modal fade" id="quickReportModal" tabindex="-1" role="dialog" aria-labelledby="quickReportModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickReportModalLabel">
                    <i class="fas fa-bolt mr-2"></i>Quick Report
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="quickReportForm">
                    <div class="form-group">
                        <label for="reportType">Report Type</label>
                        <select class="form-control" id="reportType" required>
                            <option value="">Select Report Type</option>
                            <option value="monthly">Monthly Summary</option>
                            <option value="category">Category-wise</option>
                            <option value="custom">Custom Report</option>
                            <option value="budget">Budget Alert</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="dateRange">Date Range</label>
                        <select class="form-control" id="dateRange">
                            <option value="current_month">Current Month</option>
                            <option value="last_month">Last Month</option>
                            <option value="current_quarter">Current Quarter</option>
                            <option value="last_quarter">Last Quarter</option>
                            <option value="current_year">Current Year</option>
                            <option value="custom">Custom Range</option>
                        </select>
                    </div>
                    <div class="form-group" id="customDateRange" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="startDate">Start Date</label>
                                <input type="date" class="form-control" id="startDate">
                            </div>
                            <div class="col-md-6">
                                <label for="endDate">End Date</label>
                                <input type="date" class="form-control" id="endDate">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="format">Format</label>
                        <select class="form-control" id="format">
                            <option value="pdf">PDF</option>
                            <option value="excel">Excel</option>
                            <option value="csv">CSV</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="generateQuickReport()">
                    <i class="fas fa-play mr-2"></i>Generate
                </button>
            </div>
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
        font-size: 1.25rem;
    }
    
    .report-card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 10px;
        overflow: hidden;
    }
    
    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .list-group-item {
        border-left: 0;
        border-right: 0;
    }
    
    .list-group-item:first-child {
        border-top: 0;
    }
    
    .list-group-item:last-child {
        border-bottom: 0;
    }
    
    .card-header {
        border-bottom: 1px solid #e3e6f0;
        background-color: #f8f9fc;
    }
    
    .border-left-primary {
        border-left: 4px solid #4e73df !important;
    }
    
    .border-left-success {
        border-left: 4px solid #1cc88a !important;
    }
    
    .border-left-warning {
        border-left: 4px solid #f6c23e !important;
    }
    
    .border-left-danger {
        border-left: 4px solid #e74a3b !important;
    }
    
    .border-left-info {
        border-left: 4px solid #36b9cc !important;
    }
    
    .border-left-secondary {
        border-left: 4px solid #858796 !important;
    }
</style>
@endpush

@push('scripts')
<script>
    // Handle date range selection
    $('#dateRange').change(function() {
        if ($(this).val() === 'custom') {
            $('#customDateRange').slideDown();
        } else {
            $('#customDateRange').slideUp();
        }
    });
    
    // Generate quick report
    function generateQuickReport() {
        const reportType = $('#reportType').val();
        const dateRange = $('#dateRange').val();
        const format = $('#format').val();
        
        if (!reportType) {
            alert('Please select a report type');
            return;
        }
        
        // Build URL based on selections
        let url = '';
        switch(reportType) {
            case 'monthly':
                url = '/admin/reports/monthly';
                break;
            case 'category':
                url = '/admin/reports/category-wise';
                break;
            case 'budget':
                url = '/admin/reports/budget-alert';
                break;
            case 'custom':
                url = '/admin/reports/custom';
                break;
        }
        
        // Add parameters
        const params = new URLSearchParams();
        params.append('format', format);
        
        if (dateRange === 'custom') {
            params.append('start_date', $('#startDate').val());
            params.append('end_date', $('#endDate').val());
        } else {
            params.append('period', dateRange);
        }
        
        window.location.href = url + '?' + params.toString();
    }
    
    // Initialize tooltips
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
        
        // Set today's date as default for date inputs
        const today = new Date().toISOString().split('T')[0];
        $('#startDate').val(today);
        $('#endDate').val(today);
    });
</script>
@endpush