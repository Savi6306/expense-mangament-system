@extends('admin.layout.app')

@section('page-title', 'Edit Transaction')
@section('page-subtitle', 'Update Transaction Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit text-primary mr-2"></i>Edit Transaction
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.transactions.index') }}">Transactions</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit #{{ $transaction->id }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card stat-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Transaction Details</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.transactions.update', $transaction->id) }}" method="POST" enctype="multipart/form-data" id="transactionForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Transaction Type</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" id="type_income" value="income" 
                                           {{ old('type', $transaction->type) == 'income' ? 'checked' : '' }}>
                                    <label class="form-check-label text-success fw-medium" for="type_income">
                                        <i class="fas fa-arrow-down me-1"></i>Income
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" id="type_expense" value="expense" 
                                           {{ old('type', $transaction->type) == 'expense' ? 'checked' : '' }}>
                                    <label class="form-check-label text-danger fw-medium" for="type_expense">
                                        <i class="fas fa-arrow-up me-1"></i>Expense
                                    </label>
                                </div>
                                @error('type')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Date</label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                       name="date" value="{{ old('date', $transaction->date->format('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Amount (₹)</label>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                       name="amount" value="{{ old('amount', $transaction->amount) }}" step="0.01" min="0" placeholder="0.00" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Category</label>
                                <select class="form-control @error('category_id') is-invalid @enderror" name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ old('category_id', $transaction->category_id) == $category->id ? 'selected' : '' }}
                                                data-type="{{ $category->type }}">
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label required">Description</label>
                                <input type="text" class="form-control @error('description') is-invalid @enderror" 
                                       name="description" value="{{ old('description', $transaction->description) }}" 
                                       placeholder="Enter transaction description" required>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label required">User</label>
                                <select class="form-control @error('user_id') is-invalid @enderror" name="user_id" required>
                                    <option value="">Select User</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $transaction->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department</label>
                                <select class="form-control @error('department_id') is-invalid @enderror" name="department_id">
                                    <option value="">Select Department (Optional)</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" {{ old('department_id', $transaction->department_id) == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Payment Method</label>
                                <select class="form-control @error('payment_method') is-invalid @enderror" name="payment_method" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="cash" {{ old('payment_method', $transaction->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="bank_transfer" {{ old('payment_method', $transaction->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="cheque" {{ old('payment_method', $transaction->payment_method) == 'cheque' ? 'selected' : '' }}>Cheque</option>
                                    <option value="credit_card" {{ old('payment_method', $transaction->payment_method) == 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                                    <option value="debit_card" {{ old('payment_method', $transaction->payment_method) == 'debit_card' ? 'selected' : '' }}>Debit Card</option>
                                    <option value="digital_wallet" {{ old('payment_method', $transaction->payment_method) == 'digital_wallet' ? 'selected' : '' }}>Digital Wallet</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Status</label>
                                <select class="form-control @error('status') is-invalid @enderror" name="status" required>
                                    <option value="pending" {{ old('status', $transaction->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="completed" {{ old('status', $transaction->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('status', $transaction->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Reference Number</label>
                                <input type="text" class="form-control @error('reference_number') is-invalid @enderror" 
                                       name="reference_number" value="{{ old('reference_number', $transaction->reference_number) }}" 
                                       placeholder="Optional reference number">
                                @error('reference_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Attachment</label>
                                <input type="file" class="form-control @error('attachment') is-invalid @enderror" 
                                       name="attachment" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                @if($transaction->attachment)
                                    <div class="mt-2">
                                        <small class="text-muted">Current: </small>
                                        <a href="{{ Storage::url($transaction->attachment) }}" target="_blank" class="small">
                                            <i class="fas fa-paperclip me-1"></i>View Attachment
                                        </a>
                                    </div>
                                @endif
                                <small class="text-muted">Max: 5MB | Formats: PDF, JPG, PNG, DOC</small>
                                @error('attachment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          name="notes" rows="3" placeholder="Additional notes (optional)">{{ old('notes', $transaction->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Update Transaction
                            </button>
                            <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-secondary ms-2">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="button" class="btn btn-outline-danger ms-2" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="fas fa-trash mr-2"></i>Delete
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Transaction Summary Card -->
            <div class="card stat-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Transaction Info</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Transaction ID</small>
                        <div class="fw-medium">#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">Created On</small>
                        <div class="fw-medium">{{ $transaction->created_at->format('d M, Y h:i A') }}</div>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">Last Updated</small>
                        <div class="fw-medium">{{ $transaction->updated_at->format('d M, Y h:i A') }}</div>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">Created By</small>
                        <div class="fw-medium">{{ $transaction->creator->name ?? 'System' }}</div>
                    </div>
                    
                    @if($transaction->attachment)
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Attachments</small>
                        <a href="{{ Storage::url($transaction->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-download me-1"></i>Download Attachment
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card stat-card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Activity</h5>
                </div>
                <div class="card-body">
                    @if($transaction->audits->count() > 0)
                        <div class="timeline">
                            @foreach($transaction->audits->take(5) as $audit)
                            <div class="timeline-item mb-3">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <small class="text-muted">{{ $audit->created_at->format('d M, Y h:i A') }}</small>
                                    <div class="small">{{ $audit->description }}</div>
                                    <small class="text-muted">By: {{ $audit->user->name ?? 'System' }}</small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-clock fa-2x mb-2"></i>
                            <p class="mb-0">No activity recorded</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this transaction?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    This action cannot be undone. All related data will be permanently removed.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.transactions.destroy', $transaction->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Transaction</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeRadios = document.querySelectorAll('input[name="type"]');
    const categorySelect = document.querySelector('select[name="category_id"]');
    
    function filterCategoriesByType(type) {
        const categories = categorySelect.querySelectorAll('option');
        categories.forEach(option => {
            if (option.value === '') return;
            
            if (!type || option.dataset.type === type) {
                option.style.display = '';
            } else {
                option.style.display = 'none';
                if (option.selected && option.dataset.type !== type) {
                    categorySelect.value = '';
                }
            }
        });
    }
    
    typeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            filterCategoriesByType(this.value);
        });
    });
    
    const selectedType = document.querySelector('input[name="type"]:checked')?.value;
    filterCategoriesByType(selectedType);
    
    const form = document.getElementById('transactionForm');
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
</script>
@endsection

@section('styles')
<style>
.timeline {
    position: relative;
    padding-left: 20px;
}

.timeline-item {
    position: relative;
}

.timeline-marker {
    position: absolute;
    left: -20px;
    top: 5px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #6c757d;
}

.timeline-content {
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}
</style>
@endsection