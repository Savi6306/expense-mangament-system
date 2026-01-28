<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseCategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = ExpenseCategory::where('is_active', true)
                        ->withCount(['expenses' => function($query) {
                            $query->where('employee_id', Auth::id())
                                  ->where('status', '!=', 'rejected');
                        }])
                        ->with(['expenses' => function($query) {
                            $query->where('employee_id', Auth::id())
                                  ->where('status', '!=', 'rejected')
                                  ->latest()
                                  ->limit(5);
                        }])
                        ->get();

        // Get user's expense statistics by category
        $expenseStats = ExpenseCategory::select('expense_categories.id', 'expense_categories.name', 
                                                'expense_categories.color', 'expense_categories.icon')
                        ->selectRaw('COALESCE(SUM(expenses.amount), 0) as total_amount')
                        ->selectRaw('COUNT(expenses.id) as expense_count')
                        ->leftJoin('expenses', function($join) {
                            $join->on('expense_categories.id', '=', 'expenses.category_id')
                                 ->where('expenses.employee_id', Auth::id())
                                 ->where('expenses.status', '!=', 'rejected')
                                 ->whereMonth('expenses.expense_date', now()->month)
                                 ->whereYear('expenses.expense_date', now()->year);
                        })
                        ->where('expense_categories.is_active', true)
                        ->groupBy('expense_categories.id', 'expense_categories.name', 
                                 'expense_categories.color', 'expense_categories.icon')
                        ->orderBy('total_amount', 'desc')
                        ->get();

        return view('employee.expenses.categories', compact('categories', 'expenseStats'));
    }
}