@extends('employee.layout.app')

@section('title', 'Dashboard - Expense Management')

@push('styles')
<style>
    /* Statistics Cards */
    .stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        margin-bottom: 15px;
    }
    
    .icon-balance { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .icon-income { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .icon-expense { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
    .icon-budget { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .icon-pending { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); }

    /* Content Cards */
    .content-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        margin-bottom: 20px;
        height: 100%;
    }

    /* Quick Actions */
    .quick-action-btn {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px;
        background: #ffffff;
        transition: all 0.2s ease;
        text-align: left;
        width: 100%;
        color: #475569;
        margin-bottom: 12px;
        cursor: pointer;
    }

    .quick-action-btn:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    /* Chart Container */
    .chart-container {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 10px;
        min-height: 250px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    /* Recent Activity */
    .activity-item {
        padding: 12px 0;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: flex-start;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .icon-success { background: #d1fae5; color: #059669; }
    .icon-warning { background: #fef3c7; color: #d97706; }
    .icon-danger { background: #fee2e2; color: #dc2626; }
    .icon-info { background: #dbeafe; color: #2563eb; }

    /* Progress Bar */
    .budget-progress {
        height: 8px;
        border-radius: 4px;
        background: #e2e8f0;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 4px;
        transition: width 0.3s ease;
    }

    .fill-warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .fill-success { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .fill-danger { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }

    /* Chart Styles */
    .chart-bar {
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        height: 180px;
        margin-top: 20px;
    }

    .chart-column {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 40px;
    }

    .chart-bar-item {
        width: 30px;
        border-radius: 4px 4px 0 0;
        transition: height 0.3s ease;
        background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
    }

    .chart-label {
        margin-top: 8px;
        font-size: 12px;
        color: #64748b;
    }

    .chart-value {
        font-size: 10px;
        color: #475569;
        margin-bottom: 2px;
    }

    /* Responsive Design */
    @media (max-width: 767px) {
        .header-section {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 15px;
        }
        
        .chart-container {
            min-height: 200px;
        }
        
        .chart-bar {
            height: 150px;
        }
        
        .quick-action-btn {
            flex-direction: column;
            text-align: center;
            padding: 20px 15px;
        }
        
        .quick-action-btn i {
            margin-right: 0;
            margin-bottom: 10px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Welcome Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 header-section">
        <div>
            <h1 class="h3 fw-bold mb-2">Welcome back, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-muted mb-0" id="greetingMessage">
                <!-- Greeting will be updated by JavaScript -->
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('employee.expenses.create') }}" class="btn btn-primary d-flex align-items-center">
                <i class="fa-solid fa-plus-circle me-2"></i> 
                <span class="d-none d-md-inline">Add Expense</span>
                <span class="d-inline d-md-none">Add</span>
            </a>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="row mb-4 g-3">
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="stat-card">
                <div class="stat-icon icon-balance">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <h6 class="text-muted mb-2">Total Balance</h6>
                <h4 class="fw-bold mb-2" id="totalBalance">₹0</h4>
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-arrow-up text-success me-1"></i>
                    <small class="text-success fw-medium" id="balanceGrowth">+0%</small>
                    <small class="text-muted ms-2 d-none d-sm-inline">from last month</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="stat-card">
                <div class="stat-icon icon-income">
                    <i class="fa-solid fa-arrow-down"></i>
                </div>
                <h6 class="text-muted mb-2">Monthly Income</h6>
                <h4 class="fw-bold mb-2" id="monthlyIncome">₹0</h4>
                <small class="text-muted">Current month</small>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="stat-card">
                <div class="stat-icon icon-expense">
                    <i class="fa-solid fa-arrow-up"></i>
                </div>
                <h6 class="text-muted mb-2">Monthly Expenses</h6>
                <h4 class="fw-bold mb-2" id="monthlyExpenses">₹0</h4>
                <small class="text-muted">Current month</small>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="stat-card">
                <div class="stat-icon icon-pending">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <h6 class="text-muted mb-2">Pending Approvals</h6>
                <h4 class="fw-bold mb-2" id="pendingApprovals">0</h4>
                <small class="text-muted">Awaiting approval</small>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="row g-3">
        <!-- Left Column - Charts & Recent Activity -->
        <div class="col-lg-8">
            <!-- Expense Chart -->
            <div class="content-card">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 gap-2">
                    <h5 class="fw-bold mb-0">Monthly Expense Analysis</h5>
                    <select class="form-select form-select-sm" id="chartPeriod" style="width: auto; max-width: 200px;">
                        <option value="30">Last 30 days</option>
                        <option value="60">Last 60 days</option>
                        <option value="90">Last 90 days</option>
                    </select>
                </div>
                <div class="chart-container" id="expenseChart">
                    <!-- Chart will be rendered here by JavaScript -->
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Recent Activity</h5>
                    <a href="#" class="text-primary text-decoration-none small">View All</a>
                </div>
                <div id="recentActivity">
                    <!-- Activity items will be populated by JavaScript -->
                </div>
            </div>
        </div>

        <!-- Right Column - Quick Actions & Budget -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="content-card mb-3">
                <h5 class="fw-bold mb-3">Quick Actions</h5>
                <div>
                    <a href="#" class="quick-action-btn d-flex align-items-center text-decoration-none">
                        <i class="fa-solid fa-plus-circle me-3 text-primary"></i>
                        <div class="text-start">
                            <div class="fw-medium">Add New Expense</div>
                            <small class="text-muted d-none d-md-block">Record a new expense</small>
                        </div>
                    </a>
                    <button class="quick-action-btn d-flex align-items-center" onclick="generateReport()">
                        <i class="fa-solid fa-file-pdf me-3 text-danger"></i>
                        <div class="text-start">
                            <div class="fw-medium">Generate Report</div>
                            <small class="text-muted d-none d-md-block">Export monthly report</small>
                        </div>
                    </button>
                    <a href="#" class="quick-action-btn d-flex align-items-center text-decoration-none">
                        <i class="fa-solid fa-chart-pie me-3 text-success"></i>
                        <div class="text-start">
                            <div class="fw-medium">View Analytics</div>
                            <small class="text-muted d-none d-md-block">Detailed insights</small>
                        </div>
                    </a>
                    <a href="#" class="quick-action-btn d-flex align-items-center text-decoration-none">
                        <i class="fa-solid fa-gear me-3 text-warning"></i>
                        <div class="text-start">
                            <div class="fw-medium">Budget Settings</div>
                            <small class="text-muted d-none d-md-block">Manage monthly budget</small>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Budget Overview -->
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Budget Overview</h5>
                    <span class="badge bg-primary" id="currentMonth">
                        {{ date('F') }}
                    </span>
                </div>
                <div id="budgetOverview">
                    <!-- Budget items will be populated by JavaScript -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize dashboard with hardcoded data
    initDashboard();
    
    // Event Listeners
    document.getElementById('chartPeriod').addEventListener('change', function() {
        updateChart(this.value);
    });
    
    // Initialize dashboard
    function initDashboard() {
        // Update greeting based on time of day
        updateGreeting();
        
        // Load all dashboard data
        loadDashboardStats();
        loadExpenseChart();
        loadRecentActivity();
        loadBudgetOverview();
        
        // Animate number counting
        animateNumbers();
    }
    
    // Update greeting message
    function updateGreeting() {
        const hour = new Date().getHours();
        let greeting = '';
        
        if (hour < 12) {
            greeting = 'Good morning! Have a productive day.';
        } else if (hour < 17) {
            greeting = 'Good afternoon! Keep up the good work.';
        } else {
            greeting = 'Good evening! Time to wrap up your day.';
        }
        
        document.getElementById('greetingMessage').textContent = greeting;
    }
    
    // Load Dashboard Statistics with hardcoded data
    function loadDashboardStats() {
        const stats = {
            totalBalance: 78500,
            balanceGrowth: 12.5,
            monthlyIncome: 125000,
            monthlyExpenses: 46500,
            pendingApprovals: 3
        };
        
        // Update DOM elements
        document.getElementById('totalBalance').textContent = '₹' + formatNumber(stats.totalBalance);
        document.getElementById('balanceGrowth').textContent = '+' + stats.balanceGrowth + '%';
        document.getElementById('monthlyIncome').textContent = '₹' + formatNumber(stats.monthlyIncome);
        document.getElementById('monthlyExpenses').textContent = '₹' + formatNumber(stats.monthlyExpenses);
        document.getElementById('pendingApprovals').textContent = stats.pendingApprovals;
    }
    
    // Load Expense Chart with hardcoded data
    function loadExpenseChart() {
        const chartData = {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            values: [8500, 9200, 7800, 10500, 8800, 11200],
            categories: [
                { name: 'Food', amount: 12500, percentage: 35, color: '#ef4444' },
                { name: 'Travel', amount: 9800, percentage: 27, color: '#3b82f6' },
                { name: 'Shopping', amount: 6800, percentage: 19, color: '#8b5cf6' }
            ]
        };
        
        renderChart(chartData);
    }
    
    // Render Chart
    function renderChart(data) {
        const chartContainer = document.getElementById('expenseChart');
        const maxValue = Math.max(...data.values);
        
        chartContainer.innerHTML = `
            <div class="w-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Expense Trend (6 months)</h6>
                    <small class="text-muted">Total: ₹${formatNumber(data.values.reduce((a, b) => a + b, 0))}</small>
                </div>
                
                <div class="chart-bar">
                    ${data.labels.map((label, index) => {
                        const height = (data.values[index] / maxValue) * 100;
                        return `
                            <div class="chart-column">
                                <div class="chart-value">₹${formatNumber(data.values[index])}</div>
                                <div class="chart-bar-item" style="height: ${height}%"></div>
                                <div class="chart-label">${label}</div>
                            </div>
                        `;
                    }).join('')}
                </div>
                
                <div class="row mt-4">
                    ${data.categories.map(category => `
                        <div class="col-md-4 mb-3">
                            <div class="p-3 bg-light rounded">
                                <small class="d-block text-muted">${category.name}</small>
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>₹${formatNumber(category.amount)}</strong>
                                    <small class="text-muted">${category.percentage}%</small>
                                </div>
                                <div class="progress mt-1" style="height: 5px;">
                                    <div class="progress-bar" style="width: ${category.percentage}%; background-color: ${category.color}"></div>
                                </div>
                            </div>
                        </div>
                    `).join('')}
                </div>
                
                <small class="text-muted d-block text-center mt-3">Showing top expense categories</small>
            </div>
        `;
    }
    
    // Update Chart based on period
    function updateChart(days) {
        // Different hardcoded data for different periods
        const chartData = {
            30: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                values: [2800, 3200, 2100, 3500],
                categories: [
                    { name: 'Food', amount: 6800, percentage: 42, color: '#ef4444' },
                    { name: 'Transport', amount: 3200, percentage: 20, color: '#3b82f6' },
                    { name: 'Entertainment', amount: 2100, percentage: 13, color: '#8b5cf6' }
                ]
            },
            60: {
                labels: ['Jan', 'Feb'],
                values: [12500, 9800],
                categories: [
                    { name: 'Food', amount: 12500, percentage: 35, color: '#ef4444' },
                    { name: 'Travel', amount: 9800, percentage: 27, color: '#3b82f6' },
                    { name: 'Shopping', amount: 6800, percentage: 19, color: '#8b5cf6' }
                ]
            },
            90: {
                labels: ['Q1', 'Q2', 'Q3'],
                values: [26500, 29300, 24800],
                categories: [
                    { name: 'Food', amount: 36500, percentage: 38, color: '#ef4444' },
                    { name: 'Travel', amount: 25800, percentage: 27, color: '#3b82f6' },
                    { name: 'Utilities', amount: 18300, percentage: 19, color: '#8b5cf6' }
                ]
            }
        };
        
        renderChart(chartData[days] || chartData[30]);
    }
    
    // Load Recent Activity with hardcoded data
    function loadRecentActivity() {
        const activities = [
            {
                type: 'approved',
                title: 'Expense Approved',
                description: '"Team Lunch" expense of ₹2,500 has been approved',
                amount: 2500,
                time: '2 hours ago'
            },
            {
                type: 'submitted',
                title: 'Expense Submitted',
                description: '"Taxi Fare" expense of ₹850 submitted for approval',
                amount: 850,
                time: 'Yesterday'
            },
            {
                type: 'report',
                title: 'Report Generated',
                description: 'Monthly expense report for November generated',
                time: '2 days ago'
            },
            {
                type: 'rejected',
                title: 'Expense Rejected',
                description: '"Office Supplies" expense of ₹3,200 was rejected',
                amount: 3200,
                time: '3 days ago'
            }
        ];
        
        const activityContainer = document.getElementById('recentActivity');
        
        activityContainer.innerHTML = activities.map(activity => `
            <div class="activity-item">
                <div class="activity-icon ${getActivityIconClass(activity.type)}">
                    <i class="${getActivityIcon(activity.type)}"></i>
                </div>
                <div class="grow">
                    <div class="d-flex flex-column flex-sm-row justify-content-between mb-1">
                        <strong>${activity.title}</strong>
                        <small class="text-muted mt-1 mt-sm-0">${activity.time}</small>
                    </div>
                    <p class="mb-0">${activity.description}</p>
                    ${activity.amount ? `<small class="text-muted">Amount: ₹${formatNumber(activity.amount)}</small>` : ''}
                </div>
            </div>
        `).join('');
    }
    
    // Load Budget Overview with hardcoded data
    function loadBudgetOverview() {
        const budgets = [
            {
                category: 'Monthly Budget',
                total: 50000,
                used: 42500,
                percentage: 85
            },
            {
                category: 'Travel Budget',
                total: 15000,
                used: 6750,
                percentage: 45
            },
            {
                category: 'Food Budget',
                total: 8000,
                used: 7360,
                percentage: 92
            }
        ];
        
        const budgetContainer = document.getElementById('budgetOverview');
        
        budgetContainer.innerHTML = budgets.map(budget => `
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">${budget.category}</span>
                    <span class="fw-bold">₹${formatNumber(budget.total)}</span>
                </div>
                <div class="budget-progress">
                    <div class="progress-fill ${getProgressFillClass(budget.percentage)}" style="width: ${budget.percentage}%"></div>
                </div>
                <div class="d-flex justify-content-between mt-1">
                    <small class="text-muted">Used: ₹${formatNumber(budget.used)}</small>
                    <small class="fw-medium text-${getProgressTextClass(budget.percentage)}">${budget.percentage}% used</small>
                </div>
            </div>
        `).join('');
    }
    
    // Animate numbers counting up
    function animateNumbers() {
        const elements = document.querySelectorAll('#totalBalance, #monthlyIncome, #monthlyExpenses');
        
        elements.forEach(element => {
            const text = element.textContent;
            const value = parseInt(text.replace('₹', '').replace(/,/g, ''));
            const duration = 2000; // 2 seconds
            const steps = 60;
            const increment = value / steps;
            let current = 0;
            let step = 0;
            
            const timer = setInterval(() => {
                current += increment;
                step++;
                
                if (step >= steps) {
                    current = value;
                    clearInterval(timer);
                }
                
                element.textContent = '₹' + formatNumber(Math.floor(current));
            }, duration / steps);
        });
        
        // Animate pending approvals
        const pendingElement = document.getElementById('pendingApprovals');
        const pendingValue = parseInt(pendingElement.textContent);
        const duration = 1000;
        const steps = 30;
        const increment = pendingValue / steps;
        let current = 0;
        let step = 0;
        
        const pendingTimer = setInterval(() => {
            current += increment;
            step++;
            
            if (step >= steps) {
                current = pendingValue;
                clearInterval(pendingTimer);
            }
            
            pendingElement.textContent = Math.floor(current);
        }, duration / steps);
    }
    
    // Helper Functions
    function formatNumber(number) {
        return new Intl.NumberFormat('en-IN').format(number);
    }
    
    function getActivityIcon(type) {
        const icons = {
            'approved': 'fa-check',
            'submitted': 'fa-clock',
            'rejected': 'fa-times',
            'report': 'fa-paper-plane',
            'payment': 'fa-money-bill',
            'reminder': 'fa-bell'
        };
        return icons[type] || 'fa-info-circle';
    }
    
    function getActivityIconClass(type) {
        const classes = {
            'approved': 'icon-success',
            'submitted': 'icon-warning',
            'rejected': 'icon-danger',
            'report': 'icon-info',
            'payment': 'icon-success',
            'reminder': 'icon-warning'
        };
        return classes[type] || 'icon-info';
    }
    
    function getProgressFillClass(percentage) {
        if (percentage < 50) return 'fill-success';
        if (percentage < 80) return 'fill-warning';
        return 'fill-danger';
    }
    
    function getProgressTextClass(percentage) {
        if (percentage < 50) return 'success';
        if (percentage < 80) return 'warning';
        return 'danger';
    }
    
    // Action Functions
    function generateReport() {
        // Simulate report generation
        const reportBtn = document.querySelector('.quick-action-btn:nth-child(2)');
        const originalText = reportBtn.querySelector('.fw-medium').textContent;
        const originalIcon = reportBtn.querySelector('i');
        
        // Show loading state
        reportBtn.querySelector('.fw-medium').textContent = 'Generating...';
        originalIcon.className = 'fa-solid fa-spinner fa-spin me-3 text-danger';
        reportBtn.disabled = true;
        
        // Simulate API call
        setTimeout(() => {
            // Success state
            reportBtn.querySelector('.fw-medium').textContent = 'Report Generated!';
            originalIcon.className = 'fa-solid fa-check me-3 text-success';
            
            // Download simulation
            setTimeout(() => {
                alert('Report downloaded successfully!');
                
                // Reset button
                reportBtn.querySelector('.fw-medium').textContent = originalText;
                originalIcon.className = 'fa-solid fa-file-pdf me-3 text-danger';
                reportBtn.disabled = false;
            }, 500);
        }, 2000);
    }
    
    // Simulate real-time updates
    setInterval(() => {
        // Randomly update pending approvals (simulating real updates)
        const currentPending = parseInt(document.getElementById('pendingApprovals').textContent);
        const randomChange = Math.random() > 0.7 ? 1 : (Math.random() > 0.3 ? -1 : 0);
        const newPending = Math.max(0, currentPending + randomChange);
        
        if (newPending !== currentPending) {
            document.getElementById('pendingApprovals').textContent = newPending;
            
            // Add notification effect
            const pendingElement = document.getElementById('pendingApprovals');
            pendingElement.parentElement.classList.add('p-2');
            setTimeout(() => {
                pendingElement.parentElement.classList.remove('p-2');
            }, 300);
        }
    }, 10000); // Update every 10 seconds
});
</script>
@endpush