@extends('admin.layout.app')

@section('page-title', 'Add Transaction')
@section('page-subtitle', 'Create New Transaction')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-plus-circle text-primary mr-2"></i>Add Transaction
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.transactions.index') }}">Transactions</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add New</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>

    <div class="card stat-card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-file-invoice-dollar me-2"></i>Transaction Details</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.transactions.store') }}" method="POST" enctype="multipart/form-data" id="transactionForm">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Transaction Type</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="type" id="type_income" value="income" 
                                   {{ old('type', 'expense') == 'income' ? 'checked' : '' }}>
                            <label class="form-check-label text-success fw-medium" for="type_income">
                                <i class="fas fa-arrow-down me-1"></i>Income
                            </label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="type" id="type_expense" value="expense" 
                                   {{ old('type', 'expense') == 'expense' ? 'checked' : '' }}>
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
                               name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Amount (₹)</label>
                        <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                               name="amount" value="{{ old('amount') }}" step="0.01" min="0" placeholder="0.00" required>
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
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}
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
                               name="description" value="{{ old('description') }}" 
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
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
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
                                <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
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
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                            <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                            <option value="debit_card" {{ old('payment_method') == 'debit_card' ? 'selected' : '' }}>Debit Card</option>
                            <option value="digital_wallet" {{ old('payment_method') == 'digital_wallet' ? 'selected' : '' }}>Digital Wallet</option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Status</label>
                        <select class="form-control @error('status') is-invalid @enderror" name="status" required>
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Reference Number</label>
                        <input type="text" class="form-control @error('reference_number') is-invalid @enderror" 
                               name="reference_number" value="{{ old('reference_number') }}" 
                               placeholder="Optional reference number">
                        @error('reference_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Attachment</label>
                        <input type="file" class="form-control @error('attachment') is-invalid @enderror" 
                               name="attachment" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <small class="text-muted">Max: 5MB | Formats: PDF, JPG, PNG, DOC</small>
                        @error('attachment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  name="notes" rows="3" placeholder="Additional notes (optional)">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Save Transaction
                    </button>
                    <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-secondary ms-2">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                </div>
            </form>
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
                if (option.selected) {
                    categorySelect.value = '';
                }
            }
        });
    }
    
    // Filter categories based on selected type
    typeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            filterCategoriesByType(this.value);
        });
    });
    
    // Initial filter based on default selected type
    const selectedType = document.querySelector('input[name="type"]:checked')?.value;
    filterCategoriesByType(selectedType);
    
    // Form validation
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
.required:after {
    content: " *";
    color: #dc3545;
}
</style>
@endsection