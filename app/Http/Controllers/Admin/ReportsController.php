<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportLog;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Services\ReportService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use Rap2hpoutre\FastExcel\FastExcel;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class ReportsController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
        $this->middleware('auth:admin');
    }

    /**
     * Display reports dashboard
     */
    public function index(Request $request)
    {
        try {
            // Get statistics for dashboard
            $stats = $this->getReportStatistics();
            
            // Get recent reports
            $recentReports = Report::with('user')
                ->latest()
                ->limit(5)
                ->get();
            
            // Get quick date ranges
            $quickRanges = $this->getQuickDateRanges();
            
            return view('admin.reports.index', compact('stats', 'recentReports', 'quickRanges'));
        } catch (\Exception $e) {
            \Log::error('Error loading dashboard: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Error loading dashboard: ' . $e->getMessage());
        }
    }

    /**
     * Unified export method
     */
    public function exportAll(Request $request)
    {
        try {
            $type = $request->get('type', 'monthly');
            $format = $request->get('format', 'pdf');

            if ($type === 'monthly') {
                return $this->exportMonthly($request);
            }

            if ($type === 'category-wise') {
                return $this->exportCategoryWise($request);
            }

            if ($type === 'yearly') {
                return $this->exportYearly($request);
            }

            if ($type === 'budget-alert') {
                return $this->exportBudgetAlert($request);
            }

            return back()->with('error', 'Invalid export request');
        } catch (\Exception $e) {
            \Log::error('Export error: ' . $e->getMessage());
            return back()->with('error', 'Error exporting report: ' . $e->getMessage());
        }
    }

    /**
     * Monthly Reports
     */
    public function monthly(Request $request)
    {
        try {
            // Parse month and year from request
            $month = $request->input('month', date('m'));
            $year = $request->input('year', date('Y'));
            $userId = $request->input('user_id');
            
            // Validate month and year
            if (!is_numeric($month) || $month < 1 || $month > 12) {
                $month = date('m');
            }
            if (!is_numeric($year) || $year < 2000 || $year > 2100) {
                $year = date('Y');
            }
            
            // Get monthly data using ReportService
            $data = $this->reportService->monthlySummary($month, $year, $userId);
            
            // Get trend data for charts
            $trendData = $this->getMonthlyTrendData($month, $year, $userId);
            
            // Get category breakdown
            $categoryBreakdown = $this->getCategoryBreakdown($month, $year, $userId);
            
            // Get daily data
            $dailyData = $this->getDailyData($month, $year, $userId);
            
            // Get growth data
            $growth = $this->getGrowthData($month, $year, $userId);
            
            // Get months list for dropdown
            $months = $this->getMonthsList();
            
            // Get previous and next month links
            $prevMonth = $month == 1 ? 12 : $month - 1;
            $prevYear = $month == 1 ? $year - 1 : $year;
            $nextMonth = $month == 12 ? 1 : $month + 1;
            $nextYear = $month == 12 ? $year + 1 : $year;
            
            // Get selected month name
            $selectedMonth = Carbon::createFromDate($year, $month, 1)->format('F Y');
            
            // Get users list for filter
            $users = User::select('id', 'name', 'email')->get();
            
            // Log report view
            $this->logReportView('monthly', [
                'month' => $month,
                'year' => $year,
                'user_id' => $userId
            ]);
            
            return view('admin.reports.monthly', compact(
                'data', 'month', 'year', 'userId', 'trendData', 'categoryBreakdown',
                'dailyData', 'growth', 'months', 'prevMonth', 'prevYear',
                'nextMonth', 'nextYear', 'selectedMonth', 'users'
            ));
        } catch (\Exception $e) {
            \Log::error('Error loading monthly report: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading monthly report: ' . $e->getMessage());
        }
    }

    /**
     * Category-wise Reports
     */
    public function categoryWise(Request $request)
    {
        try {
            // Get filters with validation
            $startDate = $request->input('start_date', date('Y-m-01'));
            $endDate = $request->input('end_date', date('Y-m-t'));
            $userId = $request->input('user_id');
            $type = $request->input('type');
            $sort = $request->input('sort', 'total_amount');
            $order = $request->input('order', 'desc');
            
            // Validate dates
            try {
                $startDate = Carbon::parse($startDate)->format('Y-m-d');
                $endDate = Carbon::parse($endDate)->format('Y-m-d');
            } catch (\Exception $e) {
                $startDate = date('Y-m-01');
                $endDate = date('Y-m-t');
            }
            
            // Get category data
            $categories = $this->reportService->categoryWiseSummary($startDate, $endDate, $userId);
            
            // Filter by type if specified
            if ($type && in_array($type, ['income', 'expense'])) {
                $categories = $categories->where('type', $type);
            }
            
            // Sort data
            $categories = $this->sortCategories($categories, $sort, $order);
            
            // Get summary data
            $summary = $this->getCategorySummary($categories, $startDate, $endDate, $userId);
            
            // Get top categories
            $topIncomeCategories = $categories->where('type', 'income')->take(5);
            $topExpenseCategories = $categories->where('type', 'expense')->take(5);
            
            // Get quick date ranges
            $quickRanges = $this->getQuickDateRanges();
            
            // Get users list for filter
            $users = User::select('id', 'name', 'email')->get();
            
            // Log report view
            $this->logReportView('category-wise', [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'type' => $type,
                'user_id' => $userId
            ]);
            
            return view('admin.reports.category-wise', compact(
                'categories', 'summary', 'startDate', 'endDate', 'userId', 'type',
                'sort', 'order', 'topIncomeCategories', 'topExpenseCategories', 
                'quickRanges', 'users'
            ));
        } catch (\Exception $e) {
            \Log::error('Error loading category-wise report: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading category-wise report: ' . $e->getMessage());
        }
    }

    /**
     * Show Export Options Page
     */
    public function exportIndex()
    {
        try {
            // Get recent exports
            $recentExports = Report::where('UserID', Auth::id())
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
            
            // Get months for dropdown
            $months = [
                '01' => 'January', '02' => 'February', '03' => 'March',
                '04' => 'April', '05' => 'May', '06' => 'June',
                '07' => 'July', '08' => 'August', '09' => 'September',
                '10' => 'October', '11' => 'November', '12' => 'December'
            ];
            
            // Get years for dropdown
            $currentYear = date('Y');
            $years = range($currentYear - 5, $currentYear + 1);
            
            // Get users for dropdown
            $users = User::select('id', 'name')->get();
            
            return view('admin.reports.export', compact('recentExports', 'months', 'years', 'users'));
            
        } catch (\Exception $e) {
            \Log::error('Error loading export page: ' . $e->getMessage());
            return redirect()->route('admin.reports.index')
                ->with('error', 'Error loading export page: ' . $e->getMessage());
        }
    }

    /**
     * Custom Reports
     */
    public function customReports(Request $request)
    {
        try {
            $categories = Category::all();
            $users = User::all();
            
            // Get default date range
            $defaultStartDate = date('Y-m-01');
            $defaultEndDate = date('Y-m-t');
            
            // If form submitted, generate report
            if ($request->isMethod('post')) {
                $filters = $request->except('_token');
                
                // Validate required fields
                $validator = validator($filters, [
                    'start_date' => 'required|date',
                    'end_date' => 'required|date|after_or_equal:start_date',
                ]);
                
                if ($validator->fails()) {
                    return redirect()->back()
                        ->withErrors($validator)
                        ->withInput();
                }
                
                // Generate custom report
                $data = $this->reportService->customReport($filters);
                
                // Log report generation
                $this->logReportGeneration('custom', $filters);
                
                return view('admin.reports.custom-result', compact('data', 'filters', 'categories', 'users'));
            }
            
            return view('admin.reports.custom', compact('categories', 'users', 'defaultStartDate', 'defaultEndDate'));
        } catch (\Exception $e) {
            \Log::error('Error loading custom reports: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading custom reports: ' . $e->getMessage());
        }
    }

    /**
     * Budget Alert Report
     */
    public function budgetAlertReport(Request $request)
    {
        try {
            $userId = $request->input('user_id');
            
            // Get budget alert data
            $alerts = $this->reportService->budgetAlertReport($userId);
            
            // Get summary
            $summary = [
                'total_alerts' => $alerts->count(),
                'critical_alerts' => $alerts->where('percentage_used', '>=', 90)->count(),
                'warning_alerts' => $alerts->whereBetween('percentage_used', [80, 89])->count(),
                'total_budget' => $alerts->sum('budget'),
                'total_spent' => $alerts->sum('spent'),
                'remaining_budget' => $alerts->sum('budget') - $alerts->sum('spent'),
            ];
            
            // Get users list for filter
            $users = User::select('id', 'name', 'email')->get();
            
            // Log report view
            $this->logReportView('budget-alert', ['user_id' => $userId]);
            
            return view('admin.reports.budget-alert', compact('alerts', 'summary', 'userId', 'users'));
        } catch (\Exception $e) {
            \Log::error('Error loading budget alerts: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading budget alerts: ' . $e->getMessage());
        }
    }

    /**
     * Yearly Report
     */
    public function yearlyReport(Request $request)
    {
        try {
            $year = $request->input('year', date('Y'));
            $userId = $request->input('user_id');
            
            // Validate year
            if (!is_numeric($year) || $year < 2000 || $year > 2100) {
                $year = date('Y');
            }
            
            // Get yearly data
            $data = $this->reportService->yearlySummary($year, $userId);
            
            // Get year statistics
            $stats = $this->getYearStatistics($year, $userId);
            
            // Get years list
            $years = range(date('Y') - 5, date('Y') + 1);
            
            // Get users list for filter
            $users = User::select('id', 'name', 'email')->get();
            
            // Log report view
            $this->logReportView('yearly', ['year' => $year, 'user_id' => $userId]);
            
            return view('admin.reports.yearly', compact('data', 'year', 'userId', 'stats', 'years', 'users'));
        } catch (\Exception $e) {
            \Log::error('Error loading yearly report: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading yearly report: ' . $e->getMessage());
        }
    }

    /**
     * Transaction Report
     */
    public function transactionReport(Request $request)
    {
        try {
            $filters = $request->except('_token');
            
            $query = Transaction::with(['category', 'user'])
                ->when($request->filled('start_date'), function($q) use ($request) {
                    $q->whereDate('date', '>=', $request->start_date);
                })
                ->when($request->filled('end_date'), function($q) use ($request) {
                    $q->whereDate('date', '<=', $request->end_date);
                })
                ->when($request->filled('type'), function($q) use ($request) {
                    $q->where('type', $request->type);
                })
                ->when($request->filled('category_id'), function($q) use ($request) {
                    $q->where('category_id', $request->category_id);
                })
                ->when($request->filled('user_id'), function($q) use ($request) {
                    $q->where('user_id', $request->user_id);
                })
                ->when($request->filled('min_amount'), function($q) use ($request) {
                    $q->where('amount', '>=', $request->min_amount);
                })
                ->when($request->filled('max_amount'), function($q) use ($request) {
                    $q->where('amount', '<=', $request->max_amount);
                });
            
            // Get summary
            $summary = [
                'total_income' => (clone $query)->where('type', 'income')->sum('amount'),
                'total_expense' => (clone $query)->where('type', 'expense')->sum('amount'),
                'net_balance' => (clone $query)->where('type', 'income')->sum('amount') - 
                                (clone $query)->where('type', 'expense')->sum('amount'),
                'total_transactions' => (clone $query)->count(),
                'average_amount' => (clone $query)->avg('amount') ?: 0,
            ];
            
            // Paginate results
            $perPage = $request->input('per_page', 50);
            $transactions = $query->orderBy('date', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate($perPage)
                ->withQueryString();
            
            $categories = Category::all();
            $users = User::all();
            
            // Log report view
            $this->logReportView('transaction', $filters);
            
            return view('admin.reports.transaction', compact(
                'transactions', 'filters', 'summary', 'categories', 'users', 'perPage'
            ));
        } catch (\Exception $e) {
            \Log::error('Error loading transaction report: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading transaction report: ' . $e->getMessage());
        }
    }

    /**
     * Export Monthly Report
     */
    public function exportMonthly(Request $request)
    {
        try {
            $format = $request->get('format', 'pdf');
            $month = $request->get('month', date('m'));
            $year = $request->get('year', date('Y'));
            $userId = $request->get('user_id');

            if ($format === 'pdf') {
                return $this->exportPdf(new Request([
                    'report_type' => 'monthly',
                    'month' => $month,
                    'year' => $year,
                    'user_id' => $userId,
                ]));
            }

            if (in_array($format, ['excel', 'csv', 'xlsx'])) {
                return $this->exportExcel(new Request([
                    'report_type' => 'monthly',
                    'month' => $month,
                    'year' => $year,
                    'user_id' => $userId,
                    'format' => $format === 'excel' ? 'xlsx' : $format,
                ]));
            }

            return redirect()->back()->with('error', 'Invalid export format');
        } catch (\Exception $e) {
            \Log::error('Error exporting monthly report: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error exporting monthly report: ' . $e->getMessage());
        }
    }

    /**
     * Export Excel
     */
    public function exportExcel(Request $request)
    {
        try {
            $type = $request->report_type;
            $format = $request->format; // xlsx or csv
            $filters = $request->except(['_token', 'report_type', 'format']);

            $fileName = $this->generateFileName($type, $filters);

            if ($type === 'monthly') {
                $month = $filters['month'] ?? date('m');
                $year = $filters['year'] ?? date('Y');
                $userId = $filters['user_id'] ?? null;

                $data = Transaction::with(['category', 'user'])
                    ->when($userId, function($q) use ($userId) {
                        return $q->where('user_id', $userId);
                    })
                    ->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->get()
                    ->map(function ($t) {
                        return [
                            'Date' => $t->date->format('Y-m-d'),
                            'User' => $t->user->name ?? 'N/A',
                            'Type' => ucfirst($t->type),
                            'Category' => $t->category->CategoryName ?? 'N/A',
                            'Amount' => $t->amount,
                            'Description' => $t->description,
                            'Created At' => $t->created_at->format('Y-m-d H:i:s'),
                        ];
                    });

                $this->logReportExport($type, 'excel', $filters);

                return (new FastExcel($data))
                    ->download($fileName . '.' . ($format === 'csv' ? 'csv' : 'xlsx'));

            } elseif ($type === 'category-wise') {
                $startDate = $filters['start_date'] ?? date('Y-m-01');
                $endDate = $filters['end_date'] ?? date('Y-m-t');
                $userId = $filters['user_id'] ?? null;

                $categories = $this->reportService->categoryWiseSummary($startDate, $endDate, $userId);
                
                $exportData = $categories->map(function ($category) {
                    return [
                        'Category Name' => $category->name,
                        'Type' => ucfirst($category->type),
                        'Total Amount' => $category->total_amount,
                        'Transaction Count' => $category->transaction_count,
                        'Average Amount' => $category->average_amount ?? 0,
                    ];
                });

                $this->logReportExport($type, 'excel', $filters);

                return (new FastExcel($exportData))
                    ->download($fileName . '.' . ($format === 'csv' ? 'csv' : 'xlsx'));
            }

            return back()->with('error', 'Invalid report type');
        } catch (\Exception $e) {
            \Log::error('Excel export error: ' . $e->getMessage());
            return back()->with('error', 'Error exporting to Excel: ' . $e->getMessage());
        }
    }

    /**
     * Export Category Wise Report
     */
    public function exportCategoryWise(Request $request)
    {
        try {
            $format = $request->get('format', 'pdf');
            
            if ($format === 'pdf') {
                return $this->exportPdf(new Request([
                    'report_type' => 'category-wise',
                    'start_date' => $request->get('start_date', date('Y-m-01')),
                    'end_date' => $request->get('end_date', date('Y-m-t')),
                    'user_id' => $request->get('user_id'),
                    'type' => $request->get('type'),
                ]));
            }

            return $this->exportExcel(new Request([
                'report_type' => 'category-wise',
                'start_date' => $request->get('start_date', date('Y-m-01')),
                'end_date' => $request->get('end_date', date('Y-m-t')),
                'user_id' => $request->get('user_id'),
                'type' => $request->get('type'),
                'format' => $format === 'excel' ? 'xlsx' : 'csv',
            ]));
        } catch (\Exception $e) {
            \Log::error('Error exporting category-wise report: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error exporting category-wise report: ' . $e->getMessage());
        }
    }

    /**
     * Export Yearly Report
     */
    public function exportYearly(Request $request)
    {
        try {
            $format = $request->get('format', 'pdf');
            $year = $request->get('year', date('Y'));
            $userId = $request->get('user_id');

            return $this->exportPdf(new Request([
                'report_type' => 'yearly',
                'year' => $year,
                'user_id' => $userId,
            ]));
        } catch (\Exception $e) {
            \Log::error('Error exporting yearly report: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error exporting yearly report: ' . $e->getMessage());
        }
    }

    /**
     * Export Budget Alert Report
     */
    public function exportBudgetAlert(Request $request)
    {
        try {
            $format = $request->get('format', 'pdf');
            $userId = $request->get('user_id');

            return $this->exportPdf(new Request([
                'report_type' => 'budget-alert',
                'user_id' => $userId,
            ]));
        } catch (\Exception $e) {
            \Log::error('Error exporting budget alert report: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error exporting budget alert report: ' . $e->getMessage());
        }
    }

    /**
     * Export to PDF
     */
    public function exportPdf(Request $request)
    {
        try {
            $request->validate([
                'report_type' => 'required|string|in:monthly,category-wise,yearly,budget-alert,custom',
            ]);
            
            $type = $request->input('report_type');
            $filters = $request->except(['_token', 'report_type']);
            
            // Get data based on report type
            $data = $this->getDataForPdfExport($type, $filters);
            
            if (!$data || (is_object($data) && empty((array)$data))) {
                return redirect()->back()->with('error', 'No data found for export.');
            }
            
            $fileName = $this->generateFileName($type, $filters);
            
            // Log export
            $this->logReportExport($type, 'pdf', $filters);
            
            // Determine view name
            $viewName = 'admin.reports.exports.pdf.' . str_replace('-', '_', $type);
            
            // Check if view exists, fallback to default
            if (!view()->exists($viewName)) {
                $viewName = 'admin.reports.exports.pdf.default';
            }
            
            // Generate PDF
            $pdf = Pdf::loadView($viewName, [
                'data' => $data,
                'filters' => $filters,
                'generated_at' => now()->format('Y-m-d H:i:s'),
                'generated_by' => Auth::user()->name ?? 'System'
            ])->setPaper('a4', 'landscape');
            
            return $pdf->download($fileName . '.pdf');
        } catch (\Exception $e) {
            \Log::error('Error exporting to PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error exporting to PDF: ' . $e->getMessage());
        }
    }

    /**
     * View Report History
     */
    public function reportHistory(Request $request)
    {
        try {
            $query = ReportLog::with('user')
                ->when($request->filled('type'), function($q) use ($request) {
                    $q->where('report_type', $request->type);
                })
                ->when($request->filled('status'), function($q) use ($request) {
                    $q->where('status', $request->status);
                })
                ->when($request->filled('user_id'), function($q) use ($request) {
                    $q->where('generated_by', $request->user_id);
                })
                ->when($request->filled('start_date'), function($q) use ($request) {
                    $q->whereDate('created_at', '>=', $request->start_date);
                })
                ->when($request->filled('end_date'), function($q) use ($request) {
                    $q->whereDate('created_at', '<=', $request->end_date);
                });
            
            $perPage = $request->input('per_page', 20);
            $reports = $query->orderBy('created_at', 'desc')->paginate($perPage);
            
            $reportTypes = ReportLog::select('report_type')->distinct()->pluck('report_type');
            $statuses = ['viewed', 'generated', 'downloaded', 'scheduled', 'failed'];
            $users = User::select('id', 'name', 'email')->get();
            
            return view('admin.reports.history', compact(
                'reports', 'reportTypes', 'statuses', 'users', 'perPage'
            ));
        } catch (\Exception $e) {
            \Log::error('Error loading report history: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading report history: ' . $e->getMessage());
        }
    }

    /**
     * View Specific Report
     */
    public function viewReport($id)
    {
        try {
            $report = Report::with(['user', 'logs'])->findOrFail($id);
            
            // Check permission
            if ($report->UserID != Auth::id() && !Auth::guard('admin')->user()->is_admin) {
                return redirect()->back()->with('error', 'You are not authorized to view this report.');
            }
            
            if (!$report->file_path || !Storage::disk('public')->exists($report->file_path)) {
                return redirect()->back()->with('error', 'Report is not generated yet or file has been deleted.');
            }
            
            // Log view
            $this->logReportDownload('report', ['report_id' => $id], $id);
            
            return view('admin.reports.view', compact('report'));
        } catch (\Exception $e) {
            \Log::error('Error viewing report: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error viewing report: ' . $e->getMessage());
        }
    }

    /**
     * Download Report File
     */
    public function downloadReport($id)
    {
        try {
            $report = Report::findOrFail($id);
            
            // Check permission
            if ($report->UserID != Auth::id() && !Auth::guard('admin')->user()->is_admin) {
                return redirect()->back()->with('error', 'You are not authorized to download this report.');
            }
            
            if (!$report->file_path) {
                return redirect()->back()->with('error', 'Report file not found.');
            }
            
            $filePath = storage_path('app/public/' . $report->file_path);
            
            if (!file_exists($filePath)) {
                return redirect()->back()->with('error', 'Report file not found.');
            }
            
            // Log download
            $this->logReportDownload('report', ['report_id' => $id], $id);
            
            return response()->download($filePath, $report->report_name . '.' . $report->format);
        } catch (\Exception $e) {
            \Log::error('Error downloading report: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error downloading report: ' . $e->getMessage());
        }
    }

    /**
     * Generate Report Now
     */
    public function generateReport(Request $request)
    {
        try {
            $request->validate([
                'report_type' => 'required|string|in:monthly,category-wise,yearly,budget-alert,custom',
                'report_name' => 'required|string|max:255',
                'format' => 'required|in:pdf,excel,csv',
            ]);
            
            // Create report record
            $report = Report::create([
                'report_name' => $request->input('report_name'),
                'report_type' => $request->input('report_type'),
                'UserID' => Auth::id(),
                'filters' => $request->except(['_token', 'report_type', 'report_name', 'format']),
                'format' => $request->input('format'),
                'budget_alert' => $request->input('budget_alert', false),
                'status' => 'pending',
            ]);
            
            // Log report generation
            $this->logReportGeneration($request->input('report_type'), 
                $request->except(['_token', 'report_type', 'report_name']), 
                $report->id
            );
            
            // Generate report immediately
            $this->generateReportFile($report);
            
            return redirect()->route('admin.reports.view', $report->id)
                ->with('success', 'Report generated successfully.');
                
        } catch (\Exception $e) {
            \Log::error('Failed to generate report: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to generate report: ' . $e->getMessage());
        }
    }

    /**
     * Delete Report
     */
    public function deleteReport($id)
    {
        try {
            $report = Report::findOrFail($id);
            
            // Check permission
            if ($report->UserID != Auth::id() && !Auth::guard('admin')->user()->is_admin) {
                return redirect()->back()->with('error', 'You are not authorized to delete this report.');
            }
            
            // Delete file if exists
            if ($report->file_path && Storage::disk('public')->exists($report->file_path)) {
                Storage::disk('public')->delete($report->file_path);
            }
            
            // Delete associated logs
            ReportLog::where('report_id', $id)->delete();
            
            $report->delete();
            
            return redirect()->route('admin.reports.history')
                ->with('success', 'Report deleted successfully.');
        } catch (\Exception $e) {
            \Log::error('Error deleting report: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error deleting report: ' . $e->getMessage());
        }
    }

    /**
     * Generate report file
     */
    private function generateReportFile(Report $report)
    {
        try {
            // Get data based on report type
            $data = $this->getDataForReport($report);
            
            if (!$data) {
                throw new \Exception('No data found for report generation.');
            }
            
            // Generate file based on format
            $fileName = 'reports/' . time() . '_' . Str::slug($report->report_name) . '.' . $report->format;
            
            if ($report->format == 'pdf') {
                $viewName = 'admin.reports.templates.' . str_replace('-', '_', $report->report_type);
                
                if (!view()->exists($viewName)) {
                    $viewName = 'admin.reports.templates.default';
                }
                
                $pdf = Pdf::loadView($viewName, [
                    'data' => $data,
                    'report' => $report,
                    'generated_at' => now(),
                    'generated_by' => Auth::user()->name ?? 'System'
                ]);
                
                if ($report->report_type === 'monthly' || $report->report_type === 'yearly') {
                    $pdf->setPaper('a4', 'landscape');
                } else {
                    $pdf->setPaper('a4', 'portrait');
                }
                
                Storage::disk('public')->put($fileName, $pdf->output());
                
            } else {
                // Handle Excel/CSV export
                $exportClass = 'App\\Exports\\' . Str::studly($report->report_type) . 'Export';
                
                if (class_exists($exportClass)) {
                    $export = new $exportClass($report->filters);
                    $fileExtension = $report->format === 'csv' ? 'csv' : 'xlsx';
                    
                    if ($report->format === 'csv') {
                        Excel::store($export, $fileName, 'public', \Maatwebsite\Excel\Excel::CSV);
                    } else {
                        Excel::store($export, $fileName, 'public', \Maatwebsite\Excel\Excel::XLSX);
                    }
                } else {
                    // Fallback to FastExcel for simple exports
                    $this->generateSimpleExcelReport($report, $fileName);
                }
            }
            
            // Update report with file path and status
            $report->update([
                'file_path' => $fileName,
                'status' => 'completed',
                'generated_at' => now(),
            ]);
            
            // Log successful generation
            $this->logReportGeneration($report->report_type, $report->filters, $report->id);
            
        } catch (\Exception $e) {
            // Update report status
            $report->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
            
            // Log failure
            $this->logReportFailure($report->report_type, $report->filters, $report->id, $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate simple Excel report as fallback
     */
    private function generateSimpleExcelReport(Report $report, $fileName)
    {
        $data = $this->getDataForReport($report);
        
        if (!$data) {
            throw new \Exception('No data available for export.');
        }
        
        if ($report->report_type === 'monthly') {
            $exportData = Transaction::whereMonth('date', $report->filters['month'] ?? date('m'))
                ->whereYear('date', $report->filters['year'] ?? date('Y'))
                ->when(isset($report->filters['user_id']), function($q) use ($report) {
                    $q->where('user_id', $report->filters['user_id']);
                })
                ->get()
                ->map(function ($transaction) {
                    return [
                        'Date' => $transaction->date->format('Y-m-d'),
                        'Type' => $transaction->type,
                        'Amount' => $transaction->amount,
                        'Description' => $transaction->description,
                        'Category' => $transaction->category->CategoryName ?? 'N/A',
                    ];
                });
        } else {
            // Default export format
            $exportData = collect([['Data' => 'No specific export format defined']]);
        }
        
        if ($report->format === 'csv') {
            (new FastExcel($exportData))->export(storage_path('app/public/' . $fileName));
        } else {
            (new FastExcel($exportData))->export(storage_path('app/public/' . $fileName));
        }
    }

    /**
     * Get Report Statistics for Dashboard
     */
    private function getReportStatistics()
    {
        try {
            $admin = Auth::guard('admin')->user();
            
            // Get current month data
            $currentMonth = Carbon::now()->month;
            $currentYear = Carbon::now()->year;
            
            $monthlyData = $this->reportService->monthlySummary($currentMonth, $currentYear, null);
            $lastMonthData = $this->reportService->monthlySummary(
                $currentMonth == 1 ? 12 : $currentMonth - 1,
                $currentMonth == 1 ? $currentYear - 1 : $currentYear,
                null
            );
            
            // Calculate growth percentages safely
            $incomeGrowth = 0;
            if ($lastMonthData && $lastMonthData->total_income > 0 && $monthlyData) {
                $incomeGrowth = (($monthlyData->total_income - $lastMonthData->total_income) / $lastMonthData->total_income) * 100;
            }
            
            $expenseGrowth = 0;
            if ($lastMonthData && $lastMonthData->total_expense > 0 && $monthlyData) {
                $expenseGrowth = (($monthlyData->total_expense - $lastMonthData->total_expense) / $lastMonthData->total_expense) * 100;
            }
            
            // Get report counts
            $totalReports = Report::count();
            $reportsToday = Report::whereDate('created_at', Carbon::today())->count();
            $pendingReports = Report::where('status', 'pending')->count();
            $completedReports = Report::where('status', 'completed')->count();
            $failedReports = Report::where('status', 'failed')->count();
            
            // Get budget alerts
            $budgetAlerts = $this->reportService->budgetAlertReport(null);
            $budgetAlertsCount = $budgetAlerts ? $budgetAlerts->count() : 0;
            
            // Get user counts
            $totalUsers = User::count();
            $activeUsers = User::whereHas('transactions', function($q) {
                $q->whereDate('created_at', '>=', Carbon::now()->subMonth());
            })->count();
            
            // Get recent activity
            $recentActivity = ReportLog::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            
            return [
                'total_reports' => $totalReports,
                'pdf_count' => Report::where('format', 'pdf')->count(),
                'excel_count' => Report::where('format', 'excel')->count(),
                'csv_count' => Report::where('format', 'csv')->count(),
                'pending_reports' => $pendingReports,
                'completed_reports' => $completedReports,
                'failed_reports' => $failedReports,
                'completed_today' => $reportsToday,
                'monthly_income' => $monthlyData ? $monthlyData->total_income : 0,
                'monthly_expense' => $monthlyData ? $monthlyData->total_expense : 0,
                'net_balance' => $monthlyData ? $monthlyData->net_balance : 0,
                'income_growth' => round($incomeGrowth, 2),
                'expense_growth' => round($expenseGrowth, 2),
                'budget_alerts' => $budgetAlertsCount,
                'total_transactions' => $monthlyData ? $monthlyData->total_transactions : 0,
                'total_users' => $totalUsers,
                'active_users' => $activeUsers,
                'recent_activity' => $recentActivity,
            ];
        } catch (\Exception $e) {
            \Log::error('Error getting report statistics: ' . $e->getMessage());
            return [
                'total_reports' => 0,
                'pdf_count' => 0,
                'excel_count' => 0,
                'csv_count' => 0,
                'pending_reports' => 0,
                'completed_reports' => 0,
                'failed_reports' => 0,
                'completed_today' => 0,
                'monthly_income' => 0,
                'monthly_expense' => 0,
                'net_balance' => 0,
                'income_growth' => 0,
                'expense_growth' => 0,
                'budget_alerts' => 0,
                'total_transactions' => 0,
                'total_users' => 0,
                'active_users' => 0,
                'recent_activity' => collect(),
            ];
        }
    }

    /**
     * Generate filename for exports
     */
    private function generateFileName($type, $filters)
    {
        $date = date('Y-m-d');
        $time = date('H-i-s');
        $userId = Auth::id();
        
        switch ($type) {
            case 'monthly':
                $month = $filters['month'] ?? date('m');
                $year = $filters['year'] ?? date('Y');
                $monthName = Carbon::createFromDate($year, $month, 1)->format('F');
                return "monthly-report-{$monthName}-{$year}-{$date}-{$time}-{$userId}";
                
            case 'category-wise':
                $startDate = $filters['start_date'] ?? date('Y-m-d');
                $endDate = $filters['end_date'] ?? date('Y-m-d');
                $start = Carbon::parse($startDate)->format('Ymd');
                $end = Carbon::parse($endDate)->format('Ymd');
                return "category-report-{$start}-{$end}-{$date}-{$time}-{$userId}";
                
            case 'yearly':
                $year = $filters['year'] ?? date('Y');
                return "yearly-report-{$year}-{$date}-{$time}-{$userId}";
                
            case 'budget-alert':
                return "budget-alert-report-{$date}-{$time}-{$userId}";
                
            case 'custom':
                return "custom-report-{$date}-{$time}-{$userId}";
                
            default:
                return "report-{$date}-{$time}-{$userId}";
        }
    }

    /**
     * Log report view
     */
    private function logReportView($type, $parameters = [])
    {
        try {
            ReportLog::create([
                'report_type' => $type,
                'generated_by' => Auth::id(),
                'status' => 'viewed',
                'parameters' => $parameters,
                'generated_at' => now(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to log report view: ' . $e->getMessage());
        }
    }

    /**
     * Log report generation
     */
    private function logReportGeneration($type, $parameters = [], $reportId = null)
    {
        try {
            ReportLog::create([
                'report_type' => $type,
                'generated_by' => Auth::id(),
                'status' => 'generated',
                'parameters' => $parameters,
                'generated_at' => now(),
                'report_id' => $reportId,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to log report generation: ' . $e->getMessage());
        }
    }

    /**
     * Log report export
     */
    private function logReportExport($type, $format, $parameters = [])
    {
        try {
            ReportLog::create([
                'report_type' => $type,
                'generated_by' => Auth::id(),
                'status' => 'exported',
                'format' => $format,
                'parameters' => $parameters,
                'generated_at' => now(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to log report export: ' . $e->getMessage());
        }
    }

    /**
     * Log report download
     */
    private function logReportDownload($type, $parameters = [], $reportId = null)
    {
        try {
            ReportLog::create([
                'report_type' => $type,
                'generated_by' => Auth::id(),
                'status' => 'downloaded',
                'parameters' => $parameters,
                'generated_at' => now(),
                'report_id' => $reportId,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to log report download: ' . $e->getMessage());
        }
    }

    /**
     * Log report failure
     */
    private function logReportFailure($type, $parameters = [], $reportId = null, $error = '')
    {
        try {
            ReportLog::create([
                'report_type' => $type,
                'generated_by' => Auth::id(),
                'status' => 'failed',
                'parameters' => array_merge($parameters, ['error' => substr($error, 0, 500)]),
                'generated_at' => now(),
                'report_id' => $reportId,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to log report failure: ' . $e->getMessage());
        }
    }

    /**
     * Get quick date ranges
     */
    private function getQuickDateRanges()
    {
        $now = Carbon::now();
        
        return [
            [
                'start' => $now->copy()->startOfMonth()->format('Y-m-d'),
                'end' => $now->copy()->endOfMonth()->format('Y-m-d'),
                'label' => 'This Month'
            ],
            [
                'start' => $now->copy()->subMonth()->startOfMonth()->format('Y-m-d'),
                'end' => $now->copy()->subMonth()->endOfMonth()->format('Y-m-d'),
                'label' => 'Last Month'
            ],
            [
                'start' => $now->copy()->startOfQuarter()->format('Y-m-d'),
                'end' => $now->copy()->endOfQuarter()->format('Y-m-d'),
                'label' => 'This Quarter'
            ],
            [
                'start' => $now->copy()->subQuarter()->startOfQuarter()->format('Y-m-d'),
                'end' => $now->copy()->subQuarter()->endOfQuarter()->format('Y-m-d'),
                'label' => 'Last Quarter'
            ],
            [
                'start' => $now->copy()->startOfYear()->format('Y-m-d'),
                'end' => $now->copy()->endOfYear()->format('Y-m-d'),
                'label' => 'This Year'
            ],
            [
                'start' => $now->copy()->subYear()->startOfYear()->format('Y-m-d'),
                'end' => $now->copy()->subYear()->endOfYear()->format('Y-m-d'),
                'label' => 'Last Year'
            ],
            [
                'start' => $now->copy()->subDays(7)->format('Y-m-d'),
                'end' => $now->copy()->format('Y-m-d'),
                'label' => 'Last 7 Days'
            ],
            [
                'start' => $now->copy()->subDays(30)->format('Y-m-d'),
                'end' => $now->copy()->format('Y-m-d'),
                'label' => 'Last 30 Days'
            ],
        ];
    }

    /**
     * Get months list
     */
    private function getMonthsList()
    {
        return [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ];
    }

    /**
     * Get monthly trend data
     */
    private function getMonthlyTrendData($month, $year, $userId = null)
    {
        try {
            $startDate = Carbon::createFromDate($year, $month, 1)->subMonths(5);
            $endDate = Carbon::createFromDate($year, $month, 1);
            
            $query = DB::table('transactions')
                ->select(
                    DB::raw('DATE_FORMAT(date, "%Y-%m") as month'),
                    DB::raw('SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as income'),
                    DB::raw('SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as expense'),
                    DB::raw('COUNT(*) as count')
                )
                ->whereBetween('date', [$startDate, $endDate]);
            
            if ($userId) {
                $query->where('user_id', $userId);
            }
            
            $data = $query->groupBy(DB::raw('DATE_FORMAT(date, "%Y-%m")'))
                ->orderBy('month')
                ->get();
            
            return (object) [
                'labels' => $data->pluck('month')->map(function($date) {
                    return Carbon::createFromFormat('Y-m', $date)->format('M Y');
                })->toArray(),
                'income' => $data->pluck('income')->toArray(),
                'expense' => $data->pluck('expense')->toArray(),
                'count' => $data->pluck('count')->toArray(),
            ];
        } catch (\Exception $e) {
            \Log::error('Error getting monthly trend data: ' . $e->getMessage());
            return (object) [
                'labels' => [],
                'income' => [],
                'expense' => [],
                'count' => [],
            ];
        }
    }

    /**
     * Get category breakdown
     */
    private function getCategoryBreakdown($month, $year, $userId = null)
    {
        try {
            $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth();
            
            $query = DB::table('categories')
                ->select(
                    'categories.CategoryID as id',
                    'categories.CategoryName as name',
                    'categories.Type as type',
                    DB::raw('COALESCE(SUM(transactions.Amount), 0) as amount'),
                    DB::raw('COUNT(transactions.TransactionID) as count')
                )
                ->leftJoin('transactions', function($join) use ($startDate, $endDate, $userId) {
                    $join->on('categories.CategoryID', '=', 'transactions.CategoryID')
                        ->whereBetween('transactions.Date', [$startDate, $endDate]);
                        
                    if ($userId) {
                        $join->where('transactions.UserID', $userId);
                    }
                })
                ->groupBy('categories.CategoryID', 'categories.CategoryName', 'categories.Type')
                ->orderBy('amount', 'desc');
            
            $categories = $query->get();
            
            // Calculate totals
            $totalIncome = $categories->where('type', 'Income')->sum('amount');
            $totalExpense = $categories->where('type', 'Expense')->sum('amount');
            
            // Add percentages
            $categories->each(function($category) use ($totalIncome, $totalExpense) {
                $total = $category->type == 'Income' ? $totalIncome : $totalExpense;
                $category->percentage = $total > 0 ? round(($category->amount / $total) * 100, 2) : 0;
            });
            
            // Filter out categories with 0 amount
            $categories = $categories->filter(function($category) {
                return $category->amount > 0;
            })->values();
            
            return (object) [
                'income' => $categories->where('type', 'Income')->values(),
                'expense' => $categories->where('type', 'Expense')->values(),
                'total_income' => $totalIncome,
                'total_expense' => $totalExpense,
            ];
        } catch (\Exception $e) {
            \Log::error('Error getting category breakdown: ' . $e->getMessage());
            return (object) [
                'income' => collect(),
                'expense' => collect(),
                'total_income' => 0,
                'total_expense' => 0,
            ];
        }
    }

    /**
     * Get daily data
     */
    private function getDailyData($month, $year, $userId = null)
    {
        try {
            $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
            $labels = [];
            $income = [];
            $expense = [];
            
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $date = Carbon::createFromDate($year, $month, $day);
                $labels[] = $date->format('d');
                
                $query = DB::table('transactions')
                    ->select(
                        DB::raw('SUM(CASE WHEN Type = "Income" THEN Amount ELSE 0 END) as income'),
                        DB::raw('SUM(CASE WHEN Type = "Expense" THEN Amount ELSE 0 END) as expense')
                    )
                    ->whereDate('Date', $date->format('Y-m-d'));
                    
                if ($userId) {
                    $query->where('UserID', $userId);
                }
                
                $data = $query->first();
                $income[] = $data->income ?? 0;
                $expense[] = $data->expense ?? 0;
            }
            
            return (object) [
                'labels' => $labels,
                'income' => $income,
                'expense' => $expense,
            ];
        } catch (\Exception $e) {
            \Log::error('Error getting daily data: ' . $e->getMessage());
            return (object) [
                'labels' => [],
                'income' => [],
                'expense' => [],
            ];
        }
    }

    /**
     * Get growth data
     */
    private function getGrowthData($month, $year, $userId = null)
    {
        try {
            $currentData = $this->reportService->monthlySummary($month, $year, $userId);
            
            if (!$currentData) {
                return (object) [
                    'income_growth' => 0,
                    'expense_growth' => 0,
                    'current_income' => 0,
                    'current_expense' => 0,
                    'previous_income' => 0,
                    'previous_expense' => 0,
                ];
            }
            
            // Get previous month data
            $prevMonth = $month == 1 ? 12 : $month - 1;
            $prevYear = $month == 1 ? $year - 1 : $year;
            $prevData = $this->reportService->monthlySummary($prevMonth, $prevYear, $userId);
            
            // Calculate growth percentages safely
            $incomeGrowth = 0;
            if ($prevData && $prevData->total_income > 0) {
                $incomeGrowth = (($currentData->total_income - $prevData->total_income) / $prevData->total_income) * 100;
            } elseif ($currentData->total_income > 0) {
                $incomeGrowth = 100;
            }
            
            $expenseGrowth = 0;
            if ($prevData && $prevData->total_expense > 0) {
                $expenseGrowth = (($currentData->total_expense - $prevData->total_expense) / $prevData->total_expense) * 100;
            } elseif ($currentData->total_expense > 0) {
                $expenseGrowth = 100;
            }
            
            return (object) [
                'income_growth' => round($incomeGrowth, 2),
                'expense_growth' => round($expenseGrowth, 2),
                'current_income' => $currentData->total_income ?? 0,
                'current_expense' => $currentData->total_expense ?? 0,
                'previous_income' => $prevData ? $prevData->total_income : 0,
                'previous_expense' => $prevData ? $prevData->total_expense : 0,
            ];
        } catch (\Exception $e) {
            \Log::error('Error getting growth data: ' . $e->getMessage());
            return (object) [
                'income_growth' => 0,
                'expense_growth' => 0,
                'current_income' => 0,
                'current_expense' => 0,
                'previous_income' => 0,
                'previous_expense' => 0,
            ];
        }
    }

    /**
     * Sort categories
     */
    private function sortCategories($categories, $sort, $order)
    {
        if (!$categories || $categories->isEmpty()) {
            return collect();
        }
        
        $sorted = $categories->sortBy(function($category) use ($sort) {
            switch ($sort) {
                case 'name': 
                    return strtolower($category->name ?? '');
                case 'transactions': 
                    return $category->transaction_count ?? 0;
                case 'average': 
                    return $category->average_amount ?? 0;
                default: 
                    return $category->total_amount ?? 0;
            }
        }, SORT_REGULAR, $order == 'desc');
        
        return $sorted->values();
    }

    /**
     * Get category summary
     */
    private function getCategorySummary($categories, $startDate, $endDate, $userId = null)
    {
        if (!$categories || $categories->isEmpty()) {
            return (object) [
                'total_categories' => 0,
                'income_categories' => 0,
                'expense_categories' => 0,
                'total_income' => 0,
                'total_expense' => 0,
                'total_amount' => 0,
                'total_transactions' => 0,
                'avg_transaction' => 0,
                'top_category' => 'N/A',
                'top_category_amount' => 0,
                'income_percentage' => 0,
                'expense_percentage' => 0,
            ];
        }
        
        $totalIncome = $categories->where('type', 'income')->sum('total_amount');
        $totalExpense = $categories->where('type', 'expense')->sum('total_amount');
        $totalAmount = $totalIncome + $totalExpense;
        
        $totalTransactions = $categories->sum('transaction_count');
        $avgTransaction = $totalTransactions > 0 ? round($totalAmount / $totalTransactions, 2) : 0;
        
        $topCategory = $categories->first();
        
        $incomeCategories = $categories->where('type', 'income')->count();
        $expenseCategories = $categories->where('type', 'expense')->count();
        
        $incomePercentage = $totalAmount > 0 ? round(($totalIncome / $totalAmount) * 100, 2) : 0;
        $expensePercentage = $totalAmount > 0 ? round(($totalExpense / $totalAmount) * 100, 2) : 0;
        
        return (object) [
            'total_categories' => $categories->count(),
            'income_categories' => $incomeCategories,
            'expense_categories' => $expenseCategories,
            'total_income' => round($totalIncome, 2),
            'total_expense' => round($totalExpense, 2),
            'total_amount' => round($totalAmount, 2),
            'total_transactions' => $totalTransactions,
            'avg_transaction' => $avgTransaction,
            'top_category' => $topCategory ? $topCategory->name : 'N/A',
            'top_category_amount' => $topCategory ? round($topCategory->total_amount, 2) : 0,
            'income_percentage' => $incomePercentage,
            'expense_percentage' => $expensePercentage,
        ];
    }

    /**
     * Get year statistics
     */
    private function getYearStatistics($year, $userId = null)
    {
        try {
            $data = $this->reportService->yearlySummary($year, $userId);
            
            if (!$data) {
                return (object) [
                    'total_income' => 0,
                    'total_expense' => 0,
                    'net_balance' => 0,
                    'best_month' => null,
                    'worst_month' => null,
                    'avg_monthly_income' => 0,
                    'avg_monthly_expense' => 0,
                    'monthly_data' => collect(),
                ];
            }
            
            $months = $data->months ?? collect();
            
            $totalIncome = $months->sum('monthly_income');
            $totalExpense = $months->sum('monthly_expense');
            $netBalance = $totalIncome - $totalExpense;
            
            $bestMonth = $months->sortByDesc('monthly_balance')->first();
            $worstMonth = $months->sortBy('monthly_balance')->first();
            
            $avgMonthlyIncome = $months->avg('monthly_income');
            $avgMonthlyExpense = $months->avg('monthly_expense');
            
            return (object) [
                'total_income' => round($totalIncome, 2),
                'total_expense' => round($totalExpense, 2),
                'net_balance' => round($netBalance, 2),
                'best_month' => $bestMonth,
                'worst_month' => $worstMonth,
                'avg_monthly_income' => round($avgMonthlyIncome, 2),
                'avg_monthly_expense' => round($avgMonthlyExpense, 2),
                'monthly_data' => $months,
            ];
        } catch (\Exception $e) {
            \Log::error('Error getting year statistics: ' . $e->getMessage());
            return (object) [
                'total_income' => 0,
                'total_expense' => 0,
                'net_balance' => 0,
                'best_month' => null,
                'worst_month' => null,
                'avg_monthly_income' => 0,
                'avg_monthly_expense' => 0,
                'monthly_data' => collect(),
            ];
        }
    }

    /**
     * Get data for PDF export
     */
    private function getDataForPdfExport($type, $filters)
    {
        try {
            switch ($type) {
                case 'monthly':
                    $month = $filters['month'] ?? date('m');
                    $year = $filters['year'] ?? date('Y');
                    $userId = $filters['user_id'] ?? null;
                    
                    $data = $this->reportService->monthlySummary($month, $year, $userId);
                    
                    if (!$data) {
                        return null;
                    }
                    
                    $data->month_name = Carbon::createFromDate($year, $month, 1)->format('F Y');
                    $data->category_breakdown = $this->getCategoryBreakdown($month, $year, $userId);
                    $data->daily_data = $this->getDailyData($month, $year, $userId);
                    $data->growth_data = $this->getGrowthData($month, $year, $userId);
                    
                    // Get user info if filtered
                    if ($userId) {
                        $data->user = User::find($userId);
                    }
                    
                    return $data;
                    
                case 'category-wise':
                    $startDate = $filters['start_date'] ?? date('Y-m-01');
                    $endDate = $filters['end_date'] ?? date('Y-m-t');
                    $userId = $filters['user_id'] ?? null;
                    $categoryType = $filters['type'] ?? null;
                    
                    $categories = $this->reportService->categoryWiseSummary($startDate, $endDate, $userId);
                    
                    if ($categoryType && in_array($categoryType, ['income', 'expense'])) {
                        $categories = $categories->where('type', $categoryType);
                    }
                    
                    $summary = $this->getCategorySummary($categories, $startDate, $endDate, $userId);
                    
                    // Get user info if filtered
                    $user = null;
                    if ($userId) {
                        $user = User::find($userId);
                    }
                    
                    return (object) [
                        'categories' => $categories,
                        'summary' => $summary,
                        'start_date' => Carbon::parse($startDate)->format('d M Y'),
                        'end_date' => Carbon::parse($endDate)->format('d M Y'),
                        'filters' => $filters,
                        'user' => $user,
                    ];
                    
                case 'yearly':
                    $year = $filters['year'] ?? date('Y');
                    $userId = $filters['user_id'] ?? null;
                    
                    $data = $this->reportService->yearlySummary($year, $userId);
                    
                    if (!$data) {
                        return null;
                    }
                    
                    $data->year = $year;
                    $data->stats = $this->getYearStatistics($year, $userId);
                    
                    // Get user info if filtered
                    if ($userId) {
                        $data->user = User::find($userId);
                    }
                    
                    return $data;
                    
                case 'budget-alert':
                    $userId = $filters['user_id'] ?? null;
                    
                    $alerts = $this->reportService->budgetAlertReport($userId);
                    
                    if (!$alerts || $alerts->isEmpty()) {
                        return null;
                    }
                    
                    $summary = [
                        'total_alerts' => $alerts->count(),
                        'critical_alerts' => $alerts->where('percentage_used', '>=', 90)->count(),
                        'warning_alerts' => $alerts->whereBetween('percentage_used', [80, 89])->count(),
                        'total_budget' => $alerts->sum('budget'),
                        'total_spent' => $alerts->sum('spent'),
                        'remaining_budget' => $alerts->sum('budget') - $alerts->sum('spent'),
                    ];
                    
                    // Get user info if filtered
                    $user = null;
                    if ($userId) {
                        $user = User::find($userId);
                    }
                    
                    return (object) [
                        'alerts' => $alerts,
                        'summary' => $summary,
                        'user' => $user,
                        'generated_at' => now()->format('Y-m-d H:i:s'),
                    ];
                    
                default:
                    return null;
            }
        } catch (\Exception $e) {
            \Log::error('Error getting data for PDF export: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get data for report generation
     */
    private function getDataForReport(Report $report)
    {
        try {
            $filters = $report->filters ?? [];
            
            switch ($report->report_type) {
                case 'monthly':
                    $month = $filters['month'] ?? date('m');
                    $year = $filters['year'] ?? date('Y');
                    $userId = $filters['user_id'] ?? null;
                    
                    return $this->reportService->monthlySummary($month, $year, $userId);
                    
                case 'category-wise':
                    $startDate = $filters['start_date'] ?? date('Y-m-01');
                    $endDate = $filters['end_date'] ?? date('Y-m-t');
                    $userId = $filters['user_id'] ?? null;
                    
                    return $this->reportService->categoryWiseSummary($startDate, $endDate, $userId);
                    
                case 'custom':
                    return $this->reportService->customReport($filters);
                    
                case 'budget':
                case 'budget-alert':
                    return $this->reportService->budgetAlertReport($filters['user_id'] ?? null);
                    
                case 'yearly':
                    $year = $filters['year'] ?? date('Y');
                    $userId = $filters['user_id'] ?? null;
                    
                    return $this->reportService->yearlySummary($year, $userId);
                    
                default:
                    return null;
            }
        } catch (\Exception $e) {
            \Log::error('Error getting data for report: ' . $e->getMessage());
            return null;
        }
    }
}