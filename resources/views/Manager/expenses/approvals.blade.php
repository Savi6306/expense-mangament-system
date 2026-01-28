@extends('manager.layout.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="row mb-4">
        <div class="col">
            <h4 class="fw-bold mb-2">Expense Approvals</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('manager.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Expense Approvals</li>
                </ol>
            </nav>
        </div>
        <div class="col-auto">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-warning">
                    <i class="fas fa-clock me-1"></i>
                    {{ $expenses->total() }} Pending
                </span>
                
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary bg-opacity-10 border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Pending</h6>
                            <h4 class="mb-0">{{ $expenses->total() }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title rounded-circle bg-primary">
                                <i class="fas fa-clock text-white"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success bg-opacity-10 border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">This Month</h6>
                            <h4 class="mb-0">{{ $monthlyPending ?? 0 }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title rounded-circle bg-success">
                                <i class="fas fa-calendar-alt text-white"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Approval Table --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white border-bottom-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Pending Approval Requests</h5>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Expense Date</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th class="text-center" width="180">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                            <tr>
                                <td>{{ $loop->iteration + ($expenses->currentPage() - 1) * $expenses->perPage() }}</td>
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
                                    <span class="badge bg-info bg-opacity-10 text-info">
                                        <i class="fas fa-tag me-1"></i>
                                        {{ $expense->category->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <h6 class="mb-0 text-primary">
                                        ₹{{ number_format($expense->amount, 2) }}
                                    </h6>
                                </td>
                                <td>
                                    <i class="fas fa-calendar-alt me-2 text-muted"></i>
                                    {{ \Carbon\Carbon::parse($expense->expense_date)->format('M d, Y') }}
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $expense->created_at->diffForHumans() }}
                                    </small>
                                </td>
                                <td>
                                    @if($expense->status === 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($expense->status === 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($expense->status === 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        {{-- View Button --}}
                                        <button type="button" 
                                                class="btn btn-sm btn-light border"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#viewModal{{ $expense->id }}"
                                                title="View Details">
                                            <i class="fas fa-eye text-primary"></i>
                                        </button>
                                        
                                        {{-- Approve Button --}}
                                        <form action="{{ route('manager.expenses.approve', $expense->id) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-sm btn-success"
                                                    title="Approve"
                                                    onclick="return confirm('Are you sure you want to approve this expense?')">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        
                                        {{-- Reject Button --}}
                                        <button type="button"
                                                class="btn btn-sm btn-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#rejectModal{{ $expense->id }}"
                                                title="Reject">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- View Modal --}}
                            <div class="modal fade" id="viewModal{{ $expense->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title">
                                                <i class="fas fa-file-invoice-dollar me-2"></i>
                                                Expense Details
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <h6 class="text-muted mb-2">Employee Information</h6>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-lg me-3">
                                                            <div class="avatar-title bg-light rounded-circle">
                                                                <i class="fas fa-user fa-xl text-primary"></i>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <h5 class="mb-1">{{ $expense->user->name ?? 'N/A' }}</h5>
                                                            <p class="text-muted mb-1">{{ $expense->user->email ?? '' }}</p>
                                                            <p class="text-muted mb-0">
                                                                <i class="fas fa-id-badge me-1"></i>
                                                                {{ $expense->user->employee_id ?? 'N/A' }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <h6 class="text-muted mb-2">Expense Information</h6>
                                                    <div class="border rounded p-3">
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="text-muted">Amount:</span>
                                                            <strong class="text-primary">₹{{ number_format($expense->amount, 2) }}</strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="text-muted">Category:</span>
                                                            <strong>{{ $expense->category->name ?? 'N/A' }}</strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <span class="text-muted">Date:</span>
                                                            <strong>{{ \Carbon\Carbon::parse($expense->expense_date)->format('M d, Y') }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            @if($expense->description)
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <h6 class="text-muted mb-2">Description</h6>
                                                    <div class="border rounded p-3 bg-light">
                                                        {{ $expense->description }}
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            
                                            @if($expense->attachment_path)
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <h6 class="text-muted mb-2">Attachment</h6>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="border rounded p-3 bg-light">
                                                            <i class="fas fa-paperclip fa-2x text-muted"></i>
                                                        </div>
                                                        <div>
                                                            <a href="{{ Storage::url($expense->attachment_path) }}" 
                                                               target="_blank" 
                                                               class="btn btn-outline-primary btn-sm">
                                                                <i class="fas fa-download me-1"></i> Download Attachment
                                                            </a>
                                                            <p class="text-muted mt-1 mb-0">Click to view/download</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Reject Modal --}}
                            <div class="modal fade" id="rejectModal{{ $expense->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('manager.expenses.reject', $expense->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-times-circle me-2"></i>
                                                    Reject Expense
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-warning mb-4">
                                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                                    <strong>Warning:</strong> This action cannot be undone. Please provide a valid reason for rejection.
                                                </div>
                                                
                                                <div class="mb-4">
                                                    <h6 class="mb-3">Expense Details</h6>
                                                    <div class="border rounded p-3">
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="text-muted">Employee:</span>
                                                            <strong>{{ $expense->user->name ?? 'N/A' }}</strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="text-muted">Amount:</span>
                                                            <strong class="text-primary">₹{{ number_format($expense->amount, 2) }}</strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <span class="text-muted">Date:</span>
                                                            <strong>{{ \Carbon\Carbon::parse($expense->expense_date)->format('M d, Y') }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="rejection_reason{{ $expense->id }}" class="form-label fw-bold">
                                                        <i class="fas fa-comment-dots me-1"></i>
                                                        Reason for Rejection <span class="text-danger">*</span>
                                                    </label>
                                                    <textarea class="form-control" 
                                                              id="rejection_reason{{ $expense->id }}" 
                                                              name="rejection_reason" 
                                                              rows="4" 
                                                              placeholder="Please provide a clear reason for rejecting this expense..."
                                                              required></textarea>
                                                    <div class="form-text">
                                                        Minimum 10 characters required. Be specific about the reason.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    <i class="fas fa-times me-1"></i> Cancel
                                                </button>
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fas fa-ban me-1"></i> Confirm Rejection
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="py-5">
                                        <div class="avatar-lg mx-auto">
                                            <div class="avatar-title bg-light rounded-circle">
                                                <i class="fas fa-check-circle fa-2x text-success"></i>
                                            </div>
                                        </div>
                                        <h5 class="mt-3">All Caught Up!</h5>
                                        <p class="text-muted">No pending expense approvals at the moment.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($expenses->hasPages())
        <div class="card-footer bg-white border-top-0 pt-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $expenses->firstItem() }} to {{ $expenses->lastItem() }} of {{ $expenses->total() }} entries
                </div>
                {{ $expenses->links() }}
            </div>
        </div>
        @endif
    </div>

</div>

{{-- Filter Modal --}}
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="GET" action="{{ route('manager.expenses.approvals') }}">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="fas fa-filter me-2"></i>
                        Filter Expenses
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Category</label>
                            <select class="form-select" name="category">
                                <option value="">All Categories</option>
                                @foreach($categories ?? [] as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Employee</label>
                            <select class="form-select" name="employee">
                                <option value="">All Employees</option>
                                @foreach($employees ?? [] as $employee)
                                    <option value="{{ $employee->id }}" {{ request('employee') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">From Date</label>
                            <input type="date" class="form-control" name="from_date" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">To Date</label>
                            <input type="date" class="form-control" name="to_date" value="{{ request('to_date') }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    @if(request()->hasAny(['category', 'employee', 'from_date', 'to_date']))
                        <a href="{{ route('manager.expenses.approvals') }}" class="btn btn-outline-danger">
                            <i class="fas fa-times-circle me-1"></i> Clear Filters
                        </a>
                    @endif
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check me-1"></i> Apply Filters
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    /* Custom styling for action buttons */
    .btn-group-vertical .btn {
        border-radius: 0.375rem !important;
        margin-bottom: 0.25rem;
    }
    
    .btn-group-vertical .btn:last-child {
        margin-bottom: 0;
    }
    
    /* Hover effects for action buttons */
    .btn-light:hover {
        background-color: #f8f9fa;
        border-color: #dee2e6;
    }
    
    .btn-success:hover {
        background-color: #198754;
        border-color: #198754;
    }
    
    .btn-danger:hover {
        background-color: #dc3545;
        border-color: #dc3545;
    }
    
    /* Modal styling */
    .modal-header.bg-light {
        background-color: #f8f9fa !important;
    }
    
    .modal-header.bg-danger {
        background-color: #dc3545 !important;
    }
    
    /* Table row hover */
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto-close alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Tooltip initialization
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush