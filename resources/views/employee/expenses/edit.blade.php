@extends('employee.layout.app')

@section('title', 'Edit Expense')

@push('styles')
<style>
    .form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
    }
    
    .form-header {
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 15px;
        margin-bottom: 25px;
    }
    
    .form-section {
        margin-bottom: 30px;
    }
    
    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e5e7eb;
        position: relative;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 60px;
        height: 2px;
        background: #3b82f6;
    }
    
    .status-badge {
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
    }
    
    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-approved {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .status-paid {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .tags-container {
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 10px;
        min-height: 42px;
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }
    
    .tag-item {
        background: #e0f2fe;
        color: #0369a1;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .tag-remove {
        cursor: pointer;
        font-size: 14px;
    }
    
    .preview-container {
        border: 2px dashed #d1d5db;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        background: #f9fafb;
        transition: all 0.3s ease;
    }
    
    .preview-container:hover {
        border-color: #3b82f6;
        background: #eff6ff;
    }
    
    .current-receipt {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
    }
    
    .btn-group-custom {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }
    
    .readonly-field {
        background-color: #f8f9fa !important;
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-2">Edit Expense</h1>
            <p class="text-muted mb-0">Update expense details - Reference: {{ $expense->reference_no }}</p>
        </div>
        <div class="d-flex gap-2">
            <span class="status-badge status-{{ $expense->status }}">
                {{ ucfirst($expense->status) }}
            </span>
            <a href="{{ route('employee.expenses.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Expenses
            </a>
        </div>
    </div>

    <!-- Form Container -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="form-card">
                @if($expense->status !== 'pending')
                    <div class="alert alert-warning">
                        <i class="fa-solid fa-exclamation-triangle me-2"></i>
                        Only pending expenses can be edited. This expense is currently {{ $expense->status }}.
                    </div>
                @endif
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('employee.expenses.update', $expense) }}" method="POST" enctype="multipart/form-data" id="expenseForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Basic Information -->
                    <div class="form-section">
                        <h5 class="section-title">Expense Details</h5>
                        
                        <div class="row">
                            <!-- Title (stored in description column) -->
                            <div class="col-md-8 mb-3">
                                <label for="title" class="form-label">Expense Title *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror 
                                       {{ $expense->status !== 'pending' ? 'readonly-field' : '' }}" 
                                       id="title" name="title" 
                                       value="{{ old('title', $expense->description) }}" 
                                       placeholder="e.g., Team Lunch, Taxi Fare, Office Supplies" 
                                       {{ $expense->status !== 'pending' ? 'readonly' : '' }} 
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">This is stored as description in the system</small>
                            </div>
                            
                            <!-- Amount -->
                            <div class="col-md-4 mb-3">
                                <label for="amount" class="form-label">Amount (₹) *</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" step="0.01" min="0.01" 
                                           class="form-control @error('amount') is-invalid @enderror 
                                           {{ $expense->status !== 'pending' ? 'readonly-field' : '' }}" 
                                           id="amount" name="amount" 
                                           value="{{ old('amount', $expense->amount) }}" 
                                           {{ $expense->status !== 'pending' ? 'readonly' : '' }} 
                                           required>
                                </div>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Category -->
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">Category *</label>
                                <select class="form-select @error('category_id') is-invalid @enderror 
                                        {{ $expense->status !== 'pending' ? 'readonly-field' : '' }}" 
                                        id="category_id" name="category_id" 
                                        {{ $expense->status !== 'pending' ? 'disabled' : '' }} 
                                        required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                            {{ old('category_id', $expense->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if($expense->status !== 'pending')
                                    <input type="hidden" name="category_id" value="{{ $expense->category_id }}">
                                @endif
                            </div>
                            
                            <!-- Expense Date (stored in date column) -->
                            <div class="col-md-6 mb-3">
                                <label for="expense_date" class="form-label">Expense Date *</label>
                                <input type="date" class="form-control @error('expense_date') is-invalid @enderror 
                                       {{ $expense->status !== 'pending' ? 'readonly-field' : '' }}" 
                                       id="expense_date" name="expense_date" 
                                       value="{{ old('expense_date', $expense->date ? $expense->date->format('Y-m-d') : date('Y-m-d')) }}" 
                                       {{ $expense->status !== 'pending' ? 'readonly' : '' }} 
                                       required>
                                @error('expense_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Payment Method -->
                            <div class="col-md-6 mb-3">
                                <label for="payment_method" class="form-label">Payment Method *</label>
                                <select class="form-select @error('payment_method') is-invalid @enderror 
                                        {{ $expense->status !== 'pending' ? 'readonly-field' : '' }}" 
                                        id="payment_method" name="payment_method" 
                                        {{ $expense->status !== 'pending' ? 'disabled' : '' }} 
                                        required>
                                    <option value="">Select Method</option>
                                    @foreach($paymentMethods as $key => $label)
                                        <option value="{{ $key }}" 
                                            {{ old('payment_method', $expense->payment_method) == $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if($expense->status !== 'pending')
                                    <input type="hidden" name="payment_method" value="{{ $expense->payment_method }}">
                                @endif
                            </div>
                            
                            <!-- Description (stored in notes column) -->
                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label">Additional Notes</label>
                                <textarea class="form-control @error('description') is-invalid @enderror 
                                          {{ $expense->status !== 'pending' ? 'readonly-field' : '' }}" 
                                          id="description" name="description" 
                                          rows="3" 
                                          placeholder="Add any additional details about this expense..."
                                          {{ $expense->status !== 'pending' ? 'readonly' : '' }}>{{ old('description', $expense->notes) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">This is stored as notes in the system</small>
                            </div>
                        </div>
                    </div>

                    <!-- Receipt Section -->
                    <div class="form-section">
                        <h5 class="section-title">Receipt & Documentation</h5>
                        
                        <!-- Current Receipt -->
                        @if($expense->receipt_image)
                            <div class="current-receipt mb-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fa-solid fa-file-invoice text-success me-2"></i>
                                        <span class="fw-medium">Current Receipt:</span>
                                        <span class="text-muted ms-2">{{ basename($expense->receipt_image) }}</span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ Storage::url($expense->receipt_image) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-eye me-1"></i> View
                                        </a>
                                        <a href="{{ route('employee.expenses.download-receipt', $expense) }}" 
                                           class="btn btn-sm btn-outline-success">
                                            <i class="fa-solid fa-download me-1"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- New Receipt Upload -->
                        <div class="mb-4">
                            <label for="receipt_image" class="form-label">
                                {{ $expense->receipt_image ? 'Update Receipt' : 'Upload Receipt' }}
                            </label>
                            <div class="preview-container">
                                <input type="file" class="form-control @error('receipt_image') is-invalid @enderror 
                                       {{ $expense->status !== 'pending' ? 'readonly-field' : '' }}" 
                                       id="receipt_image" name="receipt_image" 
                                       accept=".jpg,.jpeg,.png,.pdf"
                                       {{ $expense->status !== 'pending' ? 'disabled' : '' }}
                                       onchange="previewFile()">
                                <div id="preview" class="mt-3"></div>
                                <small class="text-muted d-block mt-2">
                                    Max size: 5MB | Formats: JPG, JPEG, PNG, PDF
                                </small>
                            </div>
                            @error('receipt_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Reference Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Reference Number</label>
                                    <input type="text" class="form-control bg-light" 
                                           value="{{ $expense->reference_no }}" readonly>
                                    <small class="text-muted">Auto-generated reference for tracking</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Created Date</label>
                                    <input type="text" class="form-control bg-light" 
                                           value="{{ $expense->created_at->format('d M, Y h:i A') }}" readonly>
                                    <small class="text-muted">Date when expense was created</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="btn-group-custom">
                        <a href="{{ route('employee.expenses.index') }}" class="btn btn-outline-secondary">
                            <i class="fa-solid fa-times me-2"></i> Cancel
                        </a>
                        @if($expense->status === 'pending')
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fa-solid fa-save me-2"></i> Update Expense
                            </button>
                        @else
                            <button type="button" class="btn btn-secondary" disabled>
                                <i class="fa-solid fa-lock me-2"></i> Cannot Edit ({{ ucfirst($expense->status) }})
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // File preview function
    function previewFile() {
        const preview = document.getElementById('preview');
        const file = document.getElementById('receipt_image').files[0];
        const reader = new FileReader();
        
        preview.innerHTML = '';
        
        if (file) {
            // File size validation (5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('File size exceeds 5MB limit. Please choose a smaller file.');
                document.getElementById('receipt_image').value = '';
                return;
            }
            
            if (file.type.startsWith('image/')) {
                reader.onloadend = function () {
                    const img = document.createElement('img');
                    img.src = reader.result;
                    img.className = 'preview-image img-thumbnail';
                    img.style.maxWidth = '200px';
                    img.style.maxHeight = '200px';
                    preview.appendChild(img);
                }
                reader.readAsDataURL(file);
            } else if (file.type === 'application/pdf') {
                preview.innerHTML = `
                    <div class="text-center">
                        <i class="fa-solid fa-file-pdf fa-3x text-danger mb-2"></i>
                        <p class="mb-0 fw-medium">PDF Document</p>
                        <small class="text-muted">${file.name}</small>
                    </div>
                `;
            } else {
                alert('Only JPG, PNG, and PDF files are allowed.');
                document.getElementById('receipt_image').value = '';
            }
        }
    }
    
    // Form validation
    document.getElementById('expenseForm')?.addEventListener('submit', function(e) {
        const amount = document.getElementById('amount')?.value;
        if (amount && amount <= 0) {
            e.preventDefault();
            alert('Amount must be greater than 0');
            return false;
        }
        
        // Show loading state
        const submitBtn = document.getElementById('submitBtn');
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Updating...';
            submitBtn.disabled = true;
        }
    });
    
    // Auto-focus on title field
    document.addEventListener('DOMContentLoaded', function() {
        @if($expense->status === 'pending')
            document.getElementById('title')?.focus();
        @endif
        
        // If form is readonly, remove required attribute
        @if($expense->status !== 'pending')
            document.querySelectorAll('[required]').forEach(el => {
                el.removeAttribute('required');
            });
        @endif
    });
</script>
@endpush