@extends('admin.layout.app')

@section('page-title', 'Add New Expense')
@section('page-subtitle', 'Record your expense')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Add New Expense</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.expenses.store') }}" id="expenseForm">
                    @csrf
                    
                    <div class="row">
                        <!-- Category -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Category</label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ $currencies['INR'] ?? '₹' }}</span>
                                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" 
                                       step="0.01" min="0.01" placeholder="0.00" value="{{ old('amount') }}" required>
                            </div>
                            @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tax Amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tax Amount (Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ $currencies['INR'] ?? '₹' }}</span>
                                <input type="number" name="tax_amount" class="form-control @error('tax_amount') is-invalid @enderror" 
                                       step="0.01" min="0" placeholder="0.00" value="{{ old('tax_amount') }}">
                            </div>
                            @error('tax_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Currency -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Currency</label>
                            <select name="currency" class="form-select @error('currency') is-invalid @enderror">
                                @foreach($currencies as $code => $symbol)
                                <option value="{{ $code }}" {{ old('currency', 'INR') == $code ? 'selected' : '' }}>
                                    {{ $code }} ({{ $symbol }})
                                </option>
                                @endforeach
                            </select>
                            @error('currency')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label class="form-label required">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                      rows="3" placeholder="Enter expense details..." required>{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Date -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Date</label>
                            <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" 
                                   value="{{ old('date', date('Y-m-d')) }}" required>
                            @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Payment Method -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror">
                                <option value="">Select Method</option>
                                @foreach($paymentMethods as $key => $method)
                                <option value="{{ $key }}" {{ old('payment_method') == $key ? 'selected' : '' }}>
                                    {{ $method }}
                                </option>
                                @endforeach
                            </select>
                            @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Location -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Location (Optional)</label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" 
                                   placeholder="e.g., Restaurant, Office" value="{{ old('location') }}">
                            @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Is Reimbursable -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Expense Type</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_reimbursable" value="1" 
                                       id="is_reimbursable" {{ old('is_reimbursable') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_reimbursable">
                                    This expense is reimbursable
                                </label>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.expenses.index') }}" class="btn btn-light">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-2"></i>Submit Expense
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('expenseForm').addEventListener('submit', function(e) {
    const amount = document.querySelector('input[name="amount"]');
    if (parseFloat(amount.value) <= 0) {
        e.preventDefault();
        amount.classList.add('is-invalid');
        amount.nextElementSibling.innerHTML = 'Amount must be greater than 0';
        return false;
    }
    return true;
});
</script>
@endsection