@extends('layouts.landing')

@section('title', 'ExpenseMaster | Smart Expense Management System')
@section('description', 'Streamline expense tracking, approval workflows, and financial reporting for your organization')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h1 class="hero-title animate-fade-in-up">
                    Smart Expense Management 
                    <span class="text-primary">Made Simple</span>
                </h1>
                <p class="hero-subtitle animate-fade-in-up" style="animation-delay: 0.2s">
                    Streamline expense tracking, approval workflows, and financial reporting for your organization. 
                    Save time, reduce errors, and gain real-time insights into your spending.
                </p>
                <div class="d-flex flex-wrap gap-3 mb-4 animate-fade-in-up" style="animation-delay: 0.4s">
                    <a href="{{ route('login') }}" class="btn btn-gradient btn-lg">
                        <i class="bi bi-rocket-takeoff me-2"></i> Get Started
                    </a>
                    <a href="#features" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-play-circle me-2"></i> Watch Demo
                    </a>
                </div>
                <div class="row mt-5 animate-fade-in-up" style="animation-delay: 0.6s">
                    <div class="col-4">
                        <div class="stat-card">
                            <div class="stat-number">{{ number_format($stats['total_expenses'] ?? 0) }}+</div>
                            <div class="stat-label">Expenses Tracked</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card">
                            <div class="stat-number">{{ number_format($stats['total_users'] ?? 0) }}+</div>
                            <div class="stat-label">Active Users</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card">
                            <div class="stat-number">{{ $stats['active_categories'] ?? 0 }}+</div>
                            <div class="stat-label">Categories</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="dashboard-preview animate-fade-in-up" style="animation-delay: 0.8s">
                    <div class="dashboard-mockup">
                        <!-- Real Statistics Display -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h6 class="mb-1 fw-bold">ExpenseMaster Dashboard</h6>
                                <small class="text-muted">Real-time Statistics</small>
                            </div>
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-graph-up"></i>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-8">
                                <div class="bg-light rounded p-3">
                                    <h6 class="mb-2">Expense Status</h6>
                                    <div class="d-flex flex-column gap-2">
                                        <div class="d-flex justify-content-between">
                                            <span>Approved</span>
                                            <span class="fw-bold">{{ number_format($stats['approved_expenses'] ?? 0) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Pending</span>
                                            <span class="fw-bold">{{ number_format($stats['pending_expenses'] ?? 0) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Rejected</span>
                                            <span class="fw-bold">{{ number_format($stats['rejected_expenses'] ?? 0) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-light rounded p-3 h-100 d-flex flex-column justify-content-center">
                                    <h6 class="mb-2">Approval Rate</h6>
                                    <div class="text-center">
                                        <div class="display-6 fw-bold text-primary">{{ $stats['approval_rate'] ?? 0 }}%</div>
                                        <small class="text-muted">Success Rate</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-4">
                                <div class="bg-light rounded p-3">
                                    <small class="text-muted d-block">Total Amount</small>
                                    <div class="fw-bold text-primary">₹{{ number_format($stats['total_amount'] ?? 0, 2) }}</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-light rounded p-3">
                                    <small class="text-muted d-block">This Month</small>
                                    <div class="fw-bold text-success">{{ number_format($stats['current_month_expenses'] ?? 0) }}</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-light rounded p-3">
                                    <small class="text-muted d-block">Categories</small>
                                    <div class="fw-bold text-warning">{{ $stats['active_categories'] ?? 0 }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Powerful Features</h2>
            <p class="text-muted lead">Everything you need to manage expenses efficiently</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <h4>Expense Tracking</h4>
                    <p class="text-muted">Track expenses in real-time with automated categorization and receipt scanning.</p>
                    <div class="mt-3">
                        <span class="badge bg-primary">✓ {{ number_format($stats['total_expenses'] ?? 0) }} Expenses Tracked</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <h4>Approval Workflows</h4>
                    <p class="text-muted">Customizable approval chains for managers and multi-level authorization.</p>
                    <div class="mt-3">
                        <span class="badge bg-success">✓ {{ number_format($stats['approved_expenses'] ?? 0) }} Approved</span>
                        <span class="badge bg-warning ms-1">⏳ {{ number_format($stats['pending_expenses'] ?? 0) }} Pending</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <h4>Analytics & Reports</h4>
                    <p class="text-muted">Comprehensive dashboards and exportable reports for data-driven decisions.</p>
                    <div class="mt-3">
                        <span class="badge bg-info">📊 ₹{{ number_format($stats['total_amount'] ?? 0, 2) }} Total Amount</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-credit-card"></i>
                    </div>
                    <h4>Corporate Cards</h4>
                    <p class="text-muted">Integrate corporate cards with automatic expense reconciliation.</p>
                    <div class="mt-3">
                        <span class="badge bg-secondary">🔗 Multiple Payment Methods</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4>Policy Compliance</h4>
                    <p class="text-muted">Automated policy checks and violation alerts to ensure compliance.</p>
                    <div class="mt-3">
                        <span class="badge bg-danger">✓ {{ number_format($stats['rejected_expenses'] ?? 0) }} Policy Violations Caught</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-phone"></i>
                    </div>
                    <h4>Mobile App</h4>
                    <p class="text-muted">Full-featured mobile app for expense tracking on the go.</p>
                    <div class="mt-3">
                        <span class="badge bg-dark">📱 Mobile Ready</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Expense Categories Section -->
@if(isset($categories) && count($categories) > 0)
<section class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Expense Categories</h2>
            <p class="text-muted lead">Organize your expenses with our comprehensive category system</p>
        </div>
        
        <div class="row g-4">
            @foreach($categories as $category)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="category-icon mb-3">
                            @if($category->icon)
                                <i class="{{ $category->icon }} fa-2x" style="color: {{ $category->color ?? '#4361ee' }}"></i>
                            @else
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                     style="width: 60px; height: 60px; background: {{ $category->color ?? '#4361ee' }}20;">
                                    <i class="bi bi-tag-fill" style="color: {{ $category->color ?? '#4361ee' }}"></i>
                                </div>
                            @endif
                        </div>
                        <h5 class="card-title mb-2">{{ $category->name }}</h5>
                        @if($category->description)
                            <p class="card-text text-muted small mb-3">{{ Str::limit($category->description, 60) }}</p>
                        @endif
                        <div class="mt-3">
                            @php
                                $categoryCount = App\Models\Expense::where('category_id', $category->id)->count();
                                $categoryAmount = App\Models\Expense::where('category_id', $category->id)->sum('amount');
                            @endphp
                            <small class="text-muted">
                                <i class="bi bi-receipt me-1"></i> {{ $categoryCount }} expenses
                                <br>
                                <i class="bi bi-cash-coin me-1"></i> ₹{{ number_format($categoryAmount, 2) }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Expense Status Breakdown -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Expense Status Overview</h2>
            <p class="text-muted lead">Real-time view of expense approval workflow</p>
        </div>
        
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card border-start border-primary border-4 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="text-muted small">Total Expenses</div>
                                <div class="h3 mb-0">{{ number_format($stats['total_expenses'] ?? 0) }}</div>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="bi bi-receipt fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card border-start border-success border-4 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="text-muted small">Approved</div>
                                <div class="h3 mb-0">{{ number_format($stats['approved_expenses'] ?? 0) }}</div>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="bi bi-check-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card border-start border-warning border-4 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="text-muted small">Pending</div>
                                <div class="h3 mb-0">{{ number_format($stats['pending_expenses'] ?? 0) }}</div>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="bi bi-clock fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card border-start border-danger border-4 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="text-muted small">Rejected</div>
                                <div class="h3 mb-0">{{ number_format($stats['rejected_expenses'] ?? 0) }}</div>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="bi bi-x-circle fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Status Visualization -->
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title mb-4">Approval Status Distribution</h5>
                <div class="row">
                    <div class="col-md-8">
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex flex-column gap-3">
                            @php
                                $statuses = [
                                    'approved' => ['color' => '#28a745', 'icon' => 'bi-check-circle', 'label' => 'Approved'],
                                    'pending' => ['color' => '#ffc107', 'icon' => 'bi-clock', 'label' => 'Pending'],
                                    'rejected' => ['color' => '#dc3545', 'icon' => 'bi-x-circle', 'label' => 'Rejected'],
                                ];
                            @endphp
                            
                            @foreach($statuses as $status => $info)
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle me-3" style="width: 20px; height: 20px; background: {{ $info['color'] }}"></div>
                                <div class="flex-grow-1">
                                    <div class="fw-medium">{{ $info['label'] }}</div>
                                    <small class="text-muted">
                                        {{ number_format($stats[$status . '_expenses'] ?? 0) }} expenses
                                        @if($stats['total_expenses'] > 0)
                                            ({{ round(($stats[$status . '_expenses'] / $stats['total_expenses']) * 100, 1) }}%)
                                        @endif
                                    </small>
                                </div>
                                <div>
                                    <i class="{{ $info['icon'] }} text-{{ $status == 'approved' ? 'success' : ($status == 'pending' ? 'warning' : 'danger') }}"></i>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Real Testimonials from Recent Expenses -->
@if(isset($recentExpenses) && count($recentExpenses) > 0)
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Recent Expense Submissions</h2>
            <p class="text-muted lead">See what our users are tracking</p>
        </div>
        
        <div class="row g-4">
            @foreach($recentExpenses as $expense)
            <div class="col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="fw-bold mb-1">{{ $expense->user->name ?? 'User' }}</h6>
                                <small class="text-muted">
                                    @if($expense->category)
                                        <span class="badge" style="background: {{ $expense->category->color ?? '#6c757d' }}; color: white;">
                                            {{ $expense->category->name }}
                                        </span>
                                    @endif
                                </small>
                            </div>
                            <div class="text-end">
                                <div class="h5 fw-bold text-primary">₹{{ number_format($expense->amount, 2) }}</div>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($expense->date)->format('d M') }}
                                </small>
                            </div>
                        </div>
                        
                        <p class="card-text mb-3">{{ Str::limit($expense->description, 100) }}</p>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-{{ $expense->status == 'approved' ? 'success' : ($expense->status == 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($expense->status) }}
                            </span>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                {{ \Carbon\Carbon::parse($expense->created_at)->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="cta-section mt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="display-5 fw-bold mb-4">Ready to Streamline Your Expense Management?</h2>
                <p class="lead mb-4 opacity-90">
                    Join {{ number_format($stats['total_users'] ?? 0) }} users who trust ExpenseMaster for efficient expense tracking, 
                    approval workflows, and financial reporting.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg px-4 py-3">
                        <i class="bi bi-rocket-takeoff me-2"></i> Get Started
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-4 py-3">
                        <i class="bi bi-chat-dots me-2"></i> Schedule a Demo
                    </a>
                </div>
                <p class="mt-4 small opacity-75">
                    <i class="bi bi-shield-check me-1"></i>
                    Already tracking {{ number_format($stats['total_expenses'] ?? 0) }} expenses
                    <span class="mx-2">•</span>
                    <i class="bi bi-currency-rupee me-1"></i>
                    ₹{{ number_format($stats['total_amount'] ?? 0, 2) }} managed
                </p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status Chart
    const statusCtx = document.getElementById('statusChart')?.getContext('2d');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Approved', 'Pending', 'Rejected'],
                datasets: [{
                    data: [
                        {{ $stats['approved_expenses'] ?? 0 }},
                        {{ $stats['pending_expenses'] ?? 0 }},
                        {{ $stats['rejected_expenses'] ?? 0 }}
                    ],
                    backgroundColor: [
                        '#28a745',
                        '#ffc107',
                        '#dc3545'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                const total = {{ $stats['total_expenses'] ?? 1 }};
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scroll');
        } else {
            navbar.classList.remove('navbar-scroll');
        }
    });
    
    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.feature-card, .testimonial-card, .card').forEach(el => {
        observer.observe(el);
    });
});
</script>
@endpush