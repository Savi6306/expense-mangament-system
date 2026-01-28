@extends('employee.layout.app')

@section('title', 'Expense Categories - Expense Management')

@push('styles')
<style>
    .category-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .category-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }
    
    .category-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: white;
        margin-bottom: 15px;
    }
    
    .stats-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        text-align: center;
    }
    
    .expense-item {
        padding: 10px 0;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .expense-item:last-child {
        border-bottom: none;
    }
    
    .chart-container {
        height: 300px;
        position: relative;
    }
    
    .percentage-bar {
        height: 8px;
        border-radius: 4px;
        background: #e2e8f0;
        overflow: hidden;
        margin-top: 5px;
    }
    
    .percentage-fill {
        height: 100%;
        border-radius: 4px;
        transition: width 0.3s ease;
    }
    
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #64748b;
    }
    
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.5;
    }
    
    .status-badge {
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 12px;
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
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-2">Expense Categories</h1>
            <p class="text-muted mb-0">Manage and track expenses by category</p>
        </div>
        <div>
            <a href="{{ route('employee.expenses.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus-circle me-2"></i> Add New Expense
            </a>
        </div>
    </div>

    <!-- Statistics by Category -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">
                        Monthly Expense Breakdown 
                        <small class="text-muted fs-6">({{ date('F Y') }})</small>
                    </h5>
                    
                    @if($expenseStats->count() > 0)
                        <div class="chart-container">
                            @foreach($expenseStats as $stat)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle me-2" style="width: 12px; height: 12px; background: {{ $stat->color }}"></div>
                                            <span>{{ $stat->name }}</span>
                                        </div>
                                        <div>
                                            <span class="fw-bold">₹{{ number_format($stat->total_amount, 2) }}</span>
                                            <small class="text-muted ms-2">{{ $stat->expense_count }} expenses</small>
                                        </div>
                                    </div>
                                    <div class="percentage-bar">
                                        @php
                                            $totalMonthly = $expenseStats->sum('total_amount');
                                            $percentage = $totalMonthly > 0 ? ($stat->total_amount / $totalMonthly) * 100 : 0;
                                        @endphp
                                        <div class="percentage-fill" style="width: {{ $percentage }}%; background: {{ $stat->color }}"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fa-solid fa-chart-pie"></i>
                            <p>No expense data for this month</p>
                            <small class="text-muted">Start adding expenses to see category breakdown</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="stats-card">
                <i class="fa-solid fa-receipt fa-2x text-primary mb-3"></i>
                <h3 class="fw-bold">{{ $expenseStats->sum('expense_count') }}</h3>
                <h6 class="text-muted mb-0">Total Expenses This Month</h6>
            </div>
            
            <div class="stats-card">
                <i class="fa-solid fa-indian-rupee-sign fa-2x text-success mb-3"></i>
                <h3 class="fw-bold">₹{{ number_format($expenseStats->sum('total_amount'), 2) }}</h3>
                <h6 class="text-muted mb-0">Total Amount This Month</h6>
            </div>
            
            <div class="stats-card">
                <i class="fa-solid fa-hourglass-half fa-2x text-warning mb-3"></i>
                <h3 class="fw-bold">
                    @php
                        $pendingCount = $categories->sum(function($category) {
                            return $category->expenses->where('status', 'pending')->count();
                        });
                    @endphp
                    {{ $pendingCount }}
                </h3>
                <h6 class="text-muted mb-0">Pending Approvals</h6>
            </div>
        </div>
    </div>

    <!-- Categories Grid -->
    <div class="row">
        @foreach($categories as $category)
            <div class="col-md-4">
                <div class="category-card">
                    <div class="category-icon" style="background: {{ $category->color }}">
                        <i class="fa-solid {{ $category->icon }}"></i>
                    </div>
                    
                    <h4 class="fw-bold mb-2">{{ $category->name }}</h4>
                    
                    @if($category->description)
                        <p class="text-muted mb-3">{{ $category->description }}</p>
                    @endif
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <small class="text-muted d-block">Total Expenses</small>
                            <h5 class="fw-bold mb-0">{{ $category->expenses->count() }}</h5>
                        </div>
                        
                        <div>
                            <small class="text-muted d-block">Total Amount</small>
                            <h6 class="fw-bold mb-0">
                                ₹{{ number_format($category->expenses->sum('amount'), 2) }}
                            </h6>
                        </div>
                    </div>
                    
                    <!-- Status Breakdown -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small">
                            @php
                                $statuses = [
                                    'pending' => $category->expenses->where('status', 'pending')->count(),
                                    'approved' => $category->expenses->where('status', 'approved')->count(),
                                    'rejected' => $category->expenses->where('status', 'rejected')->count(),
                                    'paid' => $category->expenses->where('status', 'paid')->count(),
                                ];
                            @endphp
                            
                            @foreach($statuses as $status => $count)
                                @if($count > 0)
                                    <span class="d-flex align-items-center">
                                        <span class="rounded-circle me-1" style="width: 8px; height: 8px; 
                                            background: 
                                            @if($status == 'pending') #f59e0b
                                            @elseif($status == 'approved') #10b981
                                            @elseif($status == 'rejected') #ef4444
                                            @elseif($status == 'paid') #3b82f6
                                            @endif">
                                        </span>
                                        {{ $count }} {{ ucfirst($status) }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    
                    @if($category->expenses->count() > 0)
                        <div class="mt-4">
                            <h6 class="fw-bold mb-3">Recent Expenses</h6>
                            @foreach($category->expenses->take(3) as $expense)
                                <div class="expense-item">
                                    <div style="max-width: 60%;">
                                        <!-- Note: Database stores title in description column -->
                                        <p class="fw-medium mb-1 text-truncate" title="{{ $expense->description }}">
                                            {{ $expense->description }}
                                        </p>
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($expense->date)->format('d M, Y') }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <h6 class="fw-bold mb-1">₹{{ number_format($expense->amount, 2) }}</h6>
                                        <span class="status-badge status-{{ $expense->status }}">
                                            {{ ucfirst($expense->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                            
                            @if($category->expenses->count() > 3)
                                <div class="text-center mt-2">
                                    <small class="text-muted">
                                        +{{ $category->expenses->count() - 3 }} more expenses
                                    </small>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="mt-4 text-center py-3">
                            <i class="fa-solid fa-receipt fa-2x text-muted mb-3"></i>
                            <p class="text-muted mb-0">No expenses in this category yet</p>
                        </div>
                    @endif
                    
                    <div class="mt-3">
                        <a href="{{ route('employee.expenses.create') }}?category={{ $category->id }}" 
                           class="btn btn-sm btn-primary w-100">
                            <i class="fa-solid fa-plus-circle me-2"></i> Add New Expense
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    @if($categories->count() === 0)
        <div class="text-center py-5">
            <div class="empty-state">
                <i class="fa-solid fa-tags fa-3x text-muted mb-3"></i>
                <h4>No categories available</h4>
                <p class="text-muted">Contact your administrator to set up expense categories.</p>
            </div>
        </div>
    @endif
</div>

<!-- Quick Stats Modal -->
<div class="modal fade" id="categoryStatsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryName"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="categoryStatsContent">
                    <!-- Dynamic content will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add click event for category cards to show more details
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('click', function(e) {
            // Don't trigger if clicking on links or buttons
            if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON' || 
                e.target.closest('a') || e.target.closest('button')) {
                return;
            }
            
            const categoryId = this.querySelector('a[href*="category="]')?.href?.split('category=')[1];
            if (categoryId) {
                showCategoryDetails(categoryId);
            }
        });
    });
    
    function showCategoryDetails(categoryId) {
        // You can implement AJAX call here to get detailed stats
        // For now, just redirect to expenses filtered by category
        window.location.href = "{{ route('employee.expenses.index') }}?category=" + categoryId;
    }
    
    // Tooltip initialization for truncated text
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>
@endpush