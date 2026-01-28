@extends('manager.layout.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header with Quick Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h3 fw-bold text-gray-800 mb-1">Manager Dashboard</h1>
            <p class="text-muted mb-0">Monitor expenses, approve requests & track analytics</p>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-primary btn-sm" 
                        data-bs-toggle="modal" data-bs-target="#bulkApproveModal">
                    <i class="fas fa-check-double me-1"></i> Bulk Approve
                </button>
                <a href="{{ route('manager.reports.generate') }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-file-export me-1"></i> Export
                </a>
            </div>
            <span class="badge bg-light text-dark border">
                <i class="fas fa-calendar-alt me-1"></i>
                {{ now()->format('d M, Y') }}
            </span>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Employees -->
        <div class="col-xl-3 col-lg-6">
            <div class="card border-0 shadow-sm h-100" data-aos="fade-up">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase small fw-semibold">Total Employees</h6>
                            <h3 class="fw-bold mb-0" data-stats="total-employees">{{ $totalEmployees ?? 0 }}</h3>
                        </div>
                        <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-success small">
                            <i class="fas fa-circle me-1"></i>
                            <span data-stats="active-employees">{{ $activeEmployees ?? 0 }}</span> active
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Expenses -->
        <div class="col-xl-3 col-lg-6">
            <div class="card border-0 shadow-sm h-100" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase small fw-semibold">Total Expenses</h6>
                            <h3 class="fw-bold mb-0" data-stats="total-expenses">₹{{ number_format($totalExpenses ?? 0, 2) }}</h3>
                        </div>
                        <div class="icon-circle bg-success bg-opacity-10 text-success">
                            <i class="fas fa-rupee-sign fa-lg"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-muted small">
                            <i class="fas fa-calendar me-1"></i>
                            This month: ₹<span data-stats="monthly-expenses">{{ number_format($currentMonthExpenses ?? 0, 2) }}</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Approvals -->
        <div class="col-xl-3 col-lg-6">
            <div class="card border-0 shadow-sm h-100" data-aos="fade-up" data-aos-delay="200">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase small fw-semibold">Pending Approvals</h6>
                            <h3 class="fw-bold mb-0" data-stats="pending-approvals">{{ $pendingExpenses ?? 0 }}</h3>
                        </div>
                        <div class="icon-circle bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-clock fa-lg"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('manager.expenses.approvals') }}" class="text-warning small text-decoration-none">
                            <i class="fas fa-external-link-alt me-1"></i>
                            Review now
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approval Rate -->
        <div class="col-xl-3 col-lg-6">
            <div class="card border-0 shadow-sm h-100" data-aos="fade-up" data-aos-delay="300">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase small fw-semibold">Approval Rate</h6>
                            <h3 class="fw-bold mb-0" data-stats="approval-rate">{{ $approvalRate ?? 0 }}%</h3>
                        </div>
                        <div class="icon-circle bg-info bg-opacity-10 text-info">
                            <i class="fas fa-chart-line fa-lg"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-info" role="progressbar" 
                                 style="width: {{ $approvalRate ?? 0 }}%"
                                 aria-valuenow="{{ $approvalRate ?? 0 }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <!-- Monthly Trend -->
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm h-100" data-aos="fade-up">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line text-primary me-2"></i>
                        Monthly Expense Trend
                    </h5>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-primary active" data-period="monthly">Monthly</button>
                        <button type="button" class="btn btn-outline-primary" data-period="quarterly">Quarterly</button>
                        <button type="button" class="btn btn-outline-primary" data-period="yearly">Yearly</button>
                    </div>
                </div>
                <div class="card-body">
                    @if($monthlyTrend->count() > 0)
                        <canvas id="monthlyTrendChart" height="250" aria-label="Monthly Expense Trend Chart" role="img"></canvas>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No expense data available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Category Distribution with Budget -->
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm h-100" data-aos="fade-up" data-aos-delay="100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie text-success me-2"></i>
                        Category Distribution
                    </h5>
                </div>
                <div class="card-body">
                    @if($categoryDistribution->count() > 0)
                        <canvas id="categoryChart" height="200" aria-label="Category Distribution Chart" role="img"></canvas>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No category data available</p>
                        </div>
                    @endif
                    
                    <!-- Budget Progress -->
                    @if(isset($monthlyBudget))
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0">Monthly Budget</h6>
                            <span class="badge bg-{{ $budgetPercentage > 90 ? 'danger' : ($budgetPercentage > 75 ? 'warning' : 'success') }}">
                                {{ $budgetPercentage ?? 0 }}%
                            </span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar progress-bar-striped {{ $budgetPercentage > 90 ? 'bg-danger' : ($budgetPercentage > 75 ? 'bg-warning' : 'bg-success') }}" 
                                 role="progressbar" 
                                 style="width: {{ min($budgetPercentage ?? 0, 100) }}%"
                                 aria-valuenow="{{ $budgetPercentage ?? 0 }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <small class="text-muted">₹{{ number_format($monthlyUsed ?? 0, 2) }} used</small>
                            <small class="text-muted">₹{{ number_format($monthlyBudget ?? 0, 2) }} total</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Approvals & Recent Activity -->
    <div class="row g-4 mb-4">
        <!-- Pending Approvals -->
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm h-100" data-aos="fade-up">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-clock text-warning me-2"></i>
                            Pending Approvals
                            <span class="badge bg-warning ms-2" data-stats="pending-count">{{ $pendingExpenses ?? 0 }}</span>
                        </h5>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="autoRefreshToggle" checked>
                            <label class="form-check-label small" for="autoRefreshToggle">Auto-refresh</label>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <caption class="visually-hidden">List of pending expense approvals</caption>
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="selectAll">
                                        </div>
                                    </th>
                                    <th>Employee</th>
                                    <th>Category</th>
                                    <th class="text-end">Amount</th>
                                    <th>Date</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="pendingApprovalsBody">
                                @forelse($pendingList as $expense)
                                    <tr data-expense-id="{{ $expense['id'] }}">
                                        <td class="ps-4">
                                            <div class="form-check">
                                                <input class="form-check-input expense-checkbox" type="checkbox" value="{{ $expense['id'] }}">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3">
                                                    @if($expense['user']->profile_image)
                                                        <img src="{{ asset('storage/' . $expense['user']->profile_image) }}" 
                                                             alt="{{ $expense['user']->name }}" 
                                                             class="rounded-circle" width="40" height="40">
                                                    @else
                                                        <div class="avatar-title bg-light rounded-circle">
                                                            <i class="fas fa-user text-primary"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $expense['user']->name ?? 'N/A' }}</h6>
                                                    <small class="text-muted">{{ $expense['user']->department ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                                <i class="fas fa-tag me-1"></i>
                                                {{ $expense['category']->name ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="text-end fw-semibold">
                                            ₹{{ number_format($expense['amount'], 2) }}
                                        </td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($expense['date'])->format('d M, Y') }}
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group" aria-label="Expense actions">
                                                <button type="button" 
                                                        class="btn btn-sm btn-success approve-btn"
                                                        data-expense-id="{{ $expense['id'] }}"
                                                        aria-label="Approve expense from {{ $expense['user']->name }}">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger reject-btn"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#rejectModal{{ $expense['id'] }}"
                                                        aria-label="Reject expense from {{ $expense['user']->name }}">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <a href="{{ route('manager.expenses.show', $expense['id']) }}" 
                                                   class="btn btn-sm btn-outline-info"
                                                   aria-label="View details of expense from {{ $expense['user']->name }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <div class="py-3">
                                                <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                                                <h5 class="text-muted">All Caught Up!</h5>
                                                <p class="text-muted mb-0">No pending approvals</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($pendingExpenses > 0)
                    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3">
                        <div>
                            <span class="text-muted small" id="selectedCount">0 selected</span>
                        </div>
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-outline-success" id="bulkApproveBtn" disabled>
                                <i class="fas fa-check-double me-1"></i> Approve Selected
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="bulkRejectBtn" disabled>
                                <i class="fas fa-times-circle me-1"></i> Reject Selected
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm h-100" data-aos="fade-up" data-aos-delay="100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-history text-info me-2"></i>
                        Recent Activity
                    </h5>
                    <button type="button" class="btn btn-sm btn-outline-info" id="refreshActivity">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    <div class="activity-feed" id="activityFeed">
                        @forelse($recentActivities as $activity)
                            <div class="feed-item mb-3">
                                <div class="d-flex">
                                    <div class="avatar-sm me-3">
                                        @switch($activity['type'])
                                            @case('approval')
                                                <div class="avatar-title bg-success bg-opacity-10 text-success rounded-circle">
                                                    <i class="fas fa-check"></i>
                                                </div>
                                                @break
                                            @case('rejection')
                                                <div class="avatar-title bg-danger bg-opacity-10 text-danger rounded-circle">
                                                    <i class="fas fa-times"></i>
                                                </div>
                                                @break
                                            @case('submission')
                                                <div class="avatar-title bg-primary bg-opacity-10 text-primary rounded-circle">
                                                    <i class="fas fa-paper-plane"></i>
                                                </div>
                                                @break
                                            @default
                                                <div class="avatar-title bg-info bg-opacity-10 text-info rounded-circle">
                                                    <i class="fas fa-info"></i>
                                                </div>
                                        @endswitch
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $activity['title'] }}</h6>
                                        <p class="text-muted small mb-1">{{ $activity['description'] }}</p>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">
                                                <i class="fas fa-user me-1"></i>
                                                {{ $activity['user'] }}
                                            </small>
                                            <small class="text-muted" data-time="{{ $activity['time'] }}">
                                                {{ $activity['time'] }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                                <p class="text-muted">No recent activity</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Top Employees & Department Expenses -->
    <div class="row g-4">
        <!-- Top Spending Employees -->
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm h-100" data-aos="fade-up">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-trophy text-warning me-2"></i>
                            Top Spending Employees
                        </h5>
                        <select class="form-select form-select-sm w-auto" id="topEmployeePeriod">
                            <option value="month">This Month</option>
                            <option value="quarter">This Quarter</option>
                            <option value="year" selected>This Year</option>
                            <option value="all">All Time</option>
                        </select>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <caption class="visually-hidden">Top spending employees list</caption>
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Employee</th>
                                    <th class="text-center">Expenses</th>
                                    <th class="text-end pe-4">Total Amount</th>
                                    <th class="text-end pe-4">Average</th>
                                </tr>
                            </thead>
                            <tbody id="topEmployeesBody">
                                @forelse($topSpendingEmployees as $employee)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3">
                                                    @if($employee['avatar'])
                                                        <img src="{{ $employee['avatar'] }}" 
                                                             alt="{{ $employee['name'] }}" 
                                                             class="rounded-circle" width="40" height="40">
                                                    @else
                                                        <div class="avatar-title bg-light rounded-circle">
                                                            <i class="fas fa-user text-primary"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $employee['name'] }}</h6>
                                                    <small class="text-muted">{{ $employee['department'] ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info">{{ $employee['count'] }}</span>
                                        </td>
                                        <td class="text-end pe-4 fw-semibold">
                                            ₹{{ number_format($employee['total'], 2) }}
                                        </td>
                                        <td class="text-end pe-4">
                                            ₹{{ number_format($employee['avg'], 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="fas fa-user-friends fa-2x text-muted mb-3"></i>
                                            <p class="text-muted">No employee data available</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Department Expenses -->
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm h-100" data-aos="fade-up" data-aos-delay="100">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-building text-purple me-2"></i>
                            Department-wise Expenses
                        </h5>
                        <select class="form-select form-select-sm w-auto" id="departmentPeriod">
                            <option value="month">This Month</option>
                            <option value="quarter">This Quarter</option>
                            <option value="year" selected>This Year</option>
                        </select>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <caption class="visually-hidden">Department-wise expense distribution</caption>
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Department</th>
                                    <th class="text-center">Employees</th>
                                    <th class="text-end pe-4">Total Expenses</th>
                                    <th class="text-end pe-4">Avg/Employee</th>
                                </tr>
                            </thead>
                            <tbody id="departmentExpensesBody">
                                @forelse($departmentExpenses as $department)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3">
                                                    <div class="avatar-title bg-light rounded-circle">
                                                        <i class="fas fa-building text-purple"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $department['name'] }}</h6>
                                                    <small class="text-muted">{{ $department['manager'] ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-purple">{{ $department['employee_count'] }}</span>
                                        </td>
                                        <td class="text-end pe-4 fw-semibold">
                                            ₹{{ number_format($department['total'], 2) }}
                                        </td>
                                        <td class="text-end pe-4">
                                            ₹{{ number_format($department['avg_per_employee'], 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="fas fa-building fa-2x text-muted mb-3"></i>
                                            <p class="text-muted">No department data available</p>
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

</div>

<!-- Bulk Approve Modal -->
<div class="modal fade" id="bulkApproveModal" tabindex="-1" aria-labelledby="bulkApproveModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="bulkApproveForm" action="{{ route('manager.expenses.bulk-approve') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="bulkApproveModalLabel">Bulk Approve Expenses</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Selected Expenses: <span id="bulkCount">0</span> items</label>
                        <div id="selectedExpensesList" class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
                            <!-- Selected expenses will be listed here -->
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Approval Note (Optional)</label>
                        <textarea class="form-control" name="approval_note" rows="3" 
                                  placeholder="Add a note for the approval..."></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="send_notification" id="sendNotification" checked>
                        <label class="form-check-label" for="sendNotification">
                            Send notification to employees
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Approve Selected</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Reject Modal -->
<div class="modal fade" id="bulkRejectModal" tabindex="-1" aria-labelledby="bulkRejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="bulkRejectForm" action="{{ route('manager.expenses.bulk-reject') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="bulkRejectModalLabel">Bulk Reject Expenses</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Reason for Rejection</label>
                        <textarea class="form-control" name="rejection_reason" rows="3" 
                                  placeholder="Please provide a reason for rejection..." required></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="send_notification" id="sendRejectNotification" checked>
                        <label class="form-check-label" for="sendRejectNotification">
                            Send notification to employees
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Selected</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Rejection Modals -->
@foreach($pendingList as $expense)
<div class="modal fade" id="rejectModal{{ $expense['id'] }}" tabindex="-1" aria-labelledby="rejectModalLabel{{ $expense['id'] }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('manager.expenses.reject', $expense['id']) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel{{ $expense['id'] }}">Reject Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Rejecting expense from {{ $expense['user']->name ?? 'Employee' }}
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason for Rejection</label>
                        <textarea class="form-control" name="rejection_reason" rows="3" 
                                  placeholder="Please provide a reason for rejection..." required></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="send_notification" id="sendNotification{{ $expense['id'] }}" checked>
                        <label class="form-check-label" for="sendNotification{{ $expense['id'] }}">
                            Send notification to employee
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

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
    }
    
    .avatar-title {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .activity-feed .feed-item {
        padding-bottom: 15px;
        border-bottom: 1px solid #f0f0f0;
        margin-bottom: 15px;
    }
    
    .activity-feed .feed-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .badge.bg-purple {
        background-color: #8b5cf6 !important;
    }
    
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important;
    }
    
    /* Custom scrollbar for activity feed */
    #activityFeed::-webkit-scrollbar {
        width: 6px;
    }
    
    #activityFeed::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    
    #activityFeed::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }
    
    #activityFeed::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
    
    /* Animation for new items */
    @keyframes highlight {
        from { background-color: #e7f4ff; }
        to { background-color: transparent; }
    }
    
    .highlight-row {
        animation: highlight 2s ease-out;
    }
</style>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
<script>
    // CSRF Token setup for AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Initialize AOS (Animate on Scroll) if available
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 600,
            once: true
        });
    }
    
    // Monthly Trend Chart
    @if($monthlyTrend && $monthlyTrend->count() > 0)
    const trendCtx = document.getElementById('monthlyTrendChart').getContext('2d');

    // Prepare the labels in PHP format
    const monthlyLabels = {!! $monthlyTrend->pluck('month')->map(function($month) {
        $date = \Carbon\Carbon::parse($month . '-01');
        return $date->format('M Y');
    })->toJson() !!};

    const monthlyData = {!! $monthlyTrend->pluck('total')->toJson() !!};

    const trendChart = new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'Expense Amount',
                data: monthlyData,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#3b82f6',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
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
                            return '₹' + context.raw.toLocaleString('en-IN');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false
                    },
                    ticks: {
                        callback: function(value) {
                            return '₹' + value.toLocaleString('en-IN');
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
    
    // Handle period switching
    document.querySelectorAll('[data-period]').forEach(button => {
        button.addEventListener('click', function() {
            // Update active button
            document.querySelectorAll('[data-period]').forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');
            
            // Fetch data for selected period
            fetchChartData(this.dataset.period);
        });
    });
    
    async function fetchChartData(period) {
        try {
            const response = await fetch(`/api/manager/expenses/trend?period=${period}`, {
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            
            // Update chart
            trendChart.data.labels = data.labels;
            trendChart.data.datasets[0].data = data.data;
            trendChart.update();
        } catch (error) {
            console.error('Error fetching chart data:', error);
        }
    }
    @endif
    
    // Category Distribution Chart
    @if($categoryDistribution && $categoryDistribution->count() > 0)
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    
    // Use toJson() instead of json_encode() for consistency
    const categoryChart = new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: {!! $categoryDistribution->pluck('name')->toJson() !!},
            datasets: [{
                data: {!! $categoryDistribution->pluck('amount')->toJson() !!},
                backgroundColor: {!! $categoryDistribution->pluck('color')->toJson() !!},
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 15,
                        usePointStyle: true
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
    
    // Bulk Actions Functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const expenseCheckboxes = document.querySelectorAll('.expense-checkbox');
    const selectedCountElement = document.getElementById('selectedCount');
    const bulkApproveBtn = document.getElementById('bulkApproveBtn');
    const bulkRejectBtn = document.getElementById('bulkRejectBtn');
    const bulkCountElement = document.getElementById('bulkCount');
    const selectedExpensesList = document.getElementById('selectedExpensesList');
    
    function updateSelectedCount() {
        const selectedCount = document.querySelectorAll('.expense-checkbox:checked').length;
        selectedCountElement.textContent = `${selectedCount} selected`;
        bulkCountElement.textContent = selectedCount;
        
        // Update buttons state
        bulkApproveBtn.disabled = selectedCount === 0;
        bulkRejectBtn.disabled = selectedCount === 0;
        
        // Update selected expenses list
        updateSelectedExpensesList();
    }
    
    function updateSelectedExpensesList() {
        const selectedExpenses = [];
        document.querySelectorAll('.expense-checkbox:checked').forEach(checkbox => {
            const row = checkbox.closest('tr');
            const employeeName = row.querySelector('h6.mb-0').textContent;
            const amount = row.querySelector('.fw-semibold').textContent;
            const date = row.querySelector('td:nth-child(5)').textContent;
            selectedExpenses.push({id: checkbox.value, employeeName, amount, date});
        });
        
        // Update the list in bulk modal
        selectedExpensesList.innerHTML = selectedExpenses.map(expense => `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <strong>${expense.employeeName}</strong>
                    <div class="small text-muted">${expense.date} • ${expense.amount}</div>
                </div>
                <input type="hidden" name="expense_ids[]" value="${expense.id}">
            </div>
        `).join('');
        
        if (selectedExpenses.length === 0) {
            selectedExpensesList.innerHTML = '<div class="text-muted text-center py-2">No expenses selected</div>';
        }
    }
    
    // Select All functionality
    selectAllCheckbox?.addEventListener('change', function() {
        expenseCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });
    
    // Individual checkbox change
    expenseCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });
    
    // Bulk approve button click
    bulkApproveBtn?.addEventListener('click', function() {
        const selectedCount = document.querySelectorAll('.expense-checkbox:checked').length;
        if (selectedCount > 0) {
            const modal = new bootstrap.Modal(document.getElementById('bulkApproveModal'));
            modal.show();
        }
    });
    
    // Bulk reject button click
    bulkRejectBtn?.addEventListener('click', function() {
        const selectedCount = document.querySelectorAll('.expense-checkbox:checked').length;
        if (selectedCount > 0) {
            // Add selected expense IDs to form
            const form = document.getElementById('bulkRejectForm');
            const idsInput = document.createElement('input');
            idsInput.type = 'hidden';
            idsInput.name = 'expense_ids';
            idsInput.value = Array.from(document.querySelectorAll('.expense-checkbox:checked'))
                .map(cb => cb.value).join(',');
            form.appendChild(idsInput);
            
            const modal = new bootstrap.Modal(document.getElementById('bulkRejectModal'));
            modal.show();
        }
    });
    
    // Individual approve button click
    document.querySelectorAll('.approve-btn').forEach(button => {
        button.addEventListener('click', async function() {
            const expenseId = this.dataset.expenseId;
            const employeeName = this.closest('tr').querySelector('h6.mb-0').textContent;
            
            if (confirm(`Approve expense from ${employeeName}?`)) {
                try {
                    const response = await fetch(`/manager/expenses/${expenseId}/approve`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Content-Type': 'application/json'
                        }
                    });
                    
                    if (response.ok) {
                        // Remove row with animation
                        const row = this.closest('tr');
                        row.style.transition = 'opacity 0.3s';
                        row.style.opacity = '0';
                        setTimeout(() => row.remove(), 300);
                        
                        // Update pending count
                        updatePendingCount(-1);
                    }
                } catch (error) {
                    console.error('Error approving expense:', error);
                    alert('Failed to approve expense. Please try again.');
                }
            }
        });
    });
    
    // Auto-refresh functionality
    const autoRefreshToggle = document.getElementById('autoRefreshToggle');
    let refreshInterval;
    
    function startAutoRefresh() {
        refreshInterval = setInterval(fetchDashboardUpdates, 30000); // Every 30 seconds
    }
    
    function stopAutoRefresh() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
        }
    }
    
    function fetchDashboardUpdates() {
        fetch('/api/manager/dashboard/updates', {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Update pending count
            if (data.pendingCount !== undefined) {
                document.querySelector('[data-stats="pending-approvals"]').textContent = data.pendingCount;
                document.querySelector('[data-stats="pending-count"]').textContent = data.pendingCount;
            }
            
            // Add new pending expenses to table
            if (data.newPending && data.newPending.length > 0) {
                addNewPendingExpenses(data.newPending);
            }
            
            // Update stats
            updateStats(data.stats);
            
            // Update activity feed
            if (data.newActivities && data.newActivities.length > 0) {
                addNewActivities(data.newActivities);
            }
        })
        .catch(error => console.error('Error fetching updates:', error));
    }
    
    function addNewPendingExpenses(expenses) {
        const tbody = document.getElementById('pendingApprovalsBody');
        expenses.forEach(expense => {
            const row = document.createElement('tr');
            row.className = 'highlight-row';
            row.innerHTML = `
                <td class="ps-4">
                    <div class="form-check">
                        <input class="form-check-input expense-checkbox" type="checkbox" value="${expense.id}">
                    </div>
                </td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm me-3">
                            <div class="avatar-title bg-light rounded-circle">
                                <i class="fas fa-user text-primary"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-0">${expense.employee_name}</h6>
                            <small class="text-muted">${expense.department}</small>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="badge bg-info bg-opacity-10 text-info border border-info">
                        <i class="fas fa-tag me-1"></i>
                        ${expense.category}
                    </span>
                </td>
                <td class="text-end fw-semibold">
                    ₹${parseFloat(expense.amount).toLocaleString('en-IN', {minimumFractionDigits: 2})}
                </td>
                <td>${expense.date}</td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-sm btn-success approve-btn" data-expense-id="${expense.id}">
                            <i class="fas fa-check"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger reject-btn" data-bs-toggle="modal" data-bs-target="#rejectModal${expense.id}">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </td>
            `;
            
            // Insert at the beginning
            tbody.insertBefore(row, tbody.firstChild);
            
            // Add event listener to new approve button
            row.querySelector('.approve-btn').addEventListener('click', function() {
                handleIndividualApprove.call(this);
            });
        });
        
        // Re-attach checkbox event listeners
        attachCheckboxListeners();
    }
    
    function addNewActivities(activities) {
        const feed = document.getElementById('activityFeed');
        activities.forEach(activity => {
            const item = document.createElement('div');
            item.className = 'feed-item mb-3';
            item.innerHTML = `
                <div class="d-flex">
                    <div class="avatar-sm me-3">
                        <div class="avatar-title ${activity.icon_class} bg-opacity-10 ${activity.text_class} rounded-circle">
                            <i class="fas ${activity.icon}"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="mb-0">${activity.title}</h6>
                        <p class="text-muted small mb-1">${activity.description}</p>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>
                                ${activity.user}
                            </small>
                            <small class="text-muted">${activity.time}</small>
                        </div>
                    </div>
                </div>
            `;
            
            // Insert at the beginning
            feed.insertBefore(item, feed.firstChild);
        });
        
        // Limit feed to 10 items
        while (feed.children.length > 10) {
            feed.removeChild(feed.lastChild);
        }
    }
    
    function updateStats(stats) {
        if (!stats) return;
        
        Object.keys(stats).forEach(key => {
            const element = document.querySelector(`[data-stats="${key}"]`);
            if (element) {
                element.textContent = stats[key];
            }
        });
    }
    
    function updatePendingCount(delta) {
        const pendingElement = document.querySelector('[data-stats="pending-approvals"]');
        const countElement = document.querySelector('[data-stats="pending-count"]');
        const currentCount = parseInt(pendingElement.textContent);
        const newCount = Math.max(0, currentCount + delta);
        
        pendingElement.textContent = newCount;
        countElement.textContent = newCount;
    }
    
    function attachCheckboxListeners() {
        document.querySelectorAll('.expense-checkbox').forEach(checkbox => {
            checkbox.removeEventListener('change', updateSelectedCount);
            checkbox.addEventListener('change', updateSelectedCount);
        });
    }
    
    // Initialize auto-refresh based on toggle state
    if (autoRefreshToggle?.checked) {
        startAutoRefresh();
    }
    
    autoRefreshToggle?.addEventListener('change', function() {
        if (this.checked) {
            startAutoRefresh();
        } else {
            stopAutoRefresh();
        }
    });
    
    // Refresh activity feed button
    document.getElementById('refreshActivity')?.addEventListener('click', function() {
        this.classList.add('fa-spin');
        fetchDashboardUpdates();
        setTimeout(() => this.classList.remove('fa-spin'), 1000);
    });
    
    // Period selectors for tables
    document.getElementById('topEmployeePeriod')?.addEventListener('change', function() {
        fetchTopEmployees(this.value);
    });
    
    document.getElementById('departmentPeriod')?.addEventListener('change', function() {
        fetchDepartmentExpenses(this.value);
    });
    
    async function fetchTopEmployees(period) {
        try {
            const response = await fetch(`/api/manager/employees/top?period=${period}`, {
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            updateTopEmployeesTable(data);
        } catch (error) {
            console.error('Error fetching top employees:', error);
        }
    }
    
    async function fetchDepartmentExpenses(period) {
        try {
            const response = await fetch(`/api/manager/departments/expenses?period=${period}`, {
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            updateDepartmentExpensesTable(data);
        } catch (error) {
            console.error('Error fetching department expenses:', error);
        }
    }
    
    function updateTopEmployeesTable(data) {
        const tbody = document.getElementById('topEmployeesBody');
        tbody.innerHTML = data.map(employee => `
            <tr>
                <td class="ps-4">
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm me-3">
                            <div class="avatar-title bg-light rounded-circle">
                                <i class="fas fa-user text-primary"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-0">${employee.name}</h6>
                            <small class="text-muted">${employee.department}</small>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <span class="badge bg-info">${employee.count}</span>
                </td>
                <td class="text-end pe-4 fw-semibold">
                    ₹${parseFloat(employee.total).toLocaleString('en-IN', {minimumFractionDigits: 2})}
                </td>
                <td class="text-end pe-4">
                    ₹${parseFloat(employee.avg).toLocaleString('en-IN', {minimumFractionDigits: 2})}
                </td>
            </tr>
        `).join('');
    }
    
    function updateDepartmentExpensesTable(data) {
        const tbody = document.getElementById('departmentExpensesBody');
        tbody.innerHTML = data.map(dept => `
            <tr>
                <td class="ps-4">
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm me-3">
                            <div class="avatar-title bg-light rounded-circle">
                                <i class="fas fa-building text-purple"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-0">${dept.name}</h6>
                            <small class="text-muted">${dept.manager}</small>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <span class="badge bg-purple">${dept.employee_count}</span>
                </td>
                <td class="text-end pe-4 fw-semibold">
                    ₹${parseFloat(dept.total).toLocaleString('en-IN', {minimumFractionDigits: 2})}
                </td>
                <td class="text-end pe-4">
                    ₹${parseFloat(dept.avg_per_employee).toLocaleString('en-IN', {minimumFractionDigits: 2})}
                </td>
            </tr>
        `).join('');
    }
    
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateSelectedCount();
        attachCheckboxListeners();
    });
    
    // Handle individual approve
    function handleIndividualApprove() {
        const expenseId = this.dataset.expenseId;
        const employeeName = this.closest('tr').querySelector('h6.mb-0').textContent;
        
        if (confirm(`Approve expense from ${employeeName}?`)) {
            fetch(`/manager/expenses/${expenseId}/approve`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (response.ok) {
                    const row = this.closest('tr');
                    row.style.transition = 'opacity 0.3s';
                    row.style.opacity = '0';
                    setTimeout(() => {
                        row.remove();
                        updatePendingCount(-1);
                    }, 300);
                } else {
                    alert('Failed to approve expense. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to approve expense. Please try again.');
            });
        }
    }
</script>
@endpush
