@extends('admin.layout.app')

@section('page-title', 'Edit Expense')
@section('page-subtitle', 'Update expense details')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1">Edit Expense</h4>
                    <p class="text-muted mb-0">Update expense details</p>
                </div>
                <a href="{{ route('admin.expenses.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>

            <form method="POST" action="{{ route('admin.expenses.update', $expense->id) }}" enctype="multipart/form-data" id="expenseForm">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Category -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Category</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $expense->category_id) == $category->id ? 'selected' : '' }}>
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
                            <span class="input-group-text">{{ $currencies[$expense->currency] ?? $expense->currency }}</span>
                            <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" 
                                   step="0.01" min="0.01" value="{{ old('amount', $expense->amount) }}" required>
                        </div>
                        @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tax Amount -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tax Amount (Optional)</label>
                        <div class="input-group">
                            <span class="input-group-text">{{ $currencies[$expense->currency] ?? $expense->currency }}</span>
                            <input type="number" name="tax_amount" class="form-control @error('tax_amount') is-invalid @enderror" 
                                   step="0.01" min="0" value="{{ old('tax_amount', $expense->tax_amount) }}">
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
                            <option value="{{ $code }}" {{ old('currency', $expense->currency) == $code ? 'selected' : '' }}>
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
                                  rows="3" required>{{ old('description', $expense->description) }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Date -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Date</label>
                        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" 
                               value="{{ old('date', $expense->date->format('Y-m-d')) }}" required>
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
                            <option value="{{ $key }}" {{ old('payment_method', $expense->payment_method) == $key ? 'selected' : '' }}>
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
                               value="{{ old('location', $expense->location) }}">
                        @error('location')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Is Reimbursable -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Expense Type</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_reimbursable" value="1" 
                                   id="is_reimbursable" {{ old('is_reimbursable', $expense->is_reimbursable) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_reimbursable">
                                This expense is reimbursable
                            </label>
                        </div>
                    </div>

                    <!-- Attachments -->
                    <div class="col-12 mb-4">
                        <label class="form-label">Attachments (Optional)</label>
                        <div id="attachmentContainer">
                            @php
                                $attachments = $expense->attachments ? json_decode($expense->attachments, true) : [];
                            @endphp
                            
                            @if(!empty($attachments))
                                @foreach($attachments as $attachment)
                                <div class="input-group mb-2">
                                    <input type="text" name="attachments[]" class="form-control" 
                                           value="{{ $attachment }}">
                                    <button type="button" class="btn btn-outline-danger" onclick="removeAttachment(this)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                                @endforeach
                            @endif
                            
                            <div class="input-group mb-2">
                                <input type="text" name="attachments[]" class="form-control" 
                                       placeholder="Enter file path or URL">
                                <button type="button" class="btn btn-outline-secondary" onclick="addMoreAttachment(this)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <small class="text-muted">Add receipts or supporting documents (URLs or file paths)</small>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.expenses.index') }}" class="btn btn-light">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Expense
                            </button>
                        </div>
                    </div>
                </div>
            </form>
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

.form-label.required:after {
    content: " *";
    color: #dc3545;
}
</style>

<script>
function addMoreAttachment(button) {
    const container = document.getElementById('attachmentContainer');
    const newInput = document.createElement('div');
    newInput.className = 'input-group mb-2';
    newInput.innerHTML = `
        <input type="text" name="attachments[]" class="form-control" 
               placeholder="Enter file path or URL">
        <button type="button" class="btn btn-outline-danger" onclick="removeAttachment(this)">
            <i class="fas fa-minus"></i>
        </button>
    `;
    container.appendChild(newInput);
}

function removeAttachment(button) {
    button.parentElement.remove();
}
</script>

@endsection