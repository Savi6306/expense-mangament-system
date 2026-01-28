@extends('admin.layout.app')

@section('page-title', 'Transaction Details')
@section('page-subtitle', 'View Transaction Information')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-eye text-primary mr-2"></i>Transaction Details
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.transactions.index') }}">Transactions</a></li>
                    <li class="breadcrumb-item active" aria-current="page">View #{{ $transaction->id }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to List
            </a>
            <a href="{{ route('admin.transactions.edit', $transaction->id) }}" class="btn btn-primary ms-2">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Left Column - Transaction Details -->
        <div class="col-lg-8">
            <div class="card stat-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-file-invoice-dollar me-2"></i>Transaction Information</h5>
                    <span class="badge bg-{{ $transaction->status_color }} fs-6">
                        {{ ucfirst($transaction->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <small class="text-muted d-block">Transaction ID</small>
                                <div class="fw-bold">#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</div>
                            </div>
                            
                            <div class="info-item mb-3">
                                <small class="text-muted d-block">Date</small>
                                <div class="fw-medium">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    {{ $transaction->date->format('d M, Y') }}
                                </div>
                            </div>
                            
                            <div class="info-item mb-3">
                                <small class="text-muted d-block">Type</small>
                                <span class="badge bg-{{ $transaction->type == 'income' ? 'success' : 'danger' }} fs-6">
                                    {{ ucfirst($transaction->type) }}
                                </span>
                            </div>
                            
                            <div class="info-item mb-3">
                                <small class="text-muted d-block">Amount</small>
                                <div class="h4 fw-bold {{ $transaction->type == 'income' ? 'text-success' : 'text-danger' }}">
                                    ₹{{ number_format($transaction->amount, 2) }}
                                </div>
                            </div>
                        </div>
                        
                        <!-- Category & Payment -->
                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <small class="text-muted d-block">Category</small>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-info me-2">{{ $transaction->category->name ?? 'N/A' }}</span>
                                    @if($transaction->category)
                                        <small class="text-muted">{{ $transaction->category->type }}</small>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="info-item mb-3">
                                <small class="text-muted d-block">Payment Method</small>
                                <div class="fw-medium">
                                    <i class="fas fa-credit-card me-1"></i>
                                    {{ ucwords(str_replace('_', ' ', $transaction->payment_method)) }}
                                </div>
                            </div>
                            
                            <div class="info-item mb-3">
                                <small class="text-muted d-block">Reference Number</small>
                                <div class="fw-medium">
                                    {{ $transaction->reference_number ?? 'Not Provided' }}
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="info-item mb-3">
                                <small class="text-muted d-block">Description</small>
                                <div class="fw-medium">{{ $transaction->description }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notes -->
                    @if($transaction->notes)
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="info-item">
                                <small class="text-muted d-block">Notes</small>
                                <div class="border rounded p-3 bg-light">
                                    {{ $transaction->notes }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- People & Department -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card stat-card h-100">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-user me-2"></i>User Information</h5>
                        </div>
                        <div class="card-body">
                            @if($transaction->user)
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar me-3">
                                    <div class="avatar-circle bg-primary">
                                        <span class="avatar-text">{{ substr($transaction->user->name, 0, 1) }}</span>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $transaction->user->name }}</h6>
                                    <small class="text-muted">{{ $transaction->user->email }}</small>
                                </div>
                            </div>
                            
                            <div class="info-grid">
                                <div class="info-item">
                                    <small class="text-muted">Role</small>
                                    <div class="fw-medium">{{ $transaction->user->role->name ?? 'N/A' }}</div>
                                </div>
                                <div class="info-item">
                                    <small class="text-muted">Department</small>
                                    <div class="fw-medium">{{ $transaction->user->department->name ?? 'N/A' }}</div>
                                </div>
                            </div>
                            @else
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-user-slash fa-2x mb-2"></i>
                                <p class="mb-0">User not found</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card stat-card h-100">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-building me-2"></i>Department Information</h5>
                        </div>
                        <div class="card-body">
                            @if($transaction->department)
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar me-3">
                                    <div class="avatar-circle bg-info">
                                        <i class="fas fa-building avatar-text"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $transaction->department->name }}</h6>
                                    <small class="text-muted">{{ $transaction->department->code ?? 'N/A' }}</small>
                                </div>
                            </div>
                            
                            <div class="info-item mb-2">
                                <small class="text-muted">Department Head</small>
                                <div class="fw-medium">{{ $transaction->department->head->name ?? 'Not Assigned' }}</div>
                            </div>
                            
                            <div class="info-item">
                                <small class="text-muted">Budget</small>
                                <div class="fw-medium">₹{{ number_format($transaction->department->budget ?? 0, 2) }}</div>
                            </div>
                            @else
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-building fa-2x mb-2"></i>
                                <p class="mb-0">No department assigned</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Actions & History -->
        <div class="col-lg-4">
            <!-- Actions Card -->
            <div class="card stat-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.transactions.edit', $transaction->id) }}" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>Edit Transaction
                        </a>
                        
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="fas fa-trash me-2"></i>Delete Transaction
                        </button>
                        
                        @if($transaction->attachment)
                        <a href="{{ Storage::url($transaction->attachment) }}" target="_blank" class="btn btn-outline-success">
                            <i class="fas fa-download me-2"></i>Download Attachment
                        </a>
                        @endif
                        
                        <a href="{{ route('admin.transactions.create') }}?duplicate={{ $transaction->id }}" 
                           class="btn btn-outline-info">
                            <i class="fas fa-copy me-2"></i>Duplicate Transaction
                        </a>
                    </div>
                    
                    <!-- Status Update -->
                    <div class="mt-4">
                        <small class="text-muted d-block mb-2">Update Status</small>
                        <form action="{{ route('admin.transactions.update-status', $transaction->id) }}" method="POST" class="d-flex gap-2">
                            @csrf
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ $transaction->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $transaction->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Attachment Preview -->
            @if($transaction->attachment)
            <div class="card stat-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-paperclip me-2"></i>Attachment</h5>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        @if(in_array(pathinfo($transaction->attachment, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif']))
                        <img src="{{ Storage::url($transaction->attachment) }}" 
                             class="img-fluid rounded border" 
                             alt="Transaction Attachment"
                             style="max-height: 200px;">
                        @else
                        <div class="file-preview">
                            <i class="fas fa-file fa-4x text-secondary mb-3"></i>
                            <p class="mb-2">{{ basename($transaction->attachment) }}</p>
                            <a href="{{ Storage::url($transaction->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-external-link-alt me-1"></i>Open File
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Audit History -->
            <div class="card stat-card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Activity History</h5>
                </div>
                <div class="card-body">
                    @if($transaction->audits->count() > 0)
                    <div class="timeline timeline-sm">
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
                    @if($transaction->audits->count() > 5)
                    <div class="text-center mt-3">
                        <a href="#" class="btn btn-sm btn-outline-secondary">View All Activity</a>
                    </div>
                    @endif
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

@section('styles')
<style>
.info-item {
    padding-bottom: 10px;
    border-bottom: 1px solid #f0f0f0;
}

.info-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.avatar-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
}

.avatar-text {
    font-size: 1.2rem;
}

.file-preview {
    padding: 20px;
    border: 2px dashed #dee2e6;
    border-radius: 5px;
    background: #f8f9fa;
}

.timeline {
    position: relative;
    padding-left: 20px;
}

.timeline.timeline-sm {
    padding-left: 15px;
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

.timeline.timeline-sm .timeline-marker {
    left: -15px;
    width: 8px;
    height: 8px;
}

.timeline-content {
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.timeline-item:last-child .timeline-content {
    border-bottom: none;
    padding-bottom: 0;
}
</style>
@endsection