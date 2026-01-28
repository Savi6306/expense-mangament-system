@extends('employee.layout.app')

@section('title', 'Add Expense - Expense Management')

@push('styles')
<style>
    .form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
    }
    
    .form-step {
        display: none;
    }
    
    .form-step.active {
        display: block;
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .step-indicator {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        position: relative;
    }
    
    .step-indicator::before {
        content: '';
        position: absolute;
        top: 15px;
        left: 0;
        right: 0;
        height: 2px;
        background: #e2e8f0;
        z-index: 1;
    }
    
    .step {
        position: relative;
        z-index: 2;
        text-align: center;
        flex: 1;
    }
    
    .step-circle {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-weight: 600;
    }
    
    .step.active .step-circle {
        background: #3b82f6;
        color: white;
    }
    
    .step.completed .step-circle {
        background: #10b981;
        color: white;
    }
    
    .step-label {
        font-size: 12px;
        color: #64748b;
    }
    
    .step.active .step-label {
        color: #3b82f6;
        font-weight: 600;
    }
    
    .category-card {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .category-card:hover {
        border-color: #3b82f6;
        transform: translateY(-2px);
    }
    
    .category-card.selected {
        border-color: #3b82f6;
        background: #eff6ff;
    }
    
    .category-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        margin: 0 auto 15px;
    }
    
    .receipt-preview {
        border: 2px dashed #cbd5e1;
        border-radius: 10px;
        padding: 30px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .receipt-preview:hover {
        border-color: #3b82f6;
        background: #eff6ff;
    }
    
    .receipt-preview.has-file {
        border-color: #10b981;
        background: #f0fdf4;
    }
    
    .receipt-image {
        max-width: 100%;
        max-height: 200px;
        border-radius: 8px;
        margin-bottom: 15px;
    }
    
    /* Validation styles */
    .is-invalid {
        border-color: #dc3545 !important;
    }
    
    .invalid-feedback {
        display: none;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }
    
    .is-invalid ~ .invalid-feedback {
        display: block;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        Please fix the following errors:
                        <ul class="mt-2 mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Step Indicator -->
                <div class="step-indicator">
                    <div class="step active" data-step="1">
                        <div class="step-circle">1</div>
                        <div class="step-label">Category</div>
                    </div>
                    <div class="step" data-step="2">
                        <div class="step-circle">2</div>
                        <div class="step-label">Details</div>
                    </div>
                    <div class="step" data-step="3">
                        <div class="step-circle">3</div>
                        <div class="step-label">Review</div>
                    </div>
                </div>

                <form action="{{ route('employee.expenses.store') }}" method="POST" enctype="multipart/form-data" id="expenseForm">
                    @csrf

                    <!-- Step 1: Category Selection -->
                    <div class="form-step active" id="step1">
                        <h4 class="fw-bold mb-4">Select Expense Category</h4>
                        
                        <div class="row g-3">
                            @foreach($categories as $category)
                                <div class="col-md-4">
                                    <div class="category-card" data-category-id="{{ $category->id }}">
                                        <div class="category-icon" style="background: {{ $category->color }}">
                                            <i class="fa-solid {{ $category->icon }}"></i>
                                        </div>
                                        <h6 class="fw-bold mb-2">{{ $category->name }}</h6>
                                        @if($category->description)
                                            <small class="text-muted">{{ $category->description }}</small>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <input type="hidden" name="category_id" id="selectedCategory" value="{{ old('category_id') }}">
                        @error('category_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        
                        <div class="mt-4 text-end">
                            <button type="button" class="btn btn-primary next-step" data-next="2">
                                Next <i class="fa-solid fa-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Expense Details -->
                    <div class="form-step" id="step2">
                        <h4 class="fw-bold mb-4">Expense Details</h4>
                        
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-medium">Expense Title *</label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                                       placeholder="e.g., Team Lunch, Taxi Fare, Office Supplies" 
                                       value="{{ old('title') }}" 
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">This will be stored as description in the system</small>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Amount (₹) *</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" 
                                           placeholder="0.00" step="0.01" min="0.01" 
                                           value="{{ old('amount') }}" required>
                                </div>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Expense Date *</label>
                                <input type="date" name="expense_date" class="form-control @error('expense_date') is-invalid @enderror" 
                                       value="{{ old('expense_date', date('Y-m-d')) }}" 
                                       max="{{ date('Y-m-d') }}" required>
                                @error('expense_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Payment Method *</label>
                                <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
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
                            
                            <div class="col-md-12">
                                <label class="form-label fw-medium">Additional Notes (Optional)</label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                          rows="3" placeholder="Add any additional details about this expense...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">This will be stored as notes in the system</small>
                            </div>
                            
                            <div class="col-md-12">
                                <label class="form-label fw-medium">Receipt (Optional)</label>
                                <div class="receipt-preview" id="receiptPreview">
                                    <div id="receiptPlaceholder">
                                        <i class="fa-solid fa-receipt fa-3x text-muted mb-3"></i>
                                        <p class="mb-1">Click to upload receipt</p>
                                        <small class="text-muted">JPG, PNG or PDF (Max 5MB)</small>
                                    </div>
                                    <img id="receiptImage" class="receipt-image d-none">
                                </div>
                                <input type="file" name="receipt_image" id="receiptInput" 
                                       class="d-none @error('receipt_image') is-invalid @enderror" 
                                       accept=".jpg,.jpeg,.png,.pdf">
                                @error('receipt_image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary prev-step" data-prev="1">
                                <i class="fa-solid fa-arrow-left me-2"></i> Back
                            </button>
                            <button type="button" class="btn btn-primary next-step" data-next="3">
                                Next <i class="fa-solid fa-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Review & Submit -->
                    <div class="form-step" id="step3">
                        <h4 class="fw-bold mb-4">Review & Submit</h4>
                        
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="fw-bold text-muted mb-3">Expense Summary</h6>
                                        <div class="mb-3">
                                            <small class="text-muted d-block">Category</small>
                                            <div class="d-flex align-items-center" id="reviewCategory">
                                                <div class="rounded-circle p-2 me-2" style="width: 30px; height: 30px;">
                                                    <i class="fa-solid"></i>
                                                </div>
                                                <span class="fw-medium"></span>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <small class="text-muted d-block">Title</small>
                                            <span class="fw-medium" id="reviewTitle"></span>
                                        </div>
                                        <div class="mb-3">
                                            <small class="text-muted d-block">Amount</small>
                                            <h4 class="fw-bold" id="reviewAmount"></h4>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="fw-bold text-muted mb-3">Additional Details</h6>
                                        <div class="mb-3">
                                            <small class="text-muted d-block">Date</small>
                                            <span class="fw-medium" id="reviewDate"></span>
                                        </div>
                                        <div class="mb-3">
                                            <small class="text-muted d-block">Payment Method</small>
                                            <span class="fw-medium" id="reviewPayment"></span>
                                        </div>
                                        <div class="mb-3">
                                            <small class="text-muted d-block">Notes</small>
                                            <span class="fw-medium" id="reviewDescription"></span>
                                        </div>
                                        <div class="mb-3">
                                            <small class="text-muted d-block">Receipt</small>
                                            <span class="fw-medium" id="reviewReceipt">No receipt uploaded</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-4">
                            <i class="fa-solid fa-info-circle me-2"></i>
                            Your expense will be submitted for approval. You can track its status in "My Expenses".
                        </div>
                        
                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary prev-step" data-prev="2">
                                <i class="fa-solid fa-arrow-left me-2"></i> Back
                            </button>
                            <button type="submit" class="btn btn-success" id="submitBtn">
                                <i class="fa-solid fa-paper-plane me-2"></i> Submit Expense
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const categories = @json($categories->keyBy('id'));
    const steps = document.querySelectorAll('.form-step');
    const stepIndicators = document.querySelectorAll('.step');
    let currentStep = 1;
    
    // Auto-select category if coming from category page
    @if(request()->has('category'))
        const categoryId = {{ request('category') }};
        const categoryCard = document.querySelector(`[data-category-id="${categoryId}"]`);
        if (categoryCard) {
            categoryCard.classList.add('selected');
            document.getElementById('selectedCategory').value = categoryId;
        }
    @endif
    
    // Preselect old values if validation failed
    @if(old('category_id'))
        const oldCategoryId = {{ old('category_id') }};
        const oldCategoryCard = document.querySelector(`[data-category-id="${oldCategoryId}"]`);
        if (oldCategoryCard) {
            oldCategoryCard.classList.add('selected');
        }
    @endif
    
    // Category Selection
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.category-card').forEach(c => {
                c.classList.remove('selected');
            });
            this.classList.add('selected');
            
            const categoryId = this.dataset.categoryId;
            document.getElementById('selectedCategory').value = categoryId;
        });
    });
    
    // Step Navigation
    document.querySelectorAll('.next-step').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const nextStep = parseInt(this.dataset.next);
            
            if (validateStep(currentStep)) {
                if (nextStep === 3) {
                    updateReview();
                }
                changeStep(nextStep);
            }
        });
    });
    
    document.querySelectorAll('.prev-step').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const prevStep = parseInt(this.dataset.prev);
            changeStep(prevStep);
        });
    });
    
    // Receipt Upload
    const receiptInput = document.getElementById('receiptInput');
    const receiptPreview = document.getElementById('receiptPreview');
    const receiptPlaceholder = document.getElementById('receiptPlaceholder');
    const receiptImage = document.getElementById('receiptImage');
    let receiptFileName = '';
    
    receiptPreview.addEventListener('click', function() {
        receiptInput.click();
    });
    
    receiptInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // File size validation (5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('File size exceeds 5MB limit. Please choose a smaller file.');
                this.value = '';
                return;
            }
            
            receiptFileName = file.name;
            
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    receiptImage.src = e.target.result;
                    receiptImage.classList.remove('d-none');
                    receiptPlaceholder.classList.add('d-none');
                    receiptPreview.classList.add('has-file');
                };
                reader.readAsDataURL(file);
            } else if (file.type === 'application/pdf') {
                receiptImage.classList.add('d-none');
                receiptPlaceholder.innerHTML = `
                    <i class="fa-solid fa-file-pdf fa-3x text-danger mb-3"></i>
                    <p class="mb-1 fw-medium">${file.name}</p>
                    <small class="text-muted">PDF Document (${(file.size/1024).toFixed(1)} KB)</small>
                `;
                receiptPlaceholder.classList.remove('d-none');
                receiptPreview.classList.add('has-file');
            } else {
                alert('Only JPG, PNG, and PDF files are allowed.');
                this.value = '';
            }
        }
    });
    
    // Form Submission
    document.getElementById('expenseForm').addEventListener('submit', function(e) {
        // Final validation
        if (!validateAllSteps()) {
            e.preventDefault();
            return;
        }
        
        // Show loading state
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Submitting...';
        submitBtn.disabled = true;
    });
    
    // Helper Functions
    function changeStep(step) {
        // Hide all steps
        steps.forEach(s => s.classList.remove('active'));
        
        // Update step indicators
        stepIndicators.forEach(indicator => {
            const indicatorStep = parseInt(indicator.dataset.step);
            indicator.classList.remove('active', 'completed');
            
            if (indicatorStep < step) {
                indicator.classList.add('completed');
            } else if (indicatorStep === step) {
                indicator.classList.add('active');
            }
        });
        
        // Show current step
        document.getElementById(`step${step}`).classList.add('active');
        currentStep = step;
    }
    
    function validateStep(step) {
        let isValid = true;
        
        switch(step) {
            case 1:
                const selectedCategory = document.getElementById('selectedCategory').value;
                if (!selectedCategory) {
                    alert('Please select a category');
                    isValid = false;
                }
                break;
                
            case 2:
                // Validate title
                const titleInput = document.querySelector('input[name="title"]');
                if (!titleInput.value.trim()) {
                    titleInput.classList.add('is-invalid');
                    isValid = false;
                } else {
                    titleInput.classList.remove('is-invalid');
                }
                
                // Validate amount
                const amountInput = document.querySelector('input[name="amount"]');
                const amount = parseFloat(amountInput.value);
                if (!amountInput.value || amount <= 0 || isNaN(amount)) {
                    amountInput.classList.add('is-invalid');
                    isValid = false;
                } else {
                    amountInput.classList.remove('is-invalid');
                }
                
                // Validate date
                const dateInput = document.querySelector('input[name="expense_date"]');
                if (!dateInput.value) {
                    dateInput.classList.add('is-invalid');
                    isValid = false;
                } else {
                    dateInput.classList.remove('is-invalid');
                }
                
                // Validate payment method
                const paymentSelect = document.querySelector('select[name="payment_method"]');
                if (!paymentSelect.value) {
                    paymentSelect.classList.add('is-invalid');
                    isValid = false;
                } else {
                    paymentSelect.classList.remove('is-invalid');
                }
                break;
        }
        
        return isValid;
    }
    
    function validateAllSteps() {
        return validateStep(1) && validateStep(2);
    }
    
    function updateReview() {
        const categoryId = document.getElementById('selectedCategory').value;
        const category = categories[categoryId];
        
        // Update category info
        if (category) {
            const categoryElement = document.getElementById('reviewCategory');
            categoryElement.querySelector('.rounded-circle').style.background = category.color;
            categoryElement.querySelector('i').className = `fa-solid ${category.icon}`;
            categoryElement.querySelector('span').textContent = category.name;
        }
        
        // Update other fields
        document.getElementById('reviewTitle').textContent = document.querySelector('input[name="title"]').value;
        
        const amount = parseFloat(document.querySelector('input[name="amount"]').value);
        document.getElementById('reviewAmount').textContent = '₹' + amount.toFixed(2);
        
        const date = new Date(document.querySelector('input[name="expense_date"]').value);
        document.getElementById('reviewDate').textContent = date.toLocaleDateString('en-IN', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
        
        const paymentMethod = document.querySelector('select[name="payment_method"]').value;
        const paymentMethods = @json($paymentMethods);
        document.getElementById('reviewPayment').textContent = paymentMethods[paymentMethod] || paymentMethod;
        
        const description = document.querySelector('textarea[name="description"]').value;
        document.getElementById('reviewDescription').textContent = description || 'No notes provided';
        
        // Update receipt info
        if (receiptFileName) {
            document.getElementById('reviewReceipt').textContent = receiptFileName;
        }
    }
});
</script>
@endpush