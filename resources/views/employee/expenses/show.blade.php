@extends('employee.layout.app')

@section('title', 'Expense Details - Expense Management')

@push('styles')
<style>
    .detail-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
    }
    
    .header-section {
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 15px;
        margin-bottom: 25px;
    }
    
    .info-section {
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
    
    .info-row {
        display: flex;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .info-label {
        min-width: 180px;
        font-weight: 500;
        color: #6b7280;
    }
    
    .info-value {
        flex: 1;
        font-weight: 500;
        color: #111827;
    }
    
    .status-badge {
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        display: inline-block;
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
    
    .receipt-preview {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 20px;
        background: #f9fafb;
        text-align: center;
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }
    
    .receipt-image {
        max-width: 100%;
        max-height: 300px;
        border-radius: 6px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .amount-display {
        font-size: 2rem;
        font-weight: 700;
        color: #dc2626;
        margin: 10px 0;
    }
    
    .category-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 500;
    }
    
    .timeline-item {
        display: flex;
        margin-bottom: 20px;
        position: relative;
    }
    
    .timeline-item:last-child::before {
        display: none;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 35px;
        bottom: -20px;
        width: 2px;
        background: #e5e7eb;
    }
    
    .timeline-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #3b82f6;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
    }
    
    .timeline-content {
        flex: 1;
    }
    
    .timeline-content h6 {
        margin-bottom: 5px;
        color: #374151;
    }
    
    .timeline-content .text-muted {
        font-size: 0.875rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-2">Expense Details</h1>
            <p class="text-muted mb-0">View complete information about your expense submission</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('employee.expenses.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Expenses
            </a>
            @if($expense->status === 'pending')
                <a href="{{ route('employee.expenses.edit', $expense) }}" class="btn btn-warning">
                    <i class="fa-solid fa-edit me-2"></i> Edit
                </a>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Expense Details -->
        <div class="col-lg-8 mb-4">
            <div class="detail-card">
                <!-- Header Section -->
                <div class="header-section">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="fw-bold mb-1">{{ $expense->description }}</h4>
                            <div class="d-flex align-items-center gap-3">
                                <span class="text-muted">
                                    <i class="fa-solid fa-hashtag me-1"></i>
                                    {{ $expense->reference_no }}
                                </span>
                                <span class="status-badge status-{{ $expense->status }}">
                                    {{ ucfirst($expense->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="amount-display">
                            ₹{{ number_format($expense->amount, 2) }}
                        </div>
                    </div>
                </div>

                <!-- Basic Information Section -->
                <div class="info-section">
                    <h5 class="section-title">Basic Information</h5>
                    
                    <div class="info-row">
                        <div class="info-label">Expense Date</div>
                        <div class="info-value">
                            <i class="fa-solid fa-calendar-days me-2 text-primary"></i>
                            {{ $expense->date->format('d M, Y') }}
                            ({{ $expense->date->diffForHumans() }})
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">Category</div>
                        <div class="info-value">
                            @if($expense->category)
                                <span class="category-badge" style="background: {{ $expense->category->color }}; color: white;">
                                    <i class="fa-solid {{ $expense->category->icon }}"></i>
                                    {{ $expense->category->name }}
                                </span>
                            @else
                                <span class="text-muted">No category</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">Payment Method</div>
                        <div class="info-value">
                            @php
                                $paymentMethods = [
                                    'cash' => 'Cash',
                                    'bank_transfer' => 'Bank Transfer',
                                    'credit_card' => 'Credit Card',
                                    'debit_card' => 'Debit Card',
                                    'check' => 'Check',
                                    'online' => 'Online Payment',
                                    'upi' => 'UPI',
                                    'wallet' => 'Digital Wallet',
                                ];
                            @endphp
                            <i class="fa-solid fa-credit-card me-2 text-primary"></i>
                            {{ $paymentMethods[$expense->payment_method] ?? ucfirst($expense->payment_method) }}
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">Submitted On</div>
                        <div class="info-value">
                            <i class="fa-solid fa-clock me-2 text-primary"></i>
                            {{ $expense->created_at->format('d M, Y h:i A') }}
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">Last Updated</div>
                        <div class="info-value">
                            <i class="fa-solid fa-history me-2 text-primary"></i>
                            {{ $expense->updated_at->format('d M, Y h:i A') }}
                        </div>
                    </div>
                </div>

                <!-- Description/Notes Section -->
                @if($expense->notes)
                <div class="info-section">
                    <h5 class="section-title">Additional Notes</h5>
                    <div class="bg-light p-4 rounded">
                        <p class="mb-0">{{ $expense->notes }}</p>
                    </div>
                </div>
                @endif

                <!-- Status Timeline -->
                <div class="info-section">
                    <h5 class="section-title">Status Timeline</h5>
                    
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="fa-solid fa-paper-plane"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="fw-bold mb-1">Expense Submitted</h6>
                            <p class="text-muted mb-0">
                                Submitted on {{ $expense->created_at->format('d M, Y h:i A') }}
                            </p>
                        </div>
                    </div>
                    
                    @if($expense->status == 'approved' && $expense->approved_at)
                    <div class="timeline-item">
                        <div class="timeline-icon bg-success">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="fw-bold mb-1">Expense Approved</h6>
                            <p class="text-muted mb-0">
                                Approved on {{ $expense->approved_at->format('d M, Y h:i A') }}
                                @if($expense->approvedBy)
                                    by {{ $expense->approvedBy->name }}
                                @endif
                            </p>
                        </div>
                    </div>
                    @endif
                    
                    @if($expense->status == 'rejected' && $expense->rejection_reason)
                    <div class="timeline-item">
                        <div class="timeline-icon bg-danger">
                            <i class="fa-solid fa-times"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="fw-bold mb-1">Expense Rejected</h6>
                            <p class="text-muted mb-0">
                                Rejected on {{ $expense->updated_at->format('d M, Y h:i A') }}
                            </p>
                            @if($expense->rejection_reason)
                                <div class="alert alert-danger mt-2 mb-0">
                                    <strong>Reason:</strong> {{ $expense->rejection_reason }}
                                </div>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    @if($expense->status == 'paid')
                    <div class="timeline-item">
                        <div class="timeline-icon bg-info">
                            <i class="fa-solid fa-money-check"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="fw-bold mb-1">Payment Processed</h6>
                            <p class="text-muted mb-0">
                                Paid on {{ $expense->updated_at->format('d M, Y h:i A') }}
                            </p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Receipt & Actions -->
        <div class="col-lg-4 mb-4">
            <!-- Receipt Preview -->
            <div class="detail-card mb-4">
                <h5 class="section-title">Receipt</h5>
                
                @if($expense->receipt_image)
                    <div class="receipt-preview mb-3">
                        @php
                            $extension = pathinfo($expense->receipt_image, PATHINFO_EXTENSION);
                        @endphp
                        
                        @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                            <img src="{{ Storage::url($expense->receipt_image) }}" 
                                 alt="Receipt Image" 
                                 class="receipt-image mb-3"
                                 onerror="this.src='data:image/svg+xml;charset=UTF-8,<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"200\" height=\"150\" viewBox=\"0 0 200 150\"><rect width=\"200\" height=\"150\" fill=\"%23f3f4f6\"/><text x=\"50%\" y=\"50%\" font-family=\"Arial\" font-size=\"14\" fill=\"%239ca3af\" text-anchor=\"middle\" dy=\".3em\">Image not found</text></svg>'">
                        @elseif(strtolower($extension) == 'pdf')
                            <div class="text-center">
                                <i class="fa-solid fa-file-pdf fa-4x text-danger mb-3"></i>
                                <p class="fw-bold mb-1">PDF Document</p>
                                <p class="text-muted mb-3">{{ basename($expense->receipt_image) }}</p>
                            </div>
                        @else
                            <div class="text-center">
                                <i class="fa-solid fa-file fa-4x text-secondary mb-3"></i>
                                <p class="fw-bold mb-1">Document</p>
                                <p class="text-muted mb-3">{{ basename($expense->receipt_image) }}</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ Storage::url($expense->receipt_image) }}" 
                           target="_blank" 
                           class="btn btn-outline-primary">
                            <i class="fa-solid fa-eye me-2"></i> View Receipt
                        </a>
                        <a href="{{ route('employee.expenses.download-receipt', $expense) }}" 
                           class="btn btn-outline-success">
                            <i class="fa-solid fa-download me-2"></i> Download Receipt
                        </a>
                    </div>
                @else
                    <div class="receipt-preview">
                        <i class="fa-solid fa-receipt fa-4x text-muted mb-3"></i>
                        <p class="fw-bold text-muted mb-1">No Receipt Uploaded</p>
                        <p class="text-muted mb-0">This expense doesn't have a receipt attached</p>
                    </div>
                @endif
            </div>

            <!-- Actions Card -->
            <div class="detail-card">
                <h5 class="section-title">Actions</h5>
                
                <div class="d-grid gap-2">
                    @if($expense->status === 'pending')
                        <a href="{{ route('employee.expenses.edit', $expense) }}" 
                           class="btn btn-warning">
                            <i class="fa-solid fa-edit me-2"></i> Edit Expense
                        </a>
                        
                        <button type="button" 
                                class="btn btn-danger" 
                                onclick="confirmDelete({{ $expense->id }}, '{{ $expense->reference_no }}')">
                            <i class="fa-solid fa-trash me-2"></i> Delete Expense
                        </button>
                        
                        <form id="delete-form-{{ $expense->id }}" 
                              action="{{ route('employee.expenses.destroy', $expense) }}" 
                              method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                    
                    <a href="{{ route('employee.expenses.create') }}" 
                       class="btn btn-primary">
                        <i class="fa-solid fa-plus-circle me-2"></i> New Expense
                    </a>
                    
                    <a href="{{ route('employee.expenses.index') }}" 
                       class="btn btn-outline-secondary">
                        <i class="fa-solid fa-list me-2"></i> All Expenses
                    </a>
                </div>
            </div>

            <!-- Quick Info -->
            <div class="detail-card mt-4">
                <h5 class="section-title">Quick Info</h5>
                
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Currency</div>
                            <div class="fw-bold">{{ $expense->currency ?? 'INR' }}</div>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <div class="text-muted small mb-1">Type</div>
                            <div class="fw-bold text-capitalize">{{ $expense->type ?? 'expense' }}</div>
                        </div>
                    </div>
                    
                    @if($expense->is_reimbursable)
                    <div class="col-12">
                        <div class="alert alert-info mb-0">
                            <i class="fa-solid fa-info-circle me-2"></i>
                            This expense is marked as reimbursable
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(expenseId, referenceNo) {
    if (confirm(`Are you sure you want to delete expense ${referenceNo}?\n\nThis action cannot be undone and the expense will be permanently removed.`)) {
        document.getElementById('delete-form-' + expenseId).submit();
    }
}

// Handle receipt image errors
document.addEventListener('DOMContentLoaded', function() {
    const receiptImage = document.querySelector('.receipt-image');
    if (receiptImage) {
        receiptImage.addEventListener('error', function() {
            this.src = 'data:image/svg+xml;charset=UTF-8,<svg xmlns="http://www.w3.org/2000/svg" width="200" height="150" viewBox="0 0 200 150"><rect width="200" height="150" fill="#f3f4f6"/><text x="50%" y="50%" font-family="Arial" font-size="14" fill="#9ca3af" text-anchor="middle" dy=".3em">Image not found</text></svg>';
        });
    }
});
</script>
@endpush