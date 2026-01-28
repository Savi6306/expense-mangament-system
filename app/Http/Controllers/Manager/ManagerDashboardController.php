<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ManagerDashboardController extends Controller
{
    /**
     * Display manager dashboard
     */
    public function index(Request $request)
    {
        // Get total employees (excluding managers and admins)
        $totalEmployees = User::where('role', 'employee')
                            ->where('is_active', true)
                            ->count();

        // Get total expenses amount (approved)
        $totalExpenses = Expense::where('status', 'approved')->sum('amount');

        // Get pending approvals count
        $pendingExpenses = Expense::where('status', 'pending')->count();

        // Get approved expenses count
        $approvedExpenses = Expense::where('status', 'approved')->count();

        // Get pending expense list with employee and category details
        $pendingList = Expense::with(['user', 'category'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($expense) {
                return [
                    'id' => $expense->id,
                    'user' => $expense->user,
                    'category' => $expense->category,
                    'amount' => number_format($expense->amount, 2),
                    'date' => $expense->expense_date ? $expense->expense_date->format('d M, Y') : $expense->created_at->format('d M, Y'),
                    'description' => $expense->description,
                    'attachment' => $expense->attachment_path,
                ];
            });

        // Get monthly expense trend (last 6 months)
        $monthlyTrend = Expense::where('status', 'approved')
            ->select(
                DB::raw('DATE_FORMAT(COALESCE(expense_date, created_at), "%Y-%m") as month'),
                DB::raw('SUM(amount) as total')
            )
            ->whereBetween(DB::raw('COALESCE(expense_date, created_at)'), [
                Carbon::now()->subMonths(6)->startOfMonth(),
                Carbon::now()->endOfMonth()
            ])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Get category-wise distribution
        $categoryDistribution = Expense::where('status', 'approved')
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->with('category')
            ->groupBy('category_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->category->name ?? 'Uncategorized',
                    'amount' => $item->total,
                    'color' => $this->getCategoryColor($item->category_id)
                ];
            });

        // Get top spending employees - ADD AVATAR KEY
        $topSpendingEmployees = Expense::where('status', 'approved')
            ->select('user_id', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->user->name ?? 'Unknown',
                    'total' => number_format($item->total, 2),
                    'count' => $item->count,
                    'avg' => $item->count > 0 ? number_format($item->total / $item->count, 2) : '0.00',
                    'department' => $item->user->department ?? 'N/A',
                    'avatar' => $item->user->profile_image ? asset('storage/' . $item->user->profile_image) : null // ADD THIS
                ];
            });

        // Get recent activities (approved and rejected expenses) - FIXED VARIABLE NAME
        $recentActivities = Expense::with(['user', 'category', 'approver'])
            ->whereIn('status', ['approved', 'rejected'])
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($expense) {
                $type = $expense->status === 'approved' ? 'approval' : 'rejection';
                $title = $expense->status === 'approved' ? 'Expense Approved' : 'Expense Rejected';
                $icon = $expense->status === 'approved' ? 'check' : 'times';
                $iconClass = $expense->status === 'approved' ? 'bg-success' : 'bg-danger';
                $textClass = $expense->status === 'approved' ? 'text-success' : 'text-danger';
                
                return [
                    'type' => $type,
                    'title' => $title,
                    'description' => ($expense->category->name ?? 'Uncategorized') . ' - ₹' . number_format($expense->amount, 2),
                    'user' => $expense->user->name ?? 'Unknown',
                    'time' => $expense->updated_at->diffForHumans(),
                    'approved_by' => $expense->approver->name ?? 'Manager',
                    'icon' => $icon,
                    'icon_class' => $iconClass,
                    'text_class' => $textClass
                ];
            });

        // Get department-wise expenses if departments exist
        $departmentExpenses = [];
        if (class_exists('\App\Models\Department')) {
            $departmentExpenses = Department::with(['users.expenses' => function ($query) {
                    $query->where('status', 'approved');
                }])
                ->get()
                ->map(function ($department) {
                    $total = $department->users->flatMap(function ($user) {
                        return $user->expenses ?? collect();
                    })->sum('amount');
                    
                    $employeeCount = $department->users->count();
                    $avgPerEmployee = $employeeCount > 0 ? $total / $employeeCount : 0;
                    
                    return [
                        'name' => $department->name,
                        'total' => number_format($total, 2),
                        'employee_count' => $employeeCount,
                        'avg_per_employee' => number_format($avgPerEmployee, 2),
                        'manager' => $department->manager->name ?? 'N/A'
                    ];
                })
                ->filter(fn($dept) => floatval(str_replace(',', '', $dept['total'])) > 0)
                ->sortByDesc(fn($dept) => floatval(str_replace(',', '', $dept['total'])))
                ->values()
                ->take(5);
        }

        // Calculate approval rate
        $totalProcessed = $pendingExpenses + $approvedExpenses;
        $approvalRate = $totalProcessed > 0 ? round(($approvedExpenses / $totalProcessed) * 100, 1) : 0;

        // Get this month's expenses
        $currentMonthExpenses = Expense::where('status', 'approved')
            ->whereMonth(DB::raw('COALESCE(expense_date, created_at)'), Carbon::now()->month)
            ->whereYear(DB::raw('COALESCE(expense_date, created_at)'), Carbon::now()->year)
            ->sum('amount');

        // Get active employees count - SIMPLIFIED
        $activeEmployees = User::where('role', 'employee')
            ->where('is_active', true)
            ->count();

        // Get monthly budget and usage (if you have budget feature)
        $monthlyBudget = 100000; // Example: ₹1,00,000 monthly budget
        $monthlyUsed = $currentMonthExpenses;
        $budgetPercentage = $monthlyBudget > 0 ? min(round(($monthlyUsed / $monthlyBudget) * 100, 1), 100) : 0;

        // Colors for UI
        $colors = [
            'primary' => '#3b82f6',
            'success' => '#10b981',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
            'info' => '#06b6d4',
            'purple' => '#8b5cf6',
            'pink' => '#ec4899',
            'indigo' => '#6366f1'
        ];

        return view('manager.dashboard.index', compact(
            'totalEmployees',
            'totalExpenses',
            'pendingExpenses',
            'approvedExpenses',
            'pendingList',
            'monthlyTrend',
            'categoryDistribution',
            'topSpendingEmployees',
            'recentActivities', // Fixed variable name
            'departmentExpenses',
            'approvalRate',
            'currentMonthExpenses',
            'monthlyBudget',
            'monthlyUsed',
            'budgetPercentage',
            'activeEmployees',
            'colors'
        ));
    }

    /**
     * Generate color for category
     */
    private function getCategoryColor($categoryId)
    {
        $colors = [
            '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6',
            '#06b6d4', '#ec4899', '#f97316', '#84cc16', '#6366f1'
        ];
        
        return $colors[$categoryId % count($colors)];
    }

    /**
     * Get dashboard statistics for AJAX
     */
    public function getStats(Request $request)
    {
        $period = $request->get('period', 'month'); // month, quarter, year
        
        $stats = [
            'total_employees' => User::where('role', 'employee')->where('is_active', true)->count(),
            'pending_approvals' => Expense::where('status', 'pending')->count(),
            'total_approved' => Expense::where('status', 'approved')->sum('amount'),
            'approval_rate' => $this->calculateApprovalRate(),
        ];
        
        return response()->json($stats);
    }

    /**
     * Get dashboard updates for auto-refresh
     */
    public function getUpdates(Request $request)
    {
        $pendingCount = Expense::where('status', 'pending')->count();
        
        // Get new pending expenses since last check
        $lastCheck = $request->get('last_check', now()->subMinutes(5)->format('Y-m-d H:i:s'));
        $newPending = Expense::with(['user', 'category'])
            ->where('status', 'pending')
            ->where('created_at', '>', $lastCheck)
            ->get()
            ->map(function ($expense) {
                return [
                    'id' => $expense->id,
                    'employee_name' => $expense->user->name ?? 'Unknown',
                    'department' => $expense->user->department ?? 'N/A',
                    'category' => $expense->category->name ?? 'Uncategorized',
                    'amount' => $expense->amount,
                    'date' => $expense->expense_date ? $expense->expense_date->format('d M, Y') : $expense->created_at->format('d M, Y'),
                ];
            });

        // Get new activities
        $newActivities = Expense::with(['user', 'category'])
            ->whereIn('status', ['approved', 'rejected'])
            ->where('updated_at', '>', $lastCheck)
            ->get()
            ->map(function ($expense) {
                $type = $expense->status === 'approved' ? 'approval' : 'rejection';
                $title = $expense->status === 'approved' ? 'Expense Approved' : 'Expense Rejected';
                $icon = $expense->status === 'approved' ? 'check' : 'times';
                $iconClass = $expense->status === 'approved' ? 'bg-success' : 'bg-danger';
                $textClass = $expense->status === 'approved' ? 'text-success' : 'text-danger';
                
                return [
                    'type' => $type,
                    'title' => $title,
                    'description' => ($expense->category->name ?? 'Uncategorized') . ' - ₹' . number_format($expense->amount, 2),
                    'user' => $expense->user->name ?? 'Unknown',
                    'time' => $expense->updated_at->diffForHumans(),
                    'icon' => $icon,
                    'icon_class' => $iconClass,
                    'text_class' => $textClass
                ];
            });

        // Update stats
        $stats = [
            'pendingCount' => $pendingCount,
            'totalExpenses' => Expense::where('status', 'approved')->sum('amount'),
            'approvalRate' => $this->calculateApprovalRate(),
        ];

        return response()->json([
            'pendingCount' => $pendingCount,
            'newPending' => $newPending,
            'newActivities' => $newActivities,
            'stats' => $stats,
            'last_check' => now()->format('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get expense trend data
     */
    public function getExpenseTrend(Request $request)
    {
        $period = $request->get('period', 'monthly'); // monthly, quarterly, yearly
        
        $query = Expense::where('status', 'approved');
        
        switch ($period) {
            case 'quarterly':
                $data = $query->select(
                    DB::raw('CONCAT(YEAR(COALESCE(expense_date, created_at)), "-Q", QUARTER(COALESCE(expense_date, created_at))) as period'),
                    DB::raw('SUM(amount) as total')
                )
                ->groupBy('period')
                ->orderBy(DB::raw('YEAR(COALESCE(expense_date, created_at))'), 'desc')
                ->orderBy(DB::raw('QUARTER(COALESCE(expense_date, created_at))'), 'desc')
                ->limit(4)
                ->get();
                
                $labels = $data->pluck('period')->map(function ($period) {
                    return 'Q' . substr($period, -1) . ' ' . substr($period, 0, 4);
                })->reverse();
                break;
                
            case 'yearly':
                $data = $query->select(
                    DB::raw('YEAR(COALESCE(expense_date, created_at)) as period'),
                    DB::raw('SUM(amount) as total')
                )
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->limit(5)
                ->get();
                
                $labels = $data->pluck('period')->map(function ($year) {
                    return $year;
                })->reverse();
                break;
                
            default: // monthly
                $data = $query->select(
                    DB::raw('DATE_FORMAT(COALESCE(expense_date, created_at), "%Y-%m") as period'),
                    DB::raw('SUM(amount) as total')
                )
                ->whereBetween(DB::raw('COALESCE(expense_date, created_at)'), [
                    Carbon::now()->subMonths(6)->startOfMonth(),
                    Carbon::now()->endOfMonth()
                ])
                ->groupBy('period')
                ->orderBy('period')
                ->get();
                
                $labels = $data->pluck('period')->map(function ($month) {
                    return Carbon::parse($month . '-01')->format('M Y');
                });
        }
        
        return response()->json([
            'labels' => $labels,
            'data' => $data->pluck('total')->values()
        ]);
    }

    /**
     * Get top employees by period
     */
    public function getTopEmployees(Request $request)
    {
        $period = $request->get('period', 'year');
        
        $query = Expense::where('status', 'approved');
        
        // Apply period filter
        if ($period !== 'all') {
            $dateField = DB::raw('COALESCE(expense_date, created_at)');
            
            switch ($period) {
                case 'month':
                    $query->whereMonth($dateField, Carbon::now()->month)
                          ->whereYear($dateField, Carbon::now()->year);
                    break;
                case 'quarter':
                    $currentQuarter = ceil(Carbon::now()->month / 3);
                    $query->whereRaw('QUARTER(' . $dateField . ') = ?', [$currentQuarter])
                          ->whereYear($dateField, Carbon::now()->year);
                    break;
                case 'year':
                    $query->whereYear($dateField, Carbon::now()->year);
                    break;
            }
        }
        
        $topEmployees = $query->select('user_id', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->user->name ?? 'Unknown',
                    'department' => $item->user->department ?? 'N/A',
                    'total' => $item->total,
                    'count' => $item->count,
                    'avg' => $item->count > 0 ? $item->total / $item->count : 0
                ];
            });
        
        return response()->json($topEmployees);
    }

    /**
     * Get department expenses by period
     */
    public function getDepartmentExpenses(Request $request)
    {
        $period = $request->get('period', 'year');
        
        if (!class_exists('\App\Models\Department')) {
            return response()->json([]);
        }
        
        $departments = Department::with(['users.expenses' => function ($query) use ($period) {
                $query->where('status', 'approved');
                
                if ($period !== 'all') {
                    $dateField = DB::raw('COALESCE(expense_date, created_at)');
                    
                    switch ($period) {
                        case 'month':
                            $query->whereMonth($dateField, Carbon::now()->month)
                                  ->whereYear($dateField, Carbon::now()->year);
                            break;
                        case 'quarter':
                            $currentQuarter = ceil(Carbon::now()->month / 3);
                            $query->whereRaw('QUARTER(' . $dateField . ') = ?', [$currentQuarter])
                                  ->whereYear($dateField, Carbon::now()->year);
                            break;
                        case 'year':
                            $query->whereYear($dateField, Carbon::now()->year);
                            break;
                    }
                }
            }])
            ->get()
            ->map(function ($department) {
                $total = $department->users->flatMap(function ($user) {
                    return $user->expenses ?? collect();
                })->sum('amount');
                
                $employeeCount = $department->users->count();
                $avgPerEmployee = $employeeCount > 0 ? $total / $employeeCount : 0;
                
                return [
                    'name' => $department->name,
                    'manager' => $department->manager->name ?? 'N/A',
                    'total' => $total,
                    'employee_count' => $employeeCount,
                    'avg_per_employee' => $avgPerEmployee
                ];
            })
            ->filter(fn($dept) => $dept['total'] > 0)
            ->sortByDesc('total')
            ->values()
            ->take(5);
        
        return response()->json($departments);
    }

    /**
     * Calculate approval rate
     */
    private function calculateApprovalRate()
    {
        $pending = Expense::where('status', 'pending')->count();
        $approved = Expense::where('status', 'approved')->count();
        $rejected = Expense::where('status', 'rejected')->count();
        
        $total = $pending + $approved + $rejected;
        
        return $total > 0 ? round(($approved / $total) * 100, 1) : 0;
    }
}