<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerExpenseController extends Controller
{
    /**
     * Display pending expenses for approval
     */
    public function approvals(Request $request)
    {
        $expenses = Expense::with(['user', 'category'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(10);  // paginate() use करें

        // Get data for filters
        $categories = ExpenseCategory::orderBy('name')->get();
        
        $employees = User::where('role', 'employee')
                        ->where('is_active', true)
                        ->orderBy('name')
                        ->get();

        return view('manager.expenses.approvals', compact('expenses', 'categories', 'employees'));
    }

    /**
     * Approve an expense
     */
    public function approve(Request $request, Expense $expense)
    {
        // Check if current user is manager
        if (!Auth::user()->isManager()) {
            return redirect()->back()
                ->with('error', 'You are not authorized to approve expenses.');
        }

        if ($expense->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'This expense has already been processed.');
        }

        $expense->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('manager.expenses.approvals')
            ->with('success', 'Expense approved successfully.');
    }

    /**
     * Reject an expense
     */
    public function reject(Request $request, Expense $expense)
    {
        // Check if current user is manager
        if (!Auth::user()->isManager()) {
            return redirect()->back()
                ->with('error', 'You are not authorized to reject expenses.');
        }

        if ($expense->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'This expense has already been processed.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|min:10|max:500'
        ]);

        $expense->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->route('manager.expenses.approvals')
            ->with('success', 'Expense rejected successfully.');
    }
}