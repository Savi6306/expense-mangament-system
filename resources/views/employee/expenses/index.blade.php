@extends('employee.layout.app')

@section('title', 'My Expenses - Expense Management')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-2">My Expenses</h1>
            <p class="text-muted mb-0">Track and manage all your expense submissions</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('employee.expenses.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle me-2"></i> Add New Expense
            </a>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-start border-primary border-3">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-muted small">Total Expenses</div>
                            <div class="h4 mb-0">{{ $stats['total'] ?? 0 }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-receipt fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-start border-warning border-3">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-muted small">Pending</div>
                            <div class="h4 mb-0">{{ $stats['pending'] ?? 0 }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-start border-success border-3">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-muted small">Approved</div>
                            <div class="h4 mb-0">{{ $stats['approved'] ?? 0 }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-start border-info border-3">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-muted small">Total Amount</div>
                            <div class="h4 mb-0">₹{{ number_format($stats['total_amount'] ?? 0, 2) }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-money-bill-wave fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filters
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('employee.expenses.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search by description..." value="{{ request('search') }}">
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>Income</option>
                        <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Expense</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->CategoryID ?? $category->id }}" 
                                    {{ request('category') == ($category->CategoryID ?? $category->id) ? 'selected' : '' }}>
                                {{ $category->CategoryName ?? $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Date Range</label>
                    <div class="input-group">
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" placeholder="From">
                        <span class="input-group-text">to</span>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" placeholder="To">
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-2"></i> Apply Filters
                        </button>
                        <a href="{{ route('employee.expenses.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i> Clear Filters
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Expenses List -->
    @if($expenses->isEmpty())
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fas fa-receipt fa-3x text-muted"></i>
            </div>
            <h5 class="text-muted">No expenses found</h5>
            <p class="text-muted">
                @if(request()->hasAny(['search', 'status', 'type', 'category', 'start_date', 'end_date']))
                    Try adjusting your filters
                @else
                    You haven't submitted any expenses yet.
                @endif
            </p>
            <a href="{{ route('employee.expenses.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle me-2"></i> Add Your First Expense
            </a>
        </div>
    @else
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Expenses List
                    <small class="text-muted">({{ $expenses->total() }} total)</small>
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Reference</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expenses as $expense)
                            <tr>
                                <td>
                                    {{ $expense->date ? $expense->date->format('d M, Y') : 'N/A' }}
                                </td>
                                <td>
                                    <small class="text-muted">{{ $expense->reference_no }}</small>
                                </td>
                                <td>
                                    {{ Str::limit($expense->description, 50) }}
                                    @if($expense->location)
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-location-dot me-1"></i> {{ $expense->location }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($expense->category)
                                        <span class="badge bg-light text-dark">
                                            {{ $expense->category->CategoryName ?? $expense->category->name }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">Uncategorized</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-bold {{ $expense->type == 'income' ? 'text-success' : 'text-danger' }}">
                                        ₹{{ number_format($expense->amount, 2) }}
                                    </span>
                                </td>
                                <td>
                                    @if($expense->type == 'income')
                                        <span class="badge bg-success">Income</span>
                                    @else
                                        <span class="badge bg-danger">Expense</span>
                                    @endif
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
                                    @else
                                        <span class="badge bg-secondary">{{ $expense->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('employee.expenses.show', $expense) }}" 
                                           class="btn btn-outline-primary" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @if($expense->status == 'pending')
                                            <a href="{{ route('employee.expenses.edit', $expense) }}" 
                                               class="btn btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <button type="button" 
                                                    class="btn btn-outline-danger" 
                                                    title="Delete"
                                                    onclick="confirmDelete({{ $expense->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            
                                            <form id="delete-form-{{ $expense->id }}" 
                                                  action="{{ route('employee.expenses.destroy', $expense) }}" 
                                                  method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($expenses->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $expenses->firstItem() }} to {{ $expenses->lastItem() }} of {{ $expenses->total() }} entries
                    </div>
                    <nav>
                        {{ $expenses->withQueryString()->links() }}
                    </nav>
                </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(expenseId) {
    if (confirm('Are you sure you want to delete this expense? This action cannot be undone.')) {
        document.getElementById('delete-form-' + expenseId).submit();
    }
}
</script>
@endpush

@push('styles')
<style>
.card {
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.badge {
    font-size: 0.75rem;
    font-weight: 500;
}
.table th {
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #6c757d;
}
.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
}
</style>
@endpush