<?php
// app/Services/ReportService.php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Category;
use App\Models\Budget;
use App\Models\Report;
use App\Models\ReportLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportService
{
    /**
     * Get monthly summary
     */
    public function monthlySummary($month, $year, $userId = null)
    {
        try {
            $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth();
            
            $query = Transaction::whereBetween('Date', [$startDate, $endDate]);
            
            if ($userId) {
                $query->where('UserID', $userId);
            }
            
            $totalIncome = (clone $query)->where('Type', 'Income')->sum('Amount');
            $totalExpense = (clone $query)->where('Type', 'Expense')->sum('Amount');
            $totalTransactions = $query->count();
            
            // Get daily breakdown
            $dailyData = $query->select(
                DB::raw('DATE(Date) as date'),
                DB::raw('SUM(CASE WHEN Type = "Income" THEN Amount ELSE 0 END) as income'),
                DB::raw('SUM(CASE WHEN Type = "Expense" THEN Amount ELSE 0 END) as expense')
            )->groupBy(DB::raw('DATE(Date)'))
             ->orderBy('date')
             ->get();
            
            // Get category breakdown
            $categoryData = $query->select(
                'categories.CategoryName',
                'categories.Type',
                DB::raw('SUM(transactions.Amount) as total'),
                DB::raw('COUNT(transactions.TransactionID) as count')
            )
            ->join('categories', 'transactions.CategoryID', '=', 'categories.CategoryID')
            ->groupBy('categories.CategoryID', 'categories.CategoryName', 'categories.Type')
            ->orderBy('total', 'desc')
            ->get();
            
            return (object) [
                'total_income' => $totalIncome,
                'total_expense' => $totalExpense,
                'net_balance' => $totalIncome - $totalExpense,
                'total_transactions' => $totalTransactions,
                'average_transaction' => $totalTransactions > 0 ? ($totalIncome + $totalExpense) / $totalTransactions : 0,
                'daily_data' => $dailyData,
                'category_data' => $categoryData,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'month' => $month,
                'year' => $year,
            ];
        } catch (\Exception $e) {
            return (object) [
                'total_income' => 0,
                'total_expense' => 0,
                'net_balance' => 0,
                'total_transactions' => 0,
                'average_transaction' => 0,
                'daily_data' => collect(),
                'category_data' => collect(),
                'start_date' => null,
                'end_date' => null,
                'month' => $month,
                'year' => $year,
            ];
        }
    }
    
    /**
     * Get category-wise summary
     */
    public function categoryWiseSummary($startDate, $endDate, $userId = null)
    {
        try {
            $query = DB::table('categories')
                ->select(
                    'categories.CategoryID as id',
                    'categories.CategoryName as name',
                    'categories.Type as type',
                    DB::raw('COALESCE(SUM(transactions.Amount), 0) as total_amount'),
                    DB::raw('COUNT(transactions.TransactionID) as transaction_count'),
                    DB::raw('COALESCE(AVG(transactions.Amount), 0) as average_amount')
                )
                ->leftJoin('transactions', function($join) use ($startDate, $endDate, $userId) {
                    $join->on('categories.CategoryID', '=', 'transactions.CategoryID')
                         ->whereBetween('transactions.Date', [$startDate, $endDate]);
                    
                    if ($userId) {
                        $join->where('transactions.UserID', $userId);
                    }
                })
                ->groupBy('categories.CategoryID', 'categories.CategoryName', 'categories.Type')
                ->orderBy('total_amount', 'desc');
            
            $categories = $query->get();
            
            // Calculate percentages
            $totalIncome = $categories->where('type', 'Income')->sum('total_amount');
            $totalExpense = $categories->where('type', 'Expense')->sum('total_amount');
            
            $categories->each(function($category) use ($totalIncome, $totalExpense) {
                $total = $category->type == 'Income' ? $totalIncome : $totalExpense;
                $category->percentage = $total > 0 ? round(($category->total_amount / $total) * 100, 2) : 0;
            });
            
            return $categories;
        } catch (\Exception $e) {
            return collect();
        }
    }
    
    /**
     * Get custom report data
     */
    public function customReport($filters)
    {
        try {
            $query = Transaction::with(['category', 'user']);
            
            if (!empty($filters['start_date'])) {
                $query->whereDate('Date', '>=', $filters['start_date']);
            }
            
            if (!empty($filters['end_date'])) {
                $query->whereDate('Date', '<=', $filters['end_date']);
            }
            
            if (!empty($filters['type'])) {
                $query->where('Type', $filters['type']);
            }
            
            if (!empty($filters['category_id'])) {
                $query->where('CategoryID', $filters['category_id']);
            }
            
            if (!empty($filters['user_id'])) {
                $query->where('UserID', $filters['user_id']);
            }
            
            if (!empty($filters['min_amount'])) {
                $query->where('Amount', '>=', $filters['min_amount']);
            }
            
            if (!empty($filters['max_amount'])) {
                $query->where('Amount', '<=', $filters['max_amount']);
            }
            
            if (!empty($filters['payment_method'])) {
                $query->where('PaymentMethod', 'like', '%' . $filters['payment_method'] . '%');
            }
            
            $transactions = $query->orderBy('Date', 'desc')->get();
            
            // Calculate summary
            $summary = [
                'total_income' => $transactions->where('Type', 'Income')->sum('Amount'),
                'total_expense' => $transactions->where('Type', 'Expense')->sum('Amount'),
                'net_balance' => $transactions->where('Type', 'Income')->sum('Amount') - 
                               $transactions->where('Type', 'Expense')->sum('Amount'),
                'total_transactions' => $transactions->count(),
                'average_amount' => $transactions->avg('Amount') ?: 0,
            ];
            
            return (object) [
                'transactions' => $transactions,
                'summary' => $summary,
                'filters' => $filters,
            ];
        } catch (\Exception $e) {
            return (object) [
                'transactions' => collect(),
                'summary' => [
                    'total_income' => 0,
                    'total_expense' => 0,
                    'net_balance' => 0,
                    'total_transactions' => 0,
                    'average_amount' => 0,
                ],
                'filters' => $filters,
            ];
        }
    }
    
    /**
     * Get budget alert report
     */
    public function budgetAlertReport($userId = null)
    {
        try {
            $currentMonth = Carbon::now()->format('m');
            $currentYear = Carbon::now()->format('Y');
            
            $query = Budget::where('month', $currentMonth)
                ->where('year', $currentYear);
            
            if ($userId) {
                $query->where('UserID', $userId);
            }
            
            $budgets = $query->get();
            
            // Calculate spent amount and percentage
            $budgets->each(function($budget) {
                $spent = Transaction::where('UserID', $budget->UserID)
                    ->where('Type', 'Expense')
                    ->whereMonth('Date', $budget->month)
                    ->whereYear('Date', $budget->year)
                    ->sum('Amount');
                
                $budget->spent = $spent;
                $budget->percentage_used = $budget->monthly_limit > 0 ? ($spent / $budget->monthly_limit) * 100 : 0;
                $budget->remaining = $budget->monthly_limit - $spent;
                $budget->status = $budget->percentage_used >= 90 ? 'critical' : 
                                ($budget->percentage_used >= 80 ? 'warning' : 'normal');
            });
            
            // Filter only those with alerts (over 80%)
            return $budgets->filter(function($budget) {
                return $budget->percentage_used >= 80;
            })->sortByDesc('percentage_used');
        } catch (\Exception $e) {
            return collect();
        }
    }
    
    /**
     * Get yearly summary
     */
    public function yearlySummary($year, $userId = null)
    {
        try {
            $months = [];
            
            for ($month = 1; $month <= 12; $month++) {
                $monthData = $this->monthlySummary($month, $year, $userId);
                $months[] = (object) [
                    'month' => $month,
                    'month_name' => Carbon::createFromDate($year, $month, 1)->format('F'),
                    'monthly_income' => $monthData->total_income,
                    'monthly_expense' => $monthData->total_expense,
                    'monthly_balance' => $monthData->net_balance,
                    'total_transactions' => $monthData->total_transactions,
                ];
            }
            
            $totalIncome = collect($months)->sum('monthly_income');
            $totalExpense = collect($months)->sum('monthly_expense');
            $totalBalance = collect($months)->sum('monthly_balance');
            
            return (object) [
                'year' => $year,
                'months' => collect($months),
                'total_income' => $totalIncome,
                'total_expense' => $totalExpense,
                'total_balance' => $totalBalance,
                'average_monthly_income' => $totalIncome / 12,
                'average_monthly_expense' => $totalExpense / 12,
                'average_monthly_balance' => $totalBalance / 12,
            ];
        } catch (\Exception $e) {
            return (object) [
                'year' => $year,
                'months' => collect(),
                'total_income' => 0,
                'total_expense' => 0,
                'total_balance' => 0,
                'average_monthly_income' => 0,
                'average_monthly_expense' => 0,
                'average_monthly_balance' => 0,
            ];
        }
    }
    
    /**
     * Get report statistics
     */
    public function getReportStatistics($userId = null)
    {
        try {
            $query = Report::query();
            
            if ($userId) {
                $query->where('UserID', $userId);
            }
            
            return [
                'total_reports' => $query->count(),
                'pending_reports' => $query->whereNull('file_path')->count(),
                'completed_reports' => $query->whereNotNull('file_path')->count(),
                'reports_today' => $query->whereDate('created_at', Carbon::today())->count(),
                'pdf_reports' => $query->where('format', 'pdf')->count(),
                'excel_reports' => $query->where('format', 'excel')->count(),
            ];
        } catch (\Exception $e) {
            return [
                'total_reports' => 0,
                'pending_reports' => 0,
                'completed_reports' => 0,
                'reports_today' => 0,
                'pdf_reports' => 0,
                'excel_reports' => 0,
            ];
        }
    }
    
    /**
     * Log report generation
     */
    public function logReportGeneration($data)
    {
        try {
            return ReportLog::create([
                'report_type' => $data['report_type'] ?? 'unknown',
                'generated_by' => $data['generated_by'] ?? null,
                'status' => $data['status'] ?? 'generated',
                'parameters' => $data['filters'] ?? [],
                'format' => $data['format'] ?? null,
                'report_id' => $data['report_id'] ?? null,
                'generated_at' => now(),
            ]);
        } catch (\Exception $e) {
            return null;
        }
    }
}