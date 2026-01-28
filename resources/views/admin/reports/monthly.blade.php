{{-- resources/views/admin/reports/monthly.blade.php --}}
@extends('admin.layout.app')

@section('title', 'Monthly Report')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Monthly Financial Report - {{ $selectedMonth }}</h3>
                    <div class="card-tools">
                        <form action="{{ route('admin.reports.monthly') }}" method="GET" class="form-inline">
                            <div class="form-group mr-2">
                                <select name="month" class="form-control">
                                    @foreach($months as $key => $name)
                                        <option value="{{ $key }}" {{ $month == $key ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mr-2">
                                <select name="year" class="form-control">
                                    @foreach(range(date('Y')-5, date('Y')+1) as $y)
                                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="card-body">
                    @if(isset($data) && $data)
                        <!-- Summary Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3 col-sm-6">
                                <div class="info-box bg-success">
                                    <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Income</span>
                                        <span class="info-box-number">₹{{ number_format($data->total_income, 2) }}</span>
                                        @if(isset($growth->income_growth))
                                        <div class="progress">
                                            <div class="progress-bar" style="width: {{ abs($growth->income_growth) }}%"></div>
                                        </div>
                                        <span class="progress-description">
                                            {{ $growth->income_growth >= 0 ? '+' : '' }}{{ number_format($growth->income_growth, 2) }}% from last month
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 col-sm-6">
                                <div class="info-box bg-danger">
                                    <span class="info-box-icon"><i class="fas fa-shopping-cart"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Expense</span>
                                        <span class="info-box-number">₹{{ number_format($data->total_expense, 2) }}</span>
                                        @if(isset($growth->expense_growth))
                                        <div class="progress">
                                            <div class="progress-bar" style="width: {{ abs($growth->expense_growth) }}%"></div>
                                        </div>
                                        <span class="progress-description">
                                            {{ $growth->expense_growth >= 0 ? '+' : '' }}{{ number_format($growth->expense_growth, 2) }}% from last month
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 col-sm-6">
                                <div class="info-box bg-info">
                                    <span class="info-box-icon"><i class="fas fa-balance-scale"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Net Balance</span>
                                        <span class="info-box-number">₹{{ number_format($data->net_balance, 2) }}</span>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 100%"></div>
                                        </div>
                                        <span class="progress-description">
                                            Income - Expense
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 col-sm-6">
                                <div class="info-box bg-warning">
                                    <span class="info-box-icon"><i class="fas fa-exchange-alt"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Transactions</span>
                                        <span class="info-box-number">{{ $data->total_transactions }}</span>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 100%"></div>
                                        </div>
                                        <span class="progress-description">
                                            Total this month
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Export Buttons -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="btn-group">
                                    <a href="{{ route('admin.reports.export.pdf', [
    'report_type' => 'monthly',
    'month' => $month,
    'year' => $year,
    'user_id' => $userId
]) }}" class="btn btn-danger">
                                        <i class="fas fa-file-pdf"></i> Export PDF
                                    </a>
                                    <a href="{{ route('admin.reports.exportMonthly', ['format' => 'excel', 'month' => $month, 'year' => $year]) }}" 
                                       class="btn btn-success">
                                        <i class="fas fa-file-excel"></i> Export Excel
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Category Breakdown -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Income by Category</h3>
                                    </div>
                                    <div class="card-body">
                                        @if($categoryBreakdown->income->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Category</th>
                                                        <th>Amount</th>
                                                        <th>Percentage</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($categoryBreakdown->income as $category)
                                                    <tr>
                                                        <td>{{ $category->name }}</td>
                                                        <td>₹{{ number_format($category->amount, 2) }}</td>
                                                        <td>
                                                            <div class="progress">
                                                                <div class="progress-bar bg-success" style="width: {{ $category->percentage }}%">
                                                                    {{ number_format($category->percentage, 1) }}%
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        @else
                                        <p class="text-muted">No income transactions for this month.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Expense by Category</h3>
                                    </div>
                                    <div class="card-body">
                                        @if($categoryBreakdown->expense->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Category</th>
                                                        <th>Amount</th>
                                                        <th>Percentage</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($categoryBreakdown->expense as $category)
                                                    <tr>
                                                        <td>{{ $category->name }}</td>
                                                        <td>₹{{ number_format($category->amount, 2) }}</td>
                                                        <td>
                                                            <div class="progress">
                                                                <div class="progress-bar bg-danger" style="width: {{ $category->percentage }}%">
                                                                    {{ number_format($category->percentage, 1) }}%
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        @else
                                        <p class="text-muted">No expense transactions for this month.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> No data available for the selected month.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection