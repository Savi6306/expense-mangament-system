<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    protected $paymentMethods = [
        'cash' => 'Cash',
        'bank_transfer' => 'Bank Transfer',
        'credit_card' => 'Credit Card',
        'debit_card' => 'Debit Card',
        'check' => 'Check',
        'online' => 'Online Payment',
        'upi' => 'UPI',
        'wallet' => 'Digital Wallet',
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Expense::where('user_id', Auth::id())
            ->with('category')
            ->latest();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('description', 'like', '%' . $request->search . '%')
                  ->orWhere('reference_no', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $expenses = $query->paginate(12);

        $stats = [
            'total' => Expense::where('user_id', Auth::id())->count(),
            'pending' => Expense::where('user_id', Auth::id())->where('status', 'pending')->count(),
            'approved' => Expense::where('user_id', Auth::id())->where('status', 'approved')->count(),
            'rejected' => Expense::where('user_id', Auth::id())->where('status', 'rejected')->count(),
            'paid' => Expense::where('user_id', Auth::id())->where('status', 'paid')->count(),
            'total_amount' => Expense::where('user_id', Auth::id())->where('status', 'approved')->sum('amount'),
        ];

        $statuses = ['pending', 'approved', 'rejected', 'paid'];
        $categories = ExpenseCategory::all();

        return view('employee.expenses.index', compact('expenses', 'stats', 'statuses', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ExpenseCategory::all();
        $paymentMethods = $this->paymentMethods;
        
        return view('employee.expenses.create', compact('categories', 'paymentMethods'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Debug: See what's coming from form
        \Log::info('Form data received:', $request->all());

        // Validate with database column names
        $validated = $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'title' => 'required|string|max:500', // This will be stored in 'description' column
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date', // This will be stored in 'date' column
            'payment_method' => 'required|in:cash,bank_transfer,credit_card,debit_card,check,online,upi,wallet',
            'description' => 'nullable|string', // This is optional description
            'receipt_image' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        try {
            // Generate reference number
            $referenceNo = 'EXP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
            
            // Map form fields to database columns
            $expenseData = [
                'category_id' => $validated['category_id'],
                'description' => $validated['title'], // Store title in description column
                'amount' => $validated['amount'],
                'date' => $validated['expense_date'], // Map expense_date to date column
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['description'] ?? null, // Store optional description in notes
                'reference_no' => $referenceNo,
                'user_id' => Auth::id(),
                'status' => 'pending',
                'type' => 'expense', // Fixed as expense
                'currency' => 'INR', // Default currency
                'tax_amount' => 0, // Default
                'is_reimbursable' => false, // Default
            ];

            // Handle receipt image
            if ($request->hasFile('receipt_image')) {
                $path = $request->file('receipt_image')->store('receipts', 'public');
                $expenseData['receipt_image'] = $path;
                $expenseData['attachments'] = [$path];
            }

            // Create expense
            $expense = Expense::create($expenseData);

            \Log::info('Expense created successfully!', [
                'id' => $expense->id,
                'reference_no' => $expense->reference_no
            ]);

            return redirect()->route('employee.expenses.index')
                ->with('success', 'Expense submitted successfully! Reference: ' . $expense->reference_no);
                
        } catch (\Exception $e) {
            \Log::error('Expense creation failed!', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to submit expense: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }

        $expense->load('category');
        
        return view('employee.expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expense $expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }

        if ($expense->status !== 'pending') {
            return redirect()->route('employee.expenses.index')
                ->with('error', 'Only pending expenses can be edited.');
        }

        $categories = ExpenseCategory::all();
        $paymentMethods = $this->paymentMethods;
        
        // Map database fields back to form fields
        $expense->form_title = $expense->description; // Get title from description column
        $expense->form_description = $expense->notes; // Get description from notes column
        $expense->form_expense_date = $expense->date->format('Y-m-d'); // Get date
        
        return view('employee.expenses.edit', compact('expense', 'categories', 'paymentMethods'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Expense $expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }

        if ($expense->status !== 'pending') {
            return redirect()->route('employee.expenses.index')
                ->with('error', 'Only pending expenses can be updated.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,credit_card,debit_card,check,online,upi,wallet',
            'description' => 'nullable|string',
            'receipt_image' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        try {
            $updateData = [
                'description' => $validated['title'], // Store title in description column
                'amount' => $validated['amount'],
                'date' => $validated['expense_date'], // Map expense_date to date column
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['description'] ?? null, // Store optional description in notes
            ];

            // Handle receipt image
            if ($request->hasFile('receipt_image')) {
                // Delete old receipt
                if ($expense->receipt_image) {
                    Storage::disk('public')->delete($expense->receipt_image);
                }
                
                $path = $request->file('receipt_image')->store('receipts', 'public');
                $updateData['receipt_image'] = $path;
                $updateData['attachments'] = [$path];
            }

            $expense->update($updateData);

            return redirect()->route('employee.expenses.index')
                ->with('success', 'Expense updated successfully!');
                
        } catch (\Exception $e) {
            \Log::error('Expense update failed', [
                'error' => $e->getMessage(),
                'expense_id' => $expense->id
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update expense: ' . $e->getMessage());
        }
    }
/**
 * Display the specified resource.
 */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }

        if ($expense->status !== 'pending') {
            return redirect()->route('employee.expenses.index')
                ->with('error', 'Only pending expenses can be deleted.');
        }

        try {
            if ($expense->receipt_image) {
                Storage::disk('public')->delete($expense->receipt_image);
            }

            $expense->delete();

            return redirect()->route('employee.expenses.index')
                ->with('success', 'Expense deleted successfully!');
                
        } catch (\Exception $e) {
            \Log::error('Expense deletion failed', [
                'error' => $e->getMessage(),
                'expense_id' => $expense->id
            ]);
            
            return redirect()->back()
                ->with('error', 'Failed to delete expense: ' . $e->getMessage());
        }
    }

    /**
     * Download receipt image.
     */
    public function downloadReceipt(Expense $expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$expense->receipt_image) {
            abort(404, 'Receipt not found');
        }

        return Storage::disk('public')->download($expense->receipt_image);
    }
}