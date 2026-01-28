@extends('admin.layout.app')

@section('page-title', 'Transactions')
@section('page-subtitle', 'Manage All Transactions')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-exchange-alt text-primary mr-2"></i>Transactions
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Transactions</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('admin.transactions.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Transaction
            </a>
            <button class="btn btn-outline-secondary ms-2" data-bs-toggle="modal" data-bs-target="#filterModal">
                <i class="fas fa-filter mr-2"></i>Filters
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Total Income</h6>
                            <h4 class="mb-0 text-success">₹{{ number_format($summary['total_income'], 2) }}</h4>
                            @if(isset($summary['income_change_percentage']) && $summary['income_change_percentage'] != 0)
                            <small class="{{ $summary['income_change_percentage'] > 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-arrow-{{ $summary['income_change_percentage'] > 0 ? 'up' : 'down' }}"></i>
                                {{ abs($summary['income_change_percentage']) }}%
                            </small>
                            @endif
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-arrow-down fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Total Expense</h6>
                            <h4 class="mb-0 text-danger">₹{{ number_format($summary['total_expense'], 2) }}</h4>
                            @if(isset($summary['expense_change_percentage']) && $summary['expense_change_percentage'] != 0)
                            <small class="{{ $summary['expense_change_percentage'] > 0 ? 'text-danger' : 'text-success' }}">
                                <i class="fas fa-arrow-{{ $summary['expense_change_percentage'] > 0 ? 'up' : 'down' }}"></i>
                                {{ abs($summary['expense_change_percentage']) }}%
                            </small>
                            @endif
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-arrow-up fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Net Balance</h6>
                            <h4 class="mb-0 {{ $summary['net_balance'] >= 0 ? 'text-success' : 'text-danger' }}">
                                ₹{{ number_format($summary['net_balance'], 2) }}
                            </h4>
                            @if(isset($summary['balance_change_percentage']) && $summary['balance_change_percentage'] != 0)
                            <small class="{{ $summary['balance_change_percentage'] > 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-arrow-{{ $summary['balance_change_percentage'] > 0 ? 'up' : 'down' }}"></i>
                                {{ abs($summary['balance_change_percentage']) }}%
                            </small>
                            @endif
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-balance-scale fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Total</h6>
                            <h4 class="mb-0">{{ $summary['total_count'] }}</h4>
                            <small class="text-muted">Transactions</small>
                            @if(isset($summary['count_change_percentage']) && $summary['count_change_percentage'] != 0)
                            <small class="{{ $summary['count_change_percentage'] > 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-arrow-{{ $summary['count_change_percentage'] > 0 ? 'up' : 'down' }}"></i>
                                {{ abs($summary['count_change_percentage']) }}%
                            </small>
                            @endif
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-list fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Avg Amount</h6>
                            <h4 class="mb-0">₹{{ number_format($summary['average_amount'], 2) }}</h4>
                            <small class="text-muted">Per transaction</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calculator fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Status</h6>
                            <div class="d-flex gap-1 mb-1">
                                <span class="badge bg-success" title="Completed">
                                    {{ $summary['completed_count'] }}
                                </span>
                                <span class="badge bg-warning" title="Pending">
                                    {{ $summary['pending_count'] }}
                                </span>
                                <span class="badge bg-danger" title="Cancelled">
                                    {{ $summary['cancelled_count'] }}
                                </span>
                            </div>
                            <div class="progress" style="height: 5px;">
                                @if($summary['total_count'] > 0)
                                <div class="progress-bar bg-success" 
                                     style="width: {{ ($summary['completed_count'] / $summary['total_count']) * 100 }}%"></div>
                                <div class="progress-bar bg-warning" 
                                     style="width: {{ ($summary['pending_count'] / $summary['total_count']) * 100 }}%"></div>
                                <div class="progress-bar bg-danger" 
                                     style="width: {{ ($summary['cancelled_count'] / $summary['total_count']) * 100 }}%"></div>
                                @endif
                            </div>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-chart-pie fa-2x text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-filter me-2"></i>Filter Transactions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.transactions.index') }}" method="GET" id="filterForm">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date Range</label>
                                <div class="input-group">
                                    <input type="date" class="form-control" name="start_date" 
                                           value="{{ $filters['start_date'] ?? '' }}">
                                    <span class="input-group-text">to</span>
                                    <input type="date" class="form-control" name="end_date" 
                                           value="{{ $filters['end_date'] ?? '' }}">
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Transaction Type</label>
                                <select class="form-control" name="type">
                                    <option value="">All Types</option>
                                    <option value="income" {{ ($filters['type'] ?? '') == 'income' ? 'selected' : '' }}>Income</option>
                                    <option value="expense" {{ ($filters['type'] ?? '') == 'expense' ? 'selected' : '' }}>Expense</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-control" name="status">
                                    <option value="">All Status</option>
                                    <option value="pending" {{ ($filters['status'] ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="completed" {{ ($filters['status'] ?? '') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ ($filters['status'] ?? '') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-control" name="category_id">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                            {{ ($filters['category_id'] ?? '') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">User</label>
                                <select class="form-control" name="user_id">
                                    <option value="">All Users</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" 
                                            {{ ($filters['user_id'] ?? '') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department</label>
                                <select class="form-control" name="department_id">
                                    <option value="">All Departments</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" 
                                            {{ ($filters['department_id'] ?? '') == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Payment Method</label>
                                <select class="form-control" name="payment_method">
                                    <option value="">All Methods</option>
                                    @foreach($paymentMethods as $method)
                                        <option value="{{ $method }}" 
                                            {{ ($filters['payment_method'] ?? '') == $method ? 'selected' : '' }}>
                                            {{ ucwords(str_replace('_', ' ', $method)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Search</label>
                                <input type="text" class="form-control" name="search" 
                                       value="{{ $filters['search'] ?? '' }}" 
                                       placeholder="Description, Reference, Notes...">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Sort By</label>
                                <select class="form-control" name="sort_by">
                                    <option value="date" {{ ($filters['sort_by'] ?? 'date') == 'date' ? 'selected' : '' }}>Date</option>
                                    <option value="amount" {{ ($filters['sort_by'] ?? '') == 'amount' ? 'selected' : '' }}>Amount</option>
                                    <option value="created_at" {{ ($filters['sort_by'] ?? '') == 'created_at' ? 'selected' : '' }}>Created Date</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Sort Order</label>
                                <select class="form-control" name="sort_order">
                                    <option value="desc" {{ ($filters['sort_order'] ?? 'desc') == 'desc' ? 'selected' : '' }}>Descending</option>
                                    <option value="asc" {{ ($filters['sort_order'] ?? '') == 'asc' ? 'selected' : '' }}>Ascending</option>
                                </select>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Amount Range</label>
                                <div class="row g-2">
                                    <div class="col">
                                        <input type="number" class="form-control" name="min_amount" 
                                               value="{{ $filters['min_amount'] ?? '' }}" placeholder="Min Amount" step="0.01">
                                    </div>
                                    <div class="col-auto d-flex align-items-center">
                                        <span class="text-muted">to</span>
                                    </div>
                                    <div class="col">
                                        <input type="number" class="form-control" name="max_amount" 
                                               value="{{ $filters['max_amount'] ?? '' }}" placeholder="Max Amount" step="0.01">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-secondary">Reset</a>
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="card mb-4" id="bulkActions" style="display: none;">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="fw-medium" id="selectedCount">0</span> transaction(s) selected
                </div>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm w-auto" id="bulkStatus">
                        <option value="">Update Status</option>
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <button class="btn btn-sm btn-outline-danger" id="bulkDelete">
                        <i class="fas fa-trash me-1"></i>Delete
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" id="clearSelection">
                        <i class="fas fa-times me-1"></i>Clear
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card stat-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="form-check me-3" style="padding-top: 2px;">
                    <input class="form-check-input" type="checkbox" id="selectAll">
                </div>
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Transaction List
                    <small class="text-muted ms-2">({{ $transactions->total() }} records)</small>
                </h5>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.transactions.export.excel') }}?{{ http_build_query($filters) }}" 
                   class="btn btn-sm btn-outline-success">
                    <i class="fas fa-file-excel me-1"></i>Export
                </a>
                <a href="{{ route('admin.transactions.export.pdf') }}?{{ http_build_query($filters) }}" 
                   class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-file-pdf me-1"></i>PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            @if($transactions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAllHeader">
                                </div>
                            </th>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th class="text-end">Amount</th>
                            <th>Category</th>
                            <th>User</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input class="form-check-input transaction-checkbox" type="checkbox" value="{{ $transaction->id }}">
                                </div>
                            </td>
                            <td>{{ $transaction->date->format('d M, Y') }}</td>
                            <td>
                                <div class="d-flex align-items-start">
                                    <div class="grow">
                                        <div class="fw-medium">{{ $transaction->description }}</div>
                                        @if($transaction->reference_number)
                                            <small class="text-muted">Ref: {{ $transaction->reference_number }}</small>
                                        @endif
                                        @if($transaction->notes)
                                            <div class="small text-muted mt-1">
                                                <i class="fas fa-sticky-note me-1"></i>
                                                {{ Str::limit($transaction->notes, 50) }}
                                            </div>
                                        @endif
                                    </div>
                                    @if($transaction->attachment)
                                        <div class="ms-2">
                                            <i class="fas fa-paperclip text-muted" title="Has Attachment"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $transaction->type == 'income' ? 'success' : 'danger' }}">
                                    <i class="fas fa-arrow-{{ $transaction->type == 'income' ? 'down' : 'up' }} me-1"></i>
                                    {{ ucfirst($transaction->type) }}
                                </span>
                            </td>
                            <td class="text-end fw-bold {{ $transaction->type == 'income' ? 'text-success' : 'text-danger' }}">
                                ₹{{ number_format($transaction->amount, 2) }}
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $transaction->category->name ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($transaction->user->avatar ?? false)
                                        <img src="{{ Storage::url($transaction->user->avatar) }}" 
                                             class="rounded-circle me-2" 
                                             width="24" 
                                             height="24" 
                                             alt="{{ $transaction->user->name }}">
                                    @else
                                        <div class="avatar-circle-sm bg-primary me-2">
                                            <span class="avatar-text-sm">{{ substr($transaction->user->name ?? 'N/A', 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <span>{{ $transaction->user->name ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $transaction->status_color }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td>
                                <small>{{ ucwords(str_replace('_', ' ', $transaction->payment_method)) }}</small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.transactions.show', $transaction->id) }}" 
                                       class="btn btn-outline-primary" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.transactions.edit', $transaction->id) }}" 
                                       class="btn btn-outline-info" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" 
                                            title="Delete" 
                                            onclick="confirmDelete({{ $transaction->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        
                        <form id="delete-form-{{ $transaction->id }}" 
                              action="{{ route('admin.transactions.destroy', $transaction->id) }}" 
                              method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="mt-3">
                {{ $transactions->withQueryString()->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <div class="empty-state-icon">
                    <i class="fas fa-exchange-alt fa-4x text-gray-300 mb-3"></i>
                </div>
                <h5 class="text-muted mb-2">No transactions found</h5>
                <p class="text-muted">Try adjusting your filters or add a new transaction</p>
                <a href="{{ route('admin.transactions.create') }}" class="btn btn-primary mt-2">
                    <i class="fas fa-plus me-2"></i>Add First Transaction
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Bulk Delete Modal -->
<div class="modal fade" id="bulkDeleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Bulk Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <span id="deleteCount">0</span> selected transaction(s)?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    This action cannot be undone. All selected data will be permanently removed.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmBulkDelete">Delete Selected</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .badge {
        font-size: 0.75em;
        padding: 0.35em 0.65em;
    }
    
    .table td, .table th {
        vertical-align: middle;
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .avatar-circle-sm {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
    }
    
    .avatar-text-sm {
        font-size: 0.75rem;
    }
    
    .empty-state-icon {
        animation: fadeIn 0.5s ease-in;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    #bulkActions {
        animation: slideDown 0.3s ease-out;
    }
    
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .progress {
        border-radius: 3px;
    }
    
    .progress-bar {
        border-radius: 3px;
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const selectAllHeaderCheckbox = document.getElementById('selectAllHeader');
        const transactionCheckboxes = document.querySelectorAll('.transaction-checkbox');
        const bulkActions = document.getElementById('bulkActions');
        const selectedCount = document.getElementById('selectedCount');
        const bulkStatus = document.getElementById('bulkStatus');
        const bulkDeleteBtn = document.getElementById('bulkDelete');
        const clearSelectionBtn = document.getElementById('clearSelection');
        const bulkDeleteModal = new bootstrap.Modal(document.getElementById('bulkDeleteModal'));
        const deleteCount = document.getElementById('deleteCount');
        const confirmBulkDeleteBtn = document.getElementById('confirmBulkDelete');
        
        let selectedTransactions = [];
        
        // Function to update selected transactions array
        function updateSelectedTransactions() {
            selectedTransactions = [];
            transactionCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    selectedTransactions.push(checkbox.value);
                }
            });
            
            const count = selectedTransactions.length;
            selectedCount.textContent = count;
            deleteCount.textContent = count;
            
            // Show/hide bulk actions
            if (count > 0) {
                bulkActions.style.display = 'block';
                selectAllCheckbox.checked = count === transactionCheckboxes.length;
                selectAllHeaderCheckbox.checked = count === transactionCheckboxes.length;
            } else {
                bulkActions.style.display = 'none';
                selectAllCheckbox.checked = false;
                selectAllHeaderCheckbox.checked = false;
            }
        }
        
        // Select all checkboxes
        function selectAll(isChecked) {
            transactionCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            updateSelectedTransactions();
        }
        
        // Event listeners for select all checkboxes
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                selectAll(this.checked);
            });
        }
        
        if (selectAllHeaderCheckbox) {
            selectAllHeaderCheckbox.addEventListener('change', function() {
                selectAll(this.checked);
            });
        }
        
        // Event listeners for individual checkboxes
        transactionCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateSelectedTransactions);
        });
        
        // Clear selection
        if (clearSelectionBtn) {
            clearSelectionBtn.addEventListener('click', function() {
                selectAll(false);
            });
        }
        
        // Bulk status update
        if (bulkStatus) {
            bulkStatus.addEventListener('change', function() {
                if (this.value && selectedTransactions.length > 0) {
                    if (confirm(`Update status of ${selectedTransactions.length} transaction(s) to "${this.value}"?`)) {
                        fetch('{{ route("admin.transactions.bulk-update") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({
                                ids: selectedTransactions,
                                status: this.value
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            } else {
                                alert(data.message || 'Failed to update status');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred while updating status');
                        });
                    }
                    // Reset the select
                    this.value = '';
                }
            });
        }
        
        // Bulk delete
        if (bulkDeleteBtn) {
            bulkDeleteBtn.addEventListener('click', function() {
                if (selectedTransactions.length > 0) {
                    bulkDeleteModal.show();
                }
            });
        }
        
        // Confirm bulk delete
        if (confirmBulkDeleteBtn) {
            confirmBulkDeleteBtn.addEventListener('click', function() {
                fetch('{{ route("admin.transactions.bulk-delete") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        ids: selectedTransactions
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to delete transactions');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting transactions');
                })
                .finally(() => {
                    bulkDeleteModal.hide();
                });
            });
        }
        
        // Auto-submit filter form on select change
        document.querySelectorAll('#filterModal select, #filterModal input').forEach(element => {
            element.addEventListener('change', function() {
                if(this.closest('form').checkValidity()) {
                    this.closest('form').submit();
                }
            });
        });
        
        // Quick status update
        document.querySelectorAll('.status-update').forEach(select => {
            select.addEventListener('change', function() {
                const transactionId = this.dataset.id;
                const newStatus = this.value;
                
                fetch(`/admin/transactions/${transactionId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        location.reload();
                    }
                });
            });
        });
        
        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Initialize popovers
        const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
    });
    
    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this transaction?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+A to select all
        if (e.ctrlKey && e.key === 'a') {
            e.preventDefault();
            selectAll(true);
        }
        
        // Escape to clear selection
        if (e.key === 'Escape') {
            selectAll(false);
        }
    });
</script>
@endsection