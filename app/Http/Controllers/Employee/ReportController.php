<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display reports and analytics
     */
 public function index()
{
    $userId = Auth::id();
    
    // Get current date for calculations
    $currentMonth = Carbon::now()->format('F Y');
    
    // Initialize empty arrays to ensure they're never null
    $stats = [
        'total_amount' => 0,
        'current_month_count' => 0,
        'pending_count' => 0,
        'average_expense' => 0,
        'current_month_amount' => 0,
        'total_expenses' => 0,
        'approved_count' => 0,
        'rejected_count' => 0,
        'paid_count' => 0,
    ];
    
    // Calculate stats only if user has expenses
    $hasExpenses = Expense::where('user_id', $userId)->exists();
    
    if ($hasExpenses) {
        // Overall Statistics
        $totalAmount = Expense::where('user_id', $userId)->sum('amount');
        $totalExpenses = Expense::where('user_id', $userId)->count();
        $averageExpense = $totalExpenses > 0 ? $totalAmount / $totalExpenses : 0;
        
        // Current Month Statistics
        $currentMonthStart = Carbon::now()->startOfMonth();
        $currentMonthEnd = Carbon::now()->endOfMonth();
        
        $currentMonthCount = Expense::where('user_id', $userId)
            ->whereBetween('date', [$currentMonthStart, $currentMonthEnd])
            ->count();
            
        $pendingCount = Expense::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();
            
        $currentMonthAmount = Expense::where('user_id', $userId)
            ->whereBetween('date', [$currentMonthStart, $currentMonthEnd])
            ->sum('amount');

        // Update stats array
        $stats = [
            'total_amount' => $totalAmount,
            'current_month_count' => $currentMonthCount,
            'pending_count' => $pendingCount,
            'average_expense' => $averageExpense,
            'current_month_amount' => $currentMonthAmount,
            'total_expenses' => $totalExpenses,
            'approved_count' => Expense::where('user_id', $userId)->where('status', 'approved')->count(),
            'rejected_count' => Expense::where('user_id', $userId)->where('status', 'rejected')->count(),
            'paid_count' => Expense::where('user_id', $userId)->where('status', 'paid')->count(),
        ];
    }
    
    // Monthly Data - always return array, even if empty
    $monthlyData = $this->getMonthlyData($userId) ?? [];
    
    // Category-wise Data - always return array
    $categoryData = $this->getCategoryData($userId) ?? [];
    
    // Recent Expenses - always return collection
    $recentExpenses = Expense::where('user_id', $userId)
        ->with('category')
        ->orderBy('date', 'desc')
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get() ?? collect([]);
    
    return view('employee.reports.index', compact(
        'stats',
        'currentMonth',
        'monthlyData',
        'categoryData',
        'recentExpenses'
    ));
}

private function getMonthlyData($userId)
{
    $sixMonthsAgo = Carbon::now()->subMonths(6)->startOfMonth();
    
    $expenses = Expense::where('user_id', $userId)
        ->where('date', '>=', $sixMonthsAgo)
        ->orderBy('date', 'asc')
        ->get()
        ->groupBy(function($expense) {
            return Carbon::parse($expense->date)->format('F Y');
        });
    
    $monthlyData = [];
    
    // Generate data for last 6 months
    for ($i = 5; $i >= 0; $i--) {
        $date = Carbon::now()->subMonths($i);
        $monthKey = $date->format('F Y');
        
        $monthExpenses = $expenses->get($monthKey, collect());
        
        $monthlyData[] = [
            'month' => $monthKey,
            'count' => $monthExpenses->count(),
            'amount' => $monthExpenses->sum('amount'),
            'average' => $monthExpenses->count() > 0 ? $monthExpenses->sum('amount') / $monthExpenses->count() : 0,
            'statuses' => [
                'pending' => $monthExpenses->where('status', 'pending')->count(),
                'approved' => $monthExpenses->where('status', 'approved')->count(),
                'rejected' => $monthExpenses->where('status', 'rejected')->count(),
                'paid' => $monthExpenses->where('status', 'paid')->count(),
            ]
        ];
    }
    
    return $monthlyData;
}

private function getCategoryData($userId)
{
    $categories = ExpenseCategory::all();
    $categoryData = [];
    
    $totalAmount = Expense::where('user_id', $userId)->sum('amount');
    
    foreach ($categories as $category) {
        $categoryExpenses = Expense::where('user_id', $userId)
            ->where('category_id', $category->id)
            ->orderBy('date', 'desc')
            ->get();
        
        if ($categoryExpenses->count() > 0) {
            $categoryAmount = $categoryExpenses->sum('amount');
            $percentage = $totalAmount > 0 ? ($categoryAmount / $totalAmount) * 100 : 0;
            
            // Get last expense date safely
            $lastExpense = $categoryExpenses->first();
            $lastExpenseDate = $lastExpense ? $lastExpense->date : null;
            
            $categoryData[] = [
                'id' => $category->id,
                'name' => $category->name,
                'color' => $category->color ?? '#6c757d',
                'count' => $categoryExpenses->count(),
                'amount' => $categoryAmount,
                'percentage' => $percentage,
                'average' => $categoryExpenses->count() > 0 ? $categoryAmount / $categoryExpenses->count() : 0,
                'max_amount' => $categoryExpenses->max('amount') ?? 0,
                'min_amount' => $categoryExpenses->min('amount') ?? 0,
                'last_expense_date' => $lastExpenseDate,
            ];
        }
    }
    
    // Sort by amount descending
    usort($categoryData, function($a, $b) {
        return $b['amount'] <=> $a['amount'];
    });
    
    return $categoryData;
} 
    /**
     * Export reports (PDF/Excel)
     */
    public function export(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|in:monthly,category,detailed',
            'format' => 'required|in:pdf,excel'
        ]);
        
        $userId = Auth::id();
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $type = $request->type;
        $format = $request->format;
        
        // Get data based on type
        switch ($type) {
            case 'monthly':
                $data = $this->getMonthlyExportData($userId, $startDate, $endDate);
                $view = 'employee.reports.exports.monthly';
                $filename = "monthly-report-{$startDate}-to-{$endDate}";
                break;
                
            case 'category':
                $data = $this->getCategoryExportData($userId, $startDate, $endDate);
                $view = 'employee.reports.exports.category';
                $filename = "category-report-{$startDate}-to-{$endDate}";
                break;
                
            case 'detailed':
                $data = $this->getDetailedExportData($userId, $startDate, $endDate);
                $view = 'employee.reports.exports.detailed';
                $filename = "detailed-expenses-{$startDate}-to-{$endDate}";
                break;
        }
        
        // Add metadata
        $data['user'] = Auth::user();
        $data['start_date'] = $startDate;
        $data['end_date'] = $endDate;
        $data['export_date'] = Carbon::now()->format('d M, Y h:i A');
        
        // Generate export
        if ($format === 'pdf') {
            // You'll need to install dompdf or similar package
            // return $this->generatePDF($view, $data, $filename);
            return redirect()->back()->with('error', 'PDF export functionality not yet implemented. Please install dompdf package.');
        } else {
            // You'll need to install maatwebsite/excel package
            // return $this->generateExcel($view, $data, $filename);
            return redirect()->back()->with('error', 'Excel export functionality not yet implemented. Please install maatwebsite/excel package.');
        }
    }
    
    private function getMonthlyExportData($userId, $startDate, $endDate)
    {
        // Similar to getMonthlyData but with date range
        return ['message' => 'Monthly export data'];
    }
    
    private function getCategoryExportData($userId, $startDate, $endDate)
    {
        // Similar to getCategoryData but with date range
        return ['message' => 'Category export data'];
    }
    
    private function getDetailedExportData($userId, $startDate, $endDate)
    {
        $expenses = Expense::where('user_id', $userId)
            ->whereBetween('date', [$startDate, $endDate])
            ->with('category')
            ->orderBy('date', 'desc')
            ->get();
            
        return [
            'expenses' => $expenses,
            'total_amount' => $expenses->sum('amount'),
            'total_count' => $expenses->count()
        ];
    }
}