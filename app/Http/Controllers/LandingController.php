<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Carbon\Carbon;

class LandingController extends Controller
{
    /**
     * Display the landing page with real statistics
     */
    public function index()
    {
        // Get real statistics for landing page
        $stats = $this->getLandingStats();
        
        // Get expense categories for display
        // ✅ STATUS KO IS_ACTIVE SE REPLACE KAREN
        $categories = ExpenseCategory::where('is_active', 1)
            ->orderBy('name')
            ->limit(8)
            ->get();
            
        // Get recent approved expenses (for testimonials section)
        $recentExpenses = Expense::where('status', 'approved')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
            
        // Get monthly expense trend
        $monthlyTrend = $this->getMonthlyExpenseTrend();
        
        return view('landing.index', compact('stats', 'categories', 'recentExpenses', 'monthlyTrend'));
    }
    
    /**
     * Get statistics for landing page
     */
    private function getLandingStats()
    {
        // Total expenses count
        $totalExpenses = Expense::count();
        
        // Approved expenses
        $approvedExpenses = Expense::where('status', 'approved')->count();
        
        // Pending expenses
        $pendingExpenses = Expense::where('status', 'pending')->count();
        
        // Rejected expenses
        $rejectedExpenses = Expense::where('status', 'rejected')->count();
        
        // Total amount
        $totalAmount = Expense::where('status', 'approved')->sum('amount');
        
        // Total users
        $totalUsers = User::count();
        
        // Active categories - ✅ IS_ACTIVE USE KAREN
        $activeCategories = ExpenseCategory::where('is_active', 1)->count();
        
        // This month's expenses
        $currentMonthExpenses = Expense::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
            
        return [
            'total_expenses' => $totalExpenses,
            'approved_expenses' => $approvedExpenses,
            'pending_expenses' => $pendingExpenses,
            'rejected_expenses' => $rejectedExpenses,
            'total_amount' => $totalAmount,
            'total_users' => $totalUsers,
            'active_categories' => $activeCategories,
            'current_month_expenses' => $currentMonthExpenses,
            'approval_rate' => $totalExpenses > 0 ? round(($approvedExpenses / $totalExpenses) * 100, 1) : 0,
        ];
    }
    
    /**
     * Get monthly expense trend for chart
     */
    private function getMonthlyExpenseTrend()
    {
        $sixMonthsAgo = Carbon::now()->subMonths(6);
        
        $expenses = Expense::where('created_at', '>=', $sixMonthsAgo)
            ->where('status', 'approved')
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(amount) as total')
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();
            
        $monthlyData = [];
        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun',
            7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec'
        ];
        
        foreach ($expenses as $expense) {
            $monthlyData[] = [
                'month' => $monthNames[$expense->month] . ' ' . $expense->year,
                'amount' => $expense->total,
            ];
        }
        
        return $monthlyData;
    }

    /**
     * Display about page
     */
    public function about()
    {
        $stats = $this->getLandingStats();
        return view('landing.about', compact('stats'));
    }

    /**
     * Display pricing page
     */
    public function pricing()
    {
        return view('landing.pricing');
    }

    /**
     * Display contact page
     */
    public function contact()
    {
        return view('landing.contact');
    }

    /**
     * Display features page
     */
    public function features()
    {
        // ✅ FEATURES PAGE MEIN BHI IS_ACTIVE USE KAREN
        $categories = ExpenseCategory::where('is_active', 1)
            ->orderBy('name')
            ->get();
        return view('landing.features', compact('categories'));
    }

    /**
     * Handle contact form submission
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Here you can add email sending logic
        // For example: Mail::to('contact@expensemaster.com')->send(new ContactMail($request->all()));
        
        return back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}