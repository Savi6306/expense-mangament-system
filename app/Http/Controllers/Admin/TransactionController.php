<?php
// app/Http\Controllers\Admin\TransactionController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\ExpenseCategory;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Display a listing of transactions
     */
    public function index(Request $request)
    {
        // Get filters from request
        $filters = [
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'type' => $request->input('type'),
            'status' => $request->input('status'),
            'category_id' => $request->input('category_id'),
            'user_id' => $request->input('user_id'),
            'department_id' => $request->input('department_id'),
            'payment_method' => $request->input('payment_method'),
            'search' => $request->input('search'),
        ];

        // Build query
        $query = Transaction::with(['category', 'user', 'department', 'creator', 'updater'])
            ->when($filters['start_date'], function($q, $startDate) {
                $q->whereDate('date', '>=', $startDate);
            })
            ->when($filters['end_date'], function($q, $endDate) {
                $q->whereDate('date', '<=', $endDate);
            })
            ->when($filters['type'], function($q, $type) {
                $q->where('type', $type);
            })
            ->when($filters['status'], function($q, $status) {
                $q->where('status', $status);
            })
            ->when($filters['category_id'], function($q, $categoryId) {
                $q->where('category_id', $categoryId);
            })
            ->when($filters['user_id'], function($q, $userId) {
                $q->where('user_id', $userId);
            })
            ->when($filters['department_id'], function($q, $departmentId) {
                $q->where('department_id', $departmentId);
            })
            ->when($filters['payment_method'], function($q, $paymentMethod) {
                $q->where('payment_method', $paymentMethod);
            })
            ->when($filters['search'], function($q, $search) {
                $q->where(function($query) use ($search) {
                    $query->where('description', 'like', "%{$search}%")
                          ->orWhere('reference_number', 'like', "%{$search}%")
                          ->orWhere('notes', 'like', "%{$search}%")
                          ->orWhere('amount', 'like', "%{$search}%");
                });
            });

        // Get summary statistics
        $summary = $this->getTransactionSummary($query);

        // Paginate results
        $transactions = $query->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(50)
            ->withQueryString();

        // Get filter options
        $categories = ExpenseCategory::all();
        $users = User::all();
        $departments = Department::all();
        
        $paymentMethods = ['cash', 'bank_transfer', 'cheque', 'credit_card', 'debit_card', 'upi', 'other'];
        $types = ['income', 'expense'];
        $statuses = ['pending', 'completed', 'cancelled'];

        return view('admin.transactions.index', compact(
            'transactions',
            'filters',
            'summary',
            'categories',
            'users',
            'departments',
            'paymentMethods',
            'types',
            'statuses'
        ));
    }

    /**
     * Show the form for creating a new transaction
     */
    public function create()
    {
        $categories = ExpenseCategory::all();
        $users = User::all();
        $departments = Department::all();
        
        $paymentMethods = ['cash', 'bank_transfer', 'cheque', 'credit_card', 'debit_card', 'upi', 'other'];
        $types = ['income', 'expense'];
        $statuses = ['pending', 'completed', 'cancelled'];

        return view('admin.transactions.create', compact(
            'categories',
            'users',
            'departments',
            'paymentMethods',
            'types',
            'statuses'
        ));
    }

    /**
     * Store a newly created transaction
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:income,expense',
            'status' => 'required|in:pending,completed,cancelled',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'nullable|exists:users,id',
            'department_id' => 'nullable|exists:departments,id',
            'payment_method' => 'required|in:cash,bank_transfer,cheque,credit_card,debit_card,upi,other',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Add created_by
        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        // Create transaction
        $transaction = Transaction::create($validated);

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction created successfully!');
    }

    /**
     * Display the specified transaction
     */
    public function show($id)
    {
        $transaction = Transaction::with(['category', 'user', 'department', 'creator', 'updater'])
            ->findOrFail($id);

        return view('admin.transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing a transaction
     */
    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);
        
        $categories = Category::all();
        $users = User::all();
        $departments = Department::all();
        
        $paymentMethods = ['cash', 'bank_transfer', 'cheque', 'credit_card', 'debit_card', 'upi', 'other'];
        $types = ['income', 'expense'];
        $statuses = ['pending', 'completed', 'cancelled'];

        return view('admin.transactions.edit', compact(
            'transaction',
            'categories',
            'users',
            'departments',
            'paymentMethods',
            'types',
            'statuses'
        ));
    }

    /**
     * Update the specified transaction
     */
    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $validated = $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:income,expense',
            'status' => 'required|in:pending,completed,cancelled',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'nullable|exists:users,id',
            'department_id' => 'nullable|exists:departments,id',
            'payment_method' => 'required|in:cash,bank_transfer,cheque,credit_card,debit_card,upi,other',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Add updated_by
        $validated['updated_by'] = Auth::id();

        // Update transaction
        $transaction->update($validated);

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction updated successfully!');
    }

    /**
     * Remove the specified transaction
     */
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction deleted successfully!');
    }

    /**
     * Get transaction summary statistics
     */
    private function getTransactionSummary($query)
    {
        $clone = clone $query;
        
        $totalIncome = (clone $clone)->where('type', 'income')->sum('amount');
        $totalExpense = (clone $clone)->where('type', 'expense')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;
        
        $pendingCount = (clone $clone)->where('status', 'pending')->count();
        $completedCount = (clone $clone)->where('status', 'completed')->count();
        $cancelledCount = (clone $clone)->where('status', 'cancelled')->count();
        
        $averageAmount = (clone $clone)->avg('amount');
        $totalCount = (clone $clone)->count();

        return [
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'net_balance' => $netBalance,
            'pending_count' => $pendingCount,
            'completed_count' => $completedCount,
            'cancelled_count' => $cancelledCount,
            'average_amount' => $averageAmount,
            'total_count' => $totalCount,
            'income_percentage' => $totalCount > 0 ? ($totalIncome / ($totalIncome + $totalExpense)) * 100 : 0,
            'expense_percentage' => $totalCount > 0 ? ($totalExpense / ($totalIncome + $totalExpense)) * 100 : 0,
        ];
    }

    /**
     * Export transactions to Excel
     */
    public function exportExcel(Request $request)
    {
        $filters = $request->except('_token');
        
        // Similar query logic as index
        $query = Transaction::with(['category', 'user', 'department'])
            ->when($request->start_date, function($q, $startDate) {
                $q->whereDate('date', '>=', $startDate);
            })
            ->when($request->end_date, function($q, $endDate) {
                $q->whereDate('date', '<=', $endDate);
            })
            ->when($request->type, function($q, $type) {
                $q->where('type', $type);
            })
            ->when($request->category_id, function($q, $categoryId) {
                $q->where('category_id', $categoryId);
            });

        $transactions = $query->orderBy('date', 'desc')->get();

        // Create export logic here
        // You can use Laravel Excel package or simple CSV
        
        $filename = 'transactions-export-' . date('Y-m-d-H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'Date', 'Description', 'Type', 'Amount', 'Category', 
                'User', 'Department', 'Payment Method', 'Reference', 
                'Status', 'Notes'
            ]);
            
            // Data
            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->date,
                    $transaction->description,
                    ucfirst($transaction->type),
                    $transaction->amount,
                    $transaction->category->name ?? 'N/A',
                    $transaction->user->name ?? 'N/A',
                    $transaction->department->name ?? 'N/A',
                    ucwords(str_replace('_', ' ', $transaction->payment_method)),
                    $transaction->reference_number ?? 'N/A',
                    ucfirst($transaction->status),
                    $transaction->notes ?? '',
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Quick stats for dashboard
     */
    public function getQuickStats(Request $request)
    {
        $startDate = $request->input('start_date', date('Y-m-01'));
        $endDate = $request->input('end_date', date('Y-m-t'));

        $stats = Transaction::whereBetween('date', [$startDate, $endDate])
            ->selectRaw('
                SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as total_income,
                SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as total_expense,
                COUNT(*) as total_transactions,
                AVG(amount) as average_amount,
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_count,
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_count
            ')
            ->first();

        return response()->json([
            'success' => true,
            'data' => $stats,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]
        ]);
    }
}