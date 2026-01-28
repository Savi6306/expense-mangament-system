<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ManagerReportController extends Controller
{
    /**
     * Display reports and analytics - FIXED VERSION
     */
    public function index(Request $request)
    {
        // Default values
        $month = $request->month ?? date('Y-m');
        $fromDate = $request->from ?? null;
        $toDate = $request->to ?? null;
        
        // Log for debugging
        \Log::info("Report Request - Month: {$month}, From: {$fromDate}, To: {$toDate}");
        
        // Base query for approved expenses - HANDLE NULL DATES
        $query = Expense::with(['user', 'category'])
            ->where('status', 'approved')
            ->orderByRaw('COALESCE(expense_date, created_at) DESC'); // Handle null dates

        // Filter by month - HANDLE NULL DATES
        if ($month) {
            $startOfMonth = Carbon::parse($month)->startOfMonth();
            $endOfMonth = Carbon::parse($month)->endOfMonth();
            
            $query->where(function($q) use ($startOfMonth, $endOfMonth) {
                $q->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
                  ->orWhere(function($q2) use ($startOfMonth, $endOfMonth) {
                      // If expense_date is null, check created_at
                      $q2->whereNull('expense_date')
                         ->whereBetween('created_at', [$startOfMonth, $endOfMonth]);
                  });
            });
        }

        // Filter by date range - HANDLE NULL DATES
        if ($fromDate && $toDate) {
            $query->where(function($q) use ($fromDate, $toDate) {
                $q->whereBetween('expense_date', [$fromDate, $toDate])
                  ->orWhere(function($q2) use ($fromDate, $toDate) {
                      // If expense_date is null, check created_at
                      $q2->whereNull('expense_date')
                         ->whereBetween('created_at', [$fromDate, $toDate]);
                  });
            });
        } elseif ($fromDate) {
            $query->where(function($q) use ($fromDate) {
                $q->where('expense_date', '>=', $fromDate)
                  ->orWhere(function($q2) use ($fromDate) {
                      $q2->whereNull('expense_date')
                         ->where('created_at', '>=', $fromDate);
                  });
            });
        } elseif ($toDate) {
            $query->where(function($q) use ($toDate) {
                $q->where('expense_date', '<=', $toDate)
                  ->orWhere(function($q2) use ($toDate) {
                      $q2->whereNull('expense_date')
                         ->where('created_at', '<=', $toDate);
                  });
            });
        }

        // Get expenses with pagination
        $expenses = $query->paginate(20);
        
        // Debug: Check what we found
        \Log::info("Found {$expenses->total()} expenses");
        if ($expenses->count() > 0) {
            \Log::info("First expense date: " . optional($expenses->first())->expense_date);
            \Log::info("First expense created_at: " . optional($expenses->first())->created_at);
        }

        // Get total amount
        $totalAmount = $expenses->sum('amount');

        // Get category-wise report - HANDLE NULL DATES
        $categoryQuery = Expense::where('status', 'approved');
        
        if ($month) {
            $startOfMonth = Carbon::parse($month)->startOfMonth();
            $endOfMonth = Carbon::parse($month)->endOfMonth();
            
            $categoryQuery->where(function($q) use ($startOfMonth, $endOfMonth) {
                $q->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
                  ->orWhere(function($q2) use ($startOfMonth, $endOfMonth) {
                      $q2->whereNull('expense_date')
                         ->whereBetween('created_at', [$startOfMonth, $endOfMonth]);
                  });
            });
        }
        
        if ($fromDate && $toDate) {
            $categoryQuery->where(function($q) use ($fromDate, $toDate) {
                $q->whereBetween('expense_date', [$fromDate, $toDate])
                  ->orWhere(function($q2) use ($fromDate, $toDate) {
                      $q2->whereNull('expense_date')
                         ->whereBetween('created_at', [$fromDate, $toDate]);
                  });
            });
        }

        $categoryReport = $categoryQuery
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->groupBy('category_id')
            ->with('category')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->category->name ?? 'Uncategorized' => $item->total];
            });

        // Get monthly trend data - Use COALESCE for null dates
        $monthlyTrend = Expense::where('status', 'approved')
            ->select(
                DB::raw('DATE_FORMAT(COALESCE(expense_date, created_at), "%Y-%m") as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(6)
            ->get();

        // Get top employees - HANDLE NULL DATES
        $topEmployeesQuery = Expense::where('status', 'approved');
        
        if ($month) {
            $startOfMonth = Carbon::parse($month)->startOfMonth();
            $endOfMonth = Carbon::parse($month)->endOfMonth();
            
            $topEmployeesQuery->where(function($q) use ($startOfMonth, $endOfMonth) {
                $q->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
                  ->orWhere(function($q2) use ($startOfMonth, $endOfMonth) {
                      $q2->whereNull('expense_date')
                         ->whereBetween('created_at', [$startOfMonth, $endOfMonth]);
                  });
            });
        }
        
        if ($fromDate && $toDate) {
            $topEmployeesQuery->where(function($q) use ($fromDate, $toDate) {
                $q->whereBetween('expense_date', [$fromDate, $toDate])
                  ->orWhere(function($q2) use ($fromDate, $toDate) {
                      $q2->whereNull('expense_date')
                         ->whereBetween('created_at', [$fromDate, $toDate]);
                  });
            });
        }

        $topEmployees = $topEmployeesQuery
            ->select('user_id', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('user_id')
            ->with('user')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        // Get department-wise report - HANDLE NULL DATES
        $departmentReport = [];
        if (class_exists('\App\Models\Department')) {
            $departmentReport = Department::with(['users.expenses' => function ($query) use ($month, $fromDate, $toDate) {
                    $query->where('status', 'approved');
                    
                    if ($month) {
                        $startOfMonth = Carbon::parse($month)->startOfMonth();
                        $endOfMonth = Carbon::parse($month)->endOfMonth();
                        
                        $query->where(function($q) use ($startOfMonth, $endOfMonth) {
                            $q->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
                              ->orWhere(function($q2) use ($startOfMonth, $endOfMonth) {
                                  $q2->whereNull('expense_date')
                                     ->whereBetween('created_at', [$startOfMonth, $endOfMonth]);
                              });
                        });
                    }
                    
                    if ($fromDate && $toDate) {
                        $query->where(function($q) use ($fromDate, $toDate) {
                            $q->whereBetween('expense_date', [$fromDate, $toDate])
                              ->orWhere(function($q2) use ($fromDate, $toDate) {
                                  $q2->whereNull('expense_date')
                                     ->whereBetween('created_at', [$fromDate, $toDate]);
                              });
                        });
                    }
                }])
                ->get()
                ->mapWithKeys(function ($department) {
                    $total = $department->users->flatMap(function ($user) {
                        return $user->expenses ?? collect();
                    })->sum('amount');
                    return [$department->name => $total];
                })
                ->filter(function ($total) {
                    return $total > 0;
                });
        }

        // Colors for charts
        $colors = [
            '#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1',
            '#20c997', '#fd7e14', '#e83e8c', '#17a2b8', '#6c757d'
        ];

        return view('manager.reports.index', compact(
            'expenses',
            'totalAmount',
            'categoryReport',
            'monthlyTrend',
            'topEmployees',
            'departmentReport',
            'month',
            'fromDate',
            'toDate',
            'colors'
        ));
    }

    /**
     * Quick Fix: Temporary method to show ALL approved expenses
     */
    public function showAll(Request $request)
    {
        // Simple query without date filters
        $expenses = Expense::with(['user', 'category'])
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        $totalAmount = $expenses->sum('amount');
        
        $categoryReport = Expense::where('status', 'approved')
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->groupBy('category_id')
            ->with('category')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->category->name ?? 'Uncategorized' => $item->total];
            });
        
        $colors = [
            '#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1',
            '#20c997', '#fd7e14', '#e83e8c', '#17a2b8', '#6c757d'
        ];
        
        return view('manager.reports.index', compact(
            'expenses',
            'totalAmount',
            'categoryReport',
            'colors'
        ));
    }

    /**
     * Export reports
     */
    public function export(Request $request)
    {
        $type = $request->type; // 'pdf' or 'excel'
        
        // Similar logic as index method to get data
        $month = $request->month ?? date('Y-m');
        $fromDate = $request->from ?? null;
        $toDate = $request->to ?? null;
        
        $query = Expense::with(['user', 'category'])
            ->where('status', 'approved');

        if ($month) {
            $startOfMonth = Carbon::parse($month)->startOfMonth();
            $endOfMonth = Carbon::parse($month)->endOfMonth();
            
            $query->where(function($q) use ($startOfMonth, $endOfMonth) {
                $q->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
                  ->orWhere(function($q2) use ($startOfMonth, $endOfMonth) {
                      $q2->whereNull('expense_date')
                         ->whereBetween('created_at', [$startOfMonth, $endOfMonth]);
                  });
            });
        }

        if ($fromDate && $toDate) {
            $query->where(function($q) use ($fromDate, $toDate) {
                $q->whereBetween('expense_date', [$fromDate, $toDate])
                  ->orWhere(function($q2) use ($fromDate, $toDate) {
                      $q2->whereNull('expense_date')
                         ->whereBetween('created_at', [$fromDate, $toDate]);
                  });
            });
        }

        $expenses = $query->get();
        $totalAmount = $query->sum('amount');

        return redirect()->route('manager.reports')
            ->with('info', 'Export feature coming soon! Currently filtering data.')
            ->withInput();
    }
}