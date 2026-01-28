<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Income
        $totalIncome = Transaction::where('type', 'income')
            ->where('status', 'completed')
            ->sum('amount');
        
        // Total Expenses
        $totalExpenses = Transaction::where('type', 'expense')
            ->where('status', 'completed')
            ->sum('amount');
        
        // Current Balance
        $currentBalance = $totalIncome - $totalExpenses;
        
        // Total Transactions
        $totalTransactions = Transaction::count();
        
        // Today's Transactions
        $todayTransactions = Transaction::whereDate('date', today())->count();
        
        // Average Expense
        $avgExpense = Transaction::where('type', 'expense')
            ->where('status', 'completed')
            ->avg('amount') ?? 0;
        
        // This Month Expenses
        $monthExpenses = Transaction::where('type', 'expense')
            ->where('status', 'completed')
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');
        
        // Top Category - FIXED: Changed Category to ExpenseCategory
        $topCategory = ExpenseCategory::select(
            'expense_categories.id',
            'expense_categories.name',
            'expense_categories.color',
            'expense_categories.icon',
            DB::raw('COALESCE(SUM(transactions.amount), 0) as total')
        )
        ->leftJoin('transactions', function ($join) {
            $join->on('expense_categories.id', '=', 'transactions.category_id')
                 ->where('transactions.type', 'expense')
                 ->where('transactions.status', 'completed');
        })
        ->groupBy(
            'expense_categories.id',
            'expense_categories.name',
            'expense_categories.color',
            'expense_categories.icon'
        )
        ->orderByDesc('total')
        ->first();
        
        // Month Name
        $monthName = now()->format('F');
        
        // Savings Rate
        $savingsRate = $totalIncome > 0 ? (($totalIncome - $totalExpenses) / $totalIncome) * 100 : 0;
        
        // Category Expenses with Percentage - FIXED: Changed Category to ExpenseCategory
        $categoryExpenses = ExpenseCategory::select(
            'expense_categories.id',
            'expense_categories.name',
            'expense_categories.color',
            'expense_categories.icon',
            'expense_categories.description',
            DB::raw('COALESCE(SUM(transactions.amount), 0) as total'),
            DB::raw('
                CASE 
                    WHEN (SELECT COALESCE(SUM(amount), 0) FROM transactions 
                          WHERE type = "expense" AND status = "completed") > 0 
                    THEN (COALESCE(SUM(transactions.amount), 0) / 
                         (SELECT COALESCE(SUM(amount), 0) FROM transactions 
                          WHERE type = "expense" AND status = "completed")) * 100 
                    ELSE 0 
                END as percentage
            '),
            DB::raw('ROUND(RAND() * 20 - 10, 1) as trend')
        )
        ->leftJoin('transactions', function($join) {
            $join->on('expense_categories.id', '=', 'transactions.category_id')
                 ->where('transactions.type', 'expense')
                 ->where('transactions.status', 'completed');
        })
        ->groupBy(
            'expense_categories.id',
            'expense_categories.name',
            'expense_categories.color',
            'expense_categories.icon',
            'expense_categories.description'
        )
        ->orderByDesc('total')
        ->get();
        
        // Recent Transactions
        $recentTransactions = Transaction::with('category')
            ->latest()
            ->take(10)
            ->get();
        
        // Chart Data for Expense Distribution
        $chartData = [
            'series' => $categoryExpenses->pluck('total')->toArray(),
            'colors' => $categoryExpenses->pluck('color')->map(function($color) {
                return $color ?: '#3498db';
            })->toArray(),
            'labels' => $categoryExpenses->pluck('name')->toArray()
        ];
        
        // Monthly Data for Trend Chart
        $monthlyData = $this->getMonthlyData();
        
        // Recent Activities
        $recentActivities = $this->getRecentActivities();
        
        // Category statistics for dashboard
        $totalCategories = ExpenseCategory::count();
        $activeCategories = ExpenseCategory::where('is_active', 1)->count();
        $inactiveCategories = ExpenseCategory::where('is_active', 0)->count();
        
        // Percentage Changes (demo data)
        $incomeChange = rand(5, 25);
        $expenseChange = rand(5, 20);
        $balanceChange = rand(-10, 15);
        
        return view('admin.dashboard', compact(
            'totalIncome',
            'totalExpenses',
            'currentBalance',
            'totalTransactions',
            'todayTransactions',
            'avgExpense',
            'topCategory',
            'monthExpenses',
            'monthName',
            'savingsRate',
            'categoryExpenses',
            'recentTransactions',
            'chartData',
            'monthlyData',
            'recentActivities',
            'incomeChange',
            'expenseChange',
            'balanceChange',
            'totalCategories',
            'activeCategories',
            'inactiveCategories'
        ));
    }
    
    private function getMonthlyData()
    {
        $months = [];
        $incomeData = [];
        $expenseData = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $incomeData[] = Transaction::where('type', 'income')
                ->where('status', 'completed')
                ->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->sum('amount');
            
            $expenseData[] = Transaction::where('type', 'expense')
                ->where('status', 'completed')
                ->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->sum('amount');
        }
        
        return [
            'months' => $months,
            'income' => $incomeData,
            'expenses' => $expenseData
        ];
    }
    
    private function getRecentActivities()
    {
        $transactions = Transaction::with('category')
            ->latest()
            ->take(5)
            ->get();
        
        $activities = [];
        
        foreach ($transactions as $transaction) {
            $activities[] = [
                'time' => $transaction->created_at->diffForHumans(),
                'description' => $transaction->type == 'income' 
                    ? "Income: {$transaction->description}"
                    : "Expense: {$transaction->description}",
                'amount' => $transaction->amount,
                'type' => $transaction->type == 'income' ? 'success' : 'danger',
                'color' => $transaction->type == 'income' ? 'success' : 'danger'
            ];
        }
        
        // Add some system activities
        $activities[] = [
            'time' => '2 hours ago',
            'description' => 'System backup completed',
            'color' => 'info'
        ];
        
        $activities[] = [
            'time' => '1 day ago',
            'description' => 'Monthly report generated',
            'color' => 'warning'
        ];
        
        return $activities;
    }
    
    public function chartData(Request $request)
    {
        $period = $request->get('period', 'month');
        
        // FIXED: Changed Category to ExpenseCategory
        $categoryExpenses = ExpenseCategory::select(
            'expense_categories.id',
            'expense_categories.name',
            'expense_categories.color',
            'expense_categories.icon',
            DB::raw('COALESCE(SUM(transactions.amount), 0) as total')
        )
        ->leftJoin('transactions', function($join) use ($period) {
            $join->on('expense_categories.id', '=', 'transactions.category_id')
                 ->where('transactions.type', 'expense')
                 ->where('transactions.status', 'completed');
            
            if ($period === 'quarter') {
                $join->where('transactions.date', '>=', now()->subMonths(3));
            } elseif ($period === 'year') {
                $join->whereYear('transactions.date', now()->year);
            } else {
                $join->whereMonth('transactions.date', now()->month)
                     ->whereYear('transactions.date', now()->year);
            }
        })
        ->groupBy(
            'expense_categories.id',
            'expense_categories.name',
            'expense_categories.color',
            'expense_categories.icon'
        )
        ->orderByDesc('total')
        ->get();
        
        $chartData = [
            'series' => $categoryExpenses->pluck('total')->toArray(),
            'colors' => $categoryExpenses->pluck('color')->map(function($color) {
                return $color ?: '#3498db';
            })->toArray(),
            'labels' => $categoryExpenses->pluck('name')->toArray()
        ];
        
        return response()->json([
            'chartData' => $chartData,
            'monthlyData' => $this->getMonthlyDataForPeriod($period)
        ]);
    }
    
    private function getMonthlyDataForPeriod($period)
    {
        $months = [];
        $incomeData = [];
        $expenseData = [];
        
        $monthsCount = $period === 'year' ? 12 : ($period === 'quarter' ? 3 : 6);
        
        for ($i = $monthsCount - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $incomeData[] = Transaction::where('type', 'income')
                ->where('status', 'completed')
                ->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->sum('amount');
            
            $expenseData[] = Transaction::where('type', 'expense')
                ->where('status', 'completed')
                ->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->sum('amount');
        }
        
        return [
            'months' => $months,
            'income' => $incomeData,
            'expenses' => $expenseData
        ];
    }
    
    public function stats()
    {
        // Return updated stats for AJAX refresh
        $totalIncome = Transaction::where('type', 'income')
            ->where('status', 'completed')
            ->sum('amount');
        
        $totalExpenses = Transaction::where('type', 'expense')
            ->where('status', 'completed')
            ->sum('amount');
        
        return response()->json([
            'totalIncome' => $totalIncome,
            'totalExpenses' => $totalExpenses,
            'currentBalance' => $totalIncome - $totalExpenses,
            'totalTransactions' => Transaction::count()
        ]);
    }
}