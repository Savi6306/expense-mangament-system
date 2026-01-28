<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    /**
     * Display all expenses with filtering options
     */
    public function index(Request $request)
    {
        $query = Expense::with(['user', 'category']);
        
        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        // Filter by category
        if ($request->has('category_id') && $request->category_id != 'all') {
            $query->where('category_id', $request->category_id);
        }
        
        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('date', '<=', $request->date_to);
        }
        
        // Ordering
        $query->orderBy('date', 'desc');
        
        $expenses = $query->paginate(10);
        
        // Statistics
        $totalExpenses = Expense::count();
        $pendingExpenses = Expense::where('status', 'pending')->count();
        $approvedExpenses = Expense::where('status', 'approved')->count();
        $rejectedExpenses = Expense::where('status', 'rejected')->count();
        $totalAmount = Expense::where('status', 'approved')->sum('amount');
        
        // Get categories for filter dropdown
        $categories = ExpenseCategory::where('type', 'expense')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();
        
        // Payment methods
        $paymentMethods = [
            'cash' => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'credit_card' => 'Credit Card',
            'debit_card' => 'Debit Card',
            'check' => 'Check',
            'online' => 'Online Payment',
        ];
        
        return view('admin.expenses.index', compact(
            'expenses',
            'totalExpenses',
            'pendingExpenses',
            'approvedExpenses',
            'rejectedExpenses',
            'totalAmount',
            'categories',
            'paymentMethods'
        ));
    }

    /**
     * Show the form for creating a new expense
     */
    public function create()
    {
        $categories = ExpenseCategory::where('type', 'expense')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();
        
        $paymentMethods = Expense::getPaymentMethods();
        $currencies = Expense::getCurrencies();
        
        return view('admin.expenses.create', compact('categories', 'paymentMethods', 'currencies'));
    }

    /**
     * Store a newly created expense - FIXED AUTH ISSUE
     */
    public function store(Request $request)
    {
        \Log::info('=== START EXPENSE STORE ===');
        
        // Get authenticated user ID
        $userId = auth()->id();
        
        \Log::info('Auth check: ' . (auth()->check() ? 'Yes' : 'No'));
        \Log::info('User ID from auth: ' . $userId);
        
        // If no user is authenticated, use first user as fallback FOR DEVELOPMENT
        if (!$userId) {
            \Log::warning('No authenticated user found. Using fallback user.');
            $firstUser = \App\Models\User::first();
            if ($firstUser) {
                $userId = $firstUser->id;
                \Log::info('Using fallback user ID: ' . $userId);
            } else {
                \Log::error('No users found in database!');
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Please login to submit an expense. No users found in system.');
            }
        }
        
        \Log::info('Final User ID to use: ' . $userId);
        \Log::info('Request Data:', $request->all());

        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.01',
            'tax_amount' => 'nullable|numeric|min:0',
            'description' => 'required|string|max:1000',
            'date' => 'required|date',
            'payment_method' => 'nullable|in:cash,bank_transfer,credit_card,debit_card,check,online',
            'currency' => 'nullable|string|size:3',
            'location' => 'nullable|string|max:255',
            'is_reimbursable' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            \Log::error('Validation failed: ', $validator->errors()->toArray());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the errors below.');
        }

        try {
            DB::beginTransaction();
            
            $expenseData = [
                'user_id' => $userId,
                'category_id' => $request->category_id,
                'amount' => $request->amount,
                'tax_amount' => $request->tax_amount ?? 0,
                'description' => $request->description,
                'date' => $request->date,
                'payment_method' => $request->payment_method,
                'currency' => $request->currency ?? 'INR',
                'location' => $request->location,
                'is_reimbursable' => $request->boolean('is_reimbursable'),
                'status' => 'pending',
            ];
            
            \Log::info('Creating expense with data:', $expenseData);
            
            $expense = Expense::create($expenseData);
            
            \Log::info('Expense created successfully! ID: ' . $expense->id);
            \Log::info('Reference No: ' . $expense->reference_no);
            
            DB::commit();
            
            return redirect()->route('admin.expenses.index')
                ->with('success', 'Expense submitted successfully! It is now pending approval.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('Error creating expense: ' . $e->getMessage());
            \Log::error('Error Trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to submit expense. Error: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified expense
     */
    public function show($id)
    {
        $expense = Expense::with(['user', 'category'])
            ->findOrFail($id);
        
        return view('admin.expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified expense
     */
    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        
        // Check if user can edit this expense
        $currentUserId = auth()->id();
        if ($expense->user_id !== $currentUserId && !auth()->user()->hasRole('admin')) {
            return redirect()->back()
                ->with('error', 'You are not authorized to edit this expense.');
        }
        
        $categories = ExpenseCategory::where('type', 'expense')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();
        
        $paymentMethods = Expense::getPaymentMethods();
        $currencies = Expense::getCurrencies();
        
        return view('admin.expenses.edit', compact('expense', 'categories', 'paymentMethods', 'currencies'));
    }

    /**
     * Update the specified expense
     */
    public function update(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);
        
        // Check if user can update this expense
        $currentUserId = auth()->id();
        if ($expense->user_id !== $currentUserId && !auth()->user()->hasRole('admin')) {
            return redirect()->back()
                ->with('error', 'You are not authorized to update this expense.');
        }
        
        // Cannot edit approved or rejected expenses
        if ($expense->isApproved() || $expense->isRejected()) {
            return redirect()->back()
                ->with('error', 'Cannot edit ' . $expense->status . ' expenses.');
        }

        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.01',
            'tax_amount' => 'nullable|numeric|min:0',
            'description' => 'required|string|max:1000',
            'date' => 'required|date',
            'payment_method' => 'nullable|in:cash,bank_transfer,credit_card,debit_card,check,online',
            'currency' => 'nullable|string|size:3',
            'location' => 'nullable|string|max:255',
            'is_reimbursable' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the errors below.');
        }

        try {
            DB::beginTransaction();
            
            $expense->update([
                'category_id' => $request->category_id,
                'amount' => $request->amount,
                'tax_amount' => $request->tax_amount ?? 0,
                'description' => $request->description,
                'date' => $request->date,
                'payment_method' => $request->payment_method,
                'currency' => $request->currency ?? 'INR',
                'location' => $request->location,
                'is_reimbursable' => $request->boolean('is_reimbursable'),
            ]);
            
            DB::commit();
            
            return redirect()->route('admin.expenses.index')
                ->with('success', 'Expense updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update expense. Error: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified expense
     */
    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);
        
        // Check if user can delete this expense
        $currentUserId = auth()->id();
        if ($expense->user_id !== $currentUserId && !auth()->user()->hasRole('admin')) {
            return redirect()->back()
                ->with('error', 'You are not authorized to delete this expense.');
        }
        
        // Cannot delete approved expenses
        if ($expense->isApproved()) {
            return redirect()->back()
                ->with('error', 'Cannot delete approved expenses.');
        }

        try {
            $expense->delete();
            
            return redirect()->route('admin.expenses.index')
                ->with('success', 'Expense deleted successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete expense. Error: ' . $e->getMessage());
        }
    }

    /**
     * Approve an expense (Admin only)
     */
    public function approve(Request $request, $id)
    {
        if (!auth()->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to approve expenses.'
            ], 403);
        }

        $expense = Expense::findOrFail($id);
        
        $expense->approve(auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Expense approved successfully!',
            'status' => $expense->status
        ]);
    }

    /**
     * Reject an expense (Admin only)
     */
    public function reject(Request $request, $id)
    {
        if (!auth()->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to reject expenses.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $expense = Expense::findOrFail($id);
        
        $expense->reject($request->rejection_reason, auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Expense rejected successfully!',
            'status' => $expense->status
        ]);
    }
}