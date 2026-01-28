@extends('admin.layout.app')

@section('page-title', 'Expense Details')
@section('page-subtitle', 'View expense information')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-12">
        <!-- Header Card -->
        <div class="stat-card mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">Expense Details</h4>
                    <p class="text-muted mb-0">Reference: {{ $expense->reference_no }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.expenses.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </a>
                    @if($expense->isPending())
                        @if(auth()->user()->hasRole('admin') || $expense->user_id == auth()->id())
                        <a href="{{ route('admin.expenses.edit', $expense->id) }}" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Status Badges -->
        <div class="stat-card mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex gap-2">
                    <span class="badge 
                        {{ $expense->status == 'pending' ? 'bg-warning' : 
                           ($expense->status == 'approved' ? 'bg-success' : 'bg-danger') }} fs-6">
                        <i class="fas 
                            {{ $expense->status == 'pending' ? 'fa-clock' : 
                               ($expense->status == 'approved' ? 'fa-check-circle' : 'fa-times-circle') }} me-1"></i>
                        {{ ucfirst($expense->status) }}
                    </span>
                    
                    @if($expense->is_reimbursable)
                    <span class="badge bg-info fs-6">
                        <i class="fas fa-hand-holding-usd me-1"></i>Reimbursable
                    </span>
                    @endif
                    
                    <span class="badge bg-secondary fs-6">
                        <i class="fas fa-{{ $expense->category->icon }} me-1"></i>{{ $expense->category->name }}
                    </span>
                </div>
                
                <div class="text-end">
                    <h3 class="text-primary mb-0">{{ $expense->currency }} {{ number_format($expense->amount, 2) }}</h3>
                    @if($expense->tax_amount > 0)
                    <small class="text-muted">Tax: {{ $expense->currency }} {{ number_format($expense->tax_amount, 2) }}</small>
                    @endif
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column - Details -->
            <div class="col-lg-8">
                <!-- Description Card -->
                <div class="stat-card mb-4">
                    <h6 class="mb-3">
                        <i class="fas fa-file-alt me-2"></i>Description
                    </h6>
                    <div class="border rounded p-3 bg-light">
                        {{ $expense->description }}
                    </div>
                </div>

                <!-- Details Grid -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="stat-card mb-4">
                            <h6 class="mb-3">
                                <i class="fas fa-calendar-day me-2"></i>Date & Time
                            </h6>
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label text-muted small">Expense Date</label>
                                    <div class="fw-medium">{{ $expense->date->format('d M Y') }}</div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label text-muted small">Submitted On</label>
                                    <div class="fw-medium">{{ $expense->created_at->format('d M Y') }}</div>
                                    <small class="text-muted">{{ $expense->created_at->format('h:i A') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="stat-card mb-4">
                            <h6 class="mb-3">
                                <i class="fas fa-credit-card me-2"></i>Payment Details
                            </h6>
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label text-muted small">Payment Method</label>
                                    <div class="fw-medium">
                                        @if($expense->payment_method)
                                            {{ ucfirst(str_replace('_', ' ', $expense->payment_method)) }}
                                        @else
                                            <span class="text-muted">Not specified</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label text-muted small">Currency</label>
                                    <div class="fw-medium">{{ $expense->currency }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($expense->location)
                    <div class="col-12">
                        <div class="stat-card mb-4">
                            <h6 class="mb-3">
                                <i class="fas fa-map-marker-alt me-2"></i>Location
                            </h6>
                            <div class="fw-medium">{{ $expense->location }}</div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Attachments -->
                @php
                    $attachments = $expense->attachments ? json_decode($expense->attachments, true) : [];
                @endphp
                @if(!empty($attachments))
                <div class="stat-card">
                    <h6 class="mb-3">
                        <i class="fas fa-paperclip me-2"></i>Attachments ({{ count($attachments) }})
                    </h6>
                    <div class="row g-3">
                        @foreach($attachments as $attachment)
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                @if(filter_var($attachment, FILTER_VALIDATE_URL))
                                <a href="{{ $attachment }}" target="_blank" class="d-flex align-items-center text-decoration-none">
                                    <i class="fas fa-file-alt fa-2x text-primary me-3"></i>
                                    <div>
                                        <div class="fw-medium">Attachment {{ $loop->iteration }}</div>
                                        <small class="text-muted">Click to view</small>
                                    </div>
                                    <i class="fas fa-external-link-alt ms-auto text-muted"></i>
                                </a>
                                @else
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-file-alt fa-2x text-secondary me-3"></i>
                                    <div>
                                        <div class="fw-medium">Attachment {{ $loop->iteration }}</div>
                                        <small class="text-muted">{{ $attachment }}</small>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column - User & Actions -->
            <div class="col-lg-4">
                <!-- Submitted By Card -->
                <div class="stat-card mb-4">
                    <h6 class="mb-3">
                        <i class="fas fa-user me-2"></i>Submitted By
                    </h6>
                    <div class="text-center">
                        <div class="avatar avatar-lg mb-3 mx-auto">
                            <div class="avatar-initial rounded-circle bg-primary text-white fs-4">
                                {{ substr($expense->user->name, 0, 1) }}
                            </div>
                        </div>
                        <h6 class="mb-1">{{ $expense->user->name }}</h6>
                        <p class="text-muted small mb-2">{{ $expense->user->email }}</p>
                        <small class="text-muted">
                            Submitted on {{ $expense->created_at->format('d M Y') }}
                        </small>
                    </div>
                </div>

                <!-- Approval Status Card -->
                <div class="stat-card mb-4">
                    <h6 class="mb-3">
                        <i class="fas fa-check-circle me-2"></i>Approval Status
                    </h6>
                    
                    @if($expense->isApproved())
                    <div class="text-center text-success mb-3">
                        <i class="fas fa-check-circle fa-4x"></i>
                        <h5 class="mt-3 mb-1">Approved</h5>
                        <p class="text-success mb-0">This expense has been approved</p>
                    </div>
                    <div class="mt-4">
                        <div class="row">
                            <div class="col-6">
                                <label class="form-label text-muted small">Approved By</label>
                                <div class="fw-medium">{{ $expense->approver->name ?? 'N/A' }}</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label text-muted small">Approved On</label>
                                <div class="fw-medium">{{ $expense->approved_at->format('d M Y') }}</div>
                                <small class="text-muted">{{ $expense->approved_at->format('h:i A') }}</small>
                            </div>
                        </div>
                    </div>
                    
                    @elseif($expense->isRejected())
                    <div class="text-center text-danger mb-3">
                        <i class="fas fa-times-circle fa-4x"></i>
                        <h5 class="mt-3 mb-1">Rejected</h5>
                        <p class="text-danger mb-0">This expense has been rejected</p>
                    </div>
                    
                    @if($expense->rejection_reason)
                    <div class="mt-4">
                        <label class="form-label text-muted small">Reason for Rejection</label>
                        <div class="border rounded p-3 bg-light">
                            {{ $expense->rejection_reason }}
                        </div>
                    </div>
                    @endif
                    
                    @else
                    <div class="text-center text-warning mb-3">
                        <i class="fas fa-clock fa-4x"></i>
                        <h5 class="mt-3 mb-1">Pending Approval</h5>
                        <p class="text-warning mb-0">Waiting for admin approval</p>
                    </div>
                    
                    @if(auth()->user()->hasRole('admin'))
                    <div class="d-grid gap-2 mt-4">
                        <button class="btn btn-success approve-expense" data-id="{{ $expense->id }}">
                            <i class="fas fa-check me-2"></i>Approve Expense
                        </button>
                        <button class="btn btn-danger reject-expense" 
                                data-id="{{ $expense->id }}" 
                                data-name="{{ $expense->description }}">
                            <i class="fas fa-times me-2"></i>Reject Expense
                        </button>
                    </div>
                    @else
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-info-circle me-2"></i>
                        Your expense is pending review by the administrator.
                    </div>
                    @endif
                    @endif
                </div>

                <!-- Quick Actions Card -->
                @if($expense->isPending())
                <div class="stat-card">
                    <h6 class="mb-3">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h6>
                    <div class="d-grid gap-2">
                        @if(auth()->user()->hasRole('admin') || $expense->user_id == auth()->id())
                        <a href="{{ route('admin.expenses.edit', $expense->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-edit me-2"></i>Edit Expense
                        </a>
                        @endif
                        
                        @if($expense->user_id == auth()->id())
                        <button class="btn btn-outline-danger delete-expense" 
                                data-id="{{ $expense->id }}" 
                                data-name="{{ $expense->description }}">
                            <i class="fas fa-trash me-2"></i>Delete Expense
                        </button>
                        @endif
                        
                        <a href="{{ route('admin.expenses.create') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-plus me-2"></i>Create New Expense
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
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
                    <p>Are you sure you want to reject this expense?</p>
                    <div class="mb-3">
                        <label class="form-label">Reason for rejection <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="rejection_reason" rows="3" 
                                  placeholder="Please provide a reason for rejection..." required></textarea>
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

<div class="modal fade" id="deleteExpenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this expense?</p>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    // Approve Expense
    document.querySelectorAll('.approve-expense').forEach(button => {
        button.addEventListener('click', function() {
            const expenseId = this.dataset.id;
            
            if (confirm('Are you sure you want to approve this expense?')) {
                showLoading();
                fetch(`/admin/expenses/${expenseId}/approve`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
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
                    hideLoading();
                    showToast('error', 'An error occurred. Please try again.');
                });
            }
        });
    });
    
    // Reject Expense
    document.querySelectorAll('.reject-expense').forEach(button => {
        button.addEventListener('click', function() {
            const expenseId = this.dataset.id;
            document.getElementById('reject_expense_id').value = expenseId;
            
            const modal = new bootstrap.Modal(document.getElementById('rejectExpenseModal'));
            modal.show();
        });
    });
    
    // Submit Reject Form
    document.getElementById('rejectExpenseForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const expenseId = formData.get('expense_id');
        
        showLoading();
        fetch(`/admin/expenses/${expenseId}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('rejectExpenseModal')).hide();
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
            hideLoading();
            showToast('error', 'An error occurred. Please try again.');
        });
    });
    
    // Delete Expense
    document.querySelectorAll('.delete-expense').forEach(button => {
        button.addEventListener('click', function() {
            const expenseId = this.dataset.id;
            const modal = new bootstrap.Modal(document.getElementById('deleteExpenseModal'));
            modal.show();
            
            document.getElementById('confirmDelete').onclick = function() {
                showLoading();
                fetch(`/admin/expenses/${expenseId}`, {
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
                    hideLoading();
                    if (data && data.success) {
                        bootstrap.Modal.getInstance(document.getElementById('deleteExpenseModal')).hide();
                        window.location.href = '{{ route("admin.expenses.index") }}';
                    }
                })
                .catch(error => {
                    hideLoading();
                    showToast('error', 'An error occurred. Please try again.');
                });
            };
        });
    });
    
    // Utility Functions
    function showToast(type, message) {
        const toastEl = document.getElementById(type + 'Toast');
        if (toastEl) {
            toastEl.querySelector('.toast-body').textContent = message;
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    }
    
    function showLoading() {
        const spinner = document.createElement('div');
        spinner.className = 'position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-25 z-index-9999';
        spinner.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
        spinner.id = 'loadingSpinner';
        document.body.appendChild(spinner);
    }
    
    function hideLoading() {
        const spinner = document.getElementById('loadingSpinner');
        if (spinner) spinner.remove();
    }
    
    // Auto-hide alerts
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});
</script>

<style>
.avatar-lg {
    width: 80px;
    height: 80px;
}

.avatar-initial {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}

.stat-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.badge.fs-6 {
    font-size: 0.9rem !important;
    padding: 6px 12px;
    border-radius: 6px;
}

.bg-warning {
    background-color: #f59e0b !important;
}

.bg-success {
    background-color: #10b981 !important;
}

.bg-danger {
    background-color: #ef4444 !important;
}

.bg-info {
    background-color: #06b6d4 !important;
}

.bg-secondary {
    background-color: #64748b !important;
}

.text-warning {
    color: #f59e0b !important;
}

.text-success {
    color: #10b981 !important;
}

.text-danger {
    color: #ef4444 !important;
}

.text-primary {
    color: #3b82f6 !important;
}

.z-index-9999 {
    z-index: 9999;
}
</style>
@endpush

@endsection