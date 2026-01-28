@extends('admin.layout.app')

@section('page-title', 'All Expenses')
@section('page-subtitle', 'Expense Monitoring')

@section('content')

<div class="row mb-4">
    <div class="col-md-8">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">All Expenses</h4>
                    <p class="text-muted mb-0">Total {{ $expenses->total() }} expenses</p>
                </div>
                <div class="d-flex gap-2">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}">All Status</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}">Pending Only</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'approved']) }}">Approved Only</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'rejected']) }}">Rejected Only</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['is_reimbursable' => 'all']) }}">All Types</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['is_reimbursable' => 'yes']) }}">Reimbursable</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['is_reimbursable' => 'no']) }}">Non-Reimbursable</a></li>
                        </ul>
                    </div>
                    <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add New
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card">
            <div class="row g-2">
                <div class="col-3 text-center">
                    <div class="text-primary fw-bold fs-4">{{ $totalExpenses }}</div>
                    <div class="text-muted small">Total</div>
                </div>
                <div class="col-3 text-center">
                    <div class="text-warning fw-bold fs-4">{{ $pendingExpenses }}</div>
                    <div class="text-muted small">Pending</div>
                </div>
                <div class="col-3 text-center">
                    <div class="text-success fw-bold fs-4">{{ $approvedExpenses }}</div>
                    <div class="text-muted small">Approved</div>
                </div>
                <div class="col-3 text-center">
                    <div class="text-danger fw-bold fs-4">{{ $rejectedExpenses }}</div>
                    <div class="text-muted small">Rejected</div>
                </div>
            </div>
            <div class="mt-2 text-center">
                <small class="text-muted">Total Approved Amount: ₹ {{ number_format($totalAmount, 2) }}</small>
            </div>
        </div>
    </div>
</div>

<!-- Filters Card -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.expenses.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select class="form-select" name="category_id">
                    <option value="all" {{ request('category_id') == 'all' ? 'selected' : '' }}>All Categories</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-3">
                <label class="form-label">Payment Method</label>
                <select class="form-select" name="payment_method">
                    <option value="all" {{ request('payment_method') == 'all' ? 'selected' : '' }}>All Methods</option>
                    @foreach($paymentMethods as $key => $method)
                    <option value="{{ $key }}" {{ request('payment_method') == $key ? 'selected' : '' }}>
                        {{ $method }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-3">
                <label class="form-label">Date Range</label>
                <div class="input-group">
                    <input type="date" class="form-control" name="date_from" value="{{ request('date_from') }}">
                    <span class="input-group-text">to</span>
                    <input type="date" class="form-control" name="date_to" value="{{ request('date_to') }}">
                </div>
            </div>
            
            <div class="col-md-9">
                <label class="form-label">Search</label>
                <input type="text" class="form-control" name="search" value="{{ request('search') }}" 
                       placeholder="Search by description, reference, location...">
            </div>
            
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <!-- Expenses Table -->
        <div class="stat-card">
            @if($expenses->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">
    @if(auth()->check())
        <input type="checkbox" id="selectAll" class="form-check-input">
    @endif
</th>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expenses as $expense)
                        <tr>
                            <td>
    @if($expense->isPending())
        <input type="checkbox" class="form-check-input expense-checkbox" value="{{ $expense->id }}">
    @endif
</td>
                            <td>{{ $loop->iteration + ($expenses->currentPage() - 1) * $expenses->perPage() }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <div class="avatar-initial rounded-circle bg-primary text-white">
                                            {{ substr($expense->user->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fw-medium">{{ $expense->user->name }}</div>
                                        <small class="text-muted">{{ $expense->user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="category-icon me-2" style="background-color: {{ $expense->category->color }}20; color: {{ $expense->category->color }};">
                                        <i class="fas {{ $expense->category->icon }}"></i>
                                    </div>
                                    {{ $expense->category->name }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $expense->currency }} {{ number_format($expense->amount, 2) }}</div>
                                @if($expense->tax_amount > 0)
                                <small class="text-muted">Tax: {{ $expense->currency }} {{ number_format($expense->tax_amount, 2) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge 
                                    {{ $expense->status == 'pending' ? 'bg-warning' : 
                                       ($expense->status == 'approved' ? 'bg-success' : 'bg-danger') }}">
                                    {{ ucfirst($expense->status) }}
                                </span>
                                @if($expense->is_reimbursable)
                                <span class="badge bg-info mt-1">Reimbursable</span>
                                @endif
                            </td>
                            <td>
                                @if($expense->payment_method)
                                <span class="badge bg-light text-dark">
                                    {{ ucfirst(str_replace('_', ' ', $expense->payment_method)) }}
                                </span>
                                @else
                                <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                <div class="small">{{ $expense->date->format('d M Y') }}</div>
                                <div class="text-muted smaller">{{ $expense->created_at->format('h:i A') }}</div>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.expenses.show', $expense->id) }}" 
                                       class="btn btn-sm btn-outline-info" title="View">
                                        <i class="fas fa-eye"></i>
                                   @if($expense->isPending())
    <a href="{{ route('admin.expenses.edit', $expense->id) }}" 
       class="btn btn-sm btn-outline-primary" title="Edit">
        <i class="fas fa-edit"></i>
    </a>

                                    @endif
                                    @if($expense->isPending())
    <button class="btn btn-sm btn-outline-success approve-expense" 
            data-id="{{ $expense->id }}" title="Approve">
        <i class="fas fa-check"></i>
    </button>
    <button class="btn btn-sm btn-outline-danger reject-expense" 
            data-id="{{ $expense->id }}" 
            data-name="{{ $expense->description }}" title="Reject">
        <i class="fas fa-times"></i>
    </button>
                                        
                                    @endif
                                    @if($expense->isPending())
    <button class="btn btn-sm btn-outline-danger delete-expense" 
            data-id="{{ $expense->id }}" 
            data-name="{{ $expense->description }}" title="Delete">
        <i class="fas fa-trash"></i>
    </button>
@endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
           <!-- Bulk Actions -->
<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-muted">
        Showing {{ $expenses->firstItem() }} to {{ $expenses->lastItem() }} of {{ $expenses->total() }} entries
    </div>
    <div class="d-flex gap-2">
        <select class="form-select form-select-sm bulk-action-select" style="width: 150px;">
            <option value="">Bulk Action</option>
            <option value="approve">Approve Selected</option>
            <option value="reject">Reject Selected</option>
            <option value="delete">Delete Selected</option>
        </select>
        <button class="btn btn-sm btn-primary bulk-action-btn" disabled>
            Apply
        </button>
    </div>
</div>
            
            <!-- Pagination -->
            @if($expenses->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $expenses->links() }}
            </div>
            @endif
            
            @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="fas fa-file-invoice-dollar fa-3x text-muted"></i>
                </div>
                <h5 class="text-muted">No expenses found</h5>
                <p class="text-muted">Start by adding your first expense</p>
                <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add First Expense
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Expense Modal -->
<div class="modal fade" id="rejectExpenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectExpenseForm">
                @csrf
                <input type="hidden" name="expense_id" id="reject_expense_id">
                <div class="modal-body">
                    <p>Are you sure you want to reject expense: <strong id="expense_name"></strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">Reason for rejection <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="rejection_reason" rows="3" 
                                  placeholder="Please provide a reason for rejection..." required></textarea>
                        <div class="invalid-feedback" id="rejectReasonError"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Expense Modal -->
<div class="modal fade" id="deleteExpenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete expense: <strong id="delete_expense_name"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete Expense</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <div id="errorToast" class="toast align-items-center text-white bg-danger border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<style>
    .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        border: 1px solid #e5e7eb;
    }
    
    .table th {
        font-weight: 600;
        color: #64748b;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 15px;
    }
    
    .table td {
        border-color: #f1f5f9;
        vertical-align: middle;
        padding: 15px;
    }
    
    .avatar {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .avatar-initial {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }
    
    .category-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }
    
    .smaller {
        font-size: 0.8rem;
    }
    
    .btn-group .btn {
        padding: 5px 8px;
        border-radius: 6px;
        margin-right: 2px;
    }
    
    .badge {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 4px 8px;
    }
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    // Select All Checkbox
    const selectAll = document.getElementById('selectAll');
    const expenseCheckboxes = document.querySelectorAll('.expense-checkbox');
    const bulkActionBtn = document.querySelector('.bulk-action-btn');
    const bulkActionSelect = document.querySelector('.bulk-action-select');
    
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            const isChecked = this.checked;
            expenseCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            updateBulkActionBtn();
        });
    }
    
    expenseCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActionBtn);
    });
    
    function updateBulkActionBtn() {
        const checkedCount = document.querySelectorAll('.expense-checkbox:checked').length;
        if (bulkActionBtn) {
            bulkActionBtn.disabled = checkedCount === 0 || !bulkActionSelect.value;
            bulkActionBtn.textContent = checkedCount > 0 ? `Apply (${checkedCount})` : 'Apply';
        }
    }
    
    if (bulkActionSelect) {
        bulkActionSelect.addEventListener('change', updateBulkActionBtn);
    }
    
    // Bulk Action
    if (bulkActionBtn) {
        bulkActionBtn.addEventListener('click', function() {
            const action = bulkActionSelect.value;
            const selectedIds = Array.from(document.querySelectorAll('.expense-checkbox:checked'))
                .map(checkbox => checkbox.value);
            
            if (!action || selectedIds.length === 0) {
                showToast('error', 'Please select an action and at least one expense.');
                return;
            }
            
            if (action === 'reject') {
                showToast('error', 'For bulk rejection, please reject expenses individually.');
                return;
            }
            
            if (action === 'delete' && !confirm(`Are you sure you want to delete ${selectedIds.length} expense(s)?`)) {
                return;
            }
            
            if (action === 'approve' && !confirm(`Are you sure you want to approve ${selectedIds.length} expense(s)?`)) {
                return;
            }
            
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/expenses/bulk-action';
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken;
            form.appendChild(csrfInput);
            
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = action;
            form.appendChild(actionInput);
            
            selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                form.appendChild(input);
            });
            
            document.body.appendChild(form);
            form.submit();
        });
    }
    
    // Approve Expense
    document.querySelectorAll('.approve-expense').forEach(button => {
        button.addEventListener('click', function() {
            const expenseId = this.dataset.id;
            
            if (confirm('Are you sure you want to approve this expense?')) {
                fetch(`/admin/expenses/${expenseId}/approve`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('success', data.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        showToast('error', data.message);
                    }
                })
                .catch(error => {
                    showToast('error', 'An error occurred. Please try again.');
                });
            }
        });
    });
    
    // Reject Expense
    document.querySelectorAll('.reject-expense').forEach(button => {
        button.addEventListener('click', function() {
            const expenseId = this.dataset.id;
            const expenseName = this.dataset.name;
            
            document.getElementById('reject_expense_id').value = expenseId;
            document.getElementById('expense_name').textContent = expenseName;
            
            const modal = new bootstrap.Modal(document.getElementById('rejectExpenseModal'));
            modal.show();
        });
    });
    
    // Submit Reject Form
    document.getElementById('rejectExpenseForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const expenseId = formData.get('expense_id');
        
        fetch(`/admin/expenses/${expenseId}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('success', data.message);
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                if (data.errors) {
                    showToast('error', Object.values(data.errors).join(' '));
                } else {
                    showToast('error', data.message);
                }
            }
        })
        .catch(error => {
            showToast('error', 'An error occurred. Please try again.');
        });
    });
    
    // Delete Expense
    document.querySelectorAll('.delete-expense').forEach(button => {
        button.addEventListener('click', function() {
            const expenseId = this.dataset.id;
            const expenseName = this.dataset.name;
            
            document.getElementById('delete_expense_name').textContent = expenseName;
            
            const modal = new bootstrap.Modal(document.getElementById('deleteExpenseModal'));
            modal.show();
            
            document.getElementById('confirmDelete').onclick = function() {
                const deleteUrl = `/admin/expenses/${expenseId}`;
                
                fetch(deleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                    },
                })
                .then(response => {
                    if (response.redirected) {
                        window.location.href = response.url;
                    } else {
                        return response.json();
                    }
                })
                .then(data => {
                    if (data && data.success) {
                        window.location.href = '{{ route("admin.expenses.index") }}';
                    }
                })
                .catch(error => {
                    showToast('error', 'An error occurred. Please try again.');
                });
            };
        });
    });
    
    // Reset Filters
    const resetFilters = () => {
        window.location.href = '{{ route("admin.expenses.index") }}';
    };
    
    // Export to Excel
    const exportToExcel = () => {
        let params = new URLSearchParams(window.location.search);
        params.append('export', 'excel');
        window.location.href = '{{ route("admin.expenses.index") }}?' + params.toString();
    };
    
    // Toast function
    function showToast(type, message) {
        const toastEl = type === 'success' 
            ? document.getElementById('successToast') 
            : document.getElementById('errorToast');
            
        toastEl.querySelector('.toast-body').textContent = message;
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    }
    
    // Clear form validation on modal hide
    const rejectModal = document.getElementById('rejectExpenseModal');
    if (rejectModal) {
        rejectModal.addEventListener('hidden.bs.modal', function() {
            const textarea = this.querySelector('textarea[name="rejection_reason"]');
            textarea.classList.remove('is-invalid');
        });
    }
});
</script>
@endpush

@endsection