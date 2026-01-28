<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebugReportController extends Controller
{
    public function debug()
    {
        echo "<h1>Expense Report Debug</h1>";
        
        // 1. Check all expenses
        $allExpenses = Expense::all();
        echo "<h3>1. Total Expenses in DB: " . $allExpenses->count() . "</h3>";
        
        foreach($allExpenses as $expense) {
            echo "ID: {$expense->id}, User: {$expense->user_id}, Status: {$expense->status}, Amount: {$expense->amount}<br>";
        }
        
        // 2. Check approved expenses
        $approvedExpenses = Expense::where('status', 'approved')->get();
        echo "<h3>2. Approved Expenses: " . $approvedExpenses->count() . "</h3>";
        
        foreach($approvedExpenses as $expense) {
            echo "ID: {$expense->id}, User: {$expense->user_id}, Amount: {$expense->amount}, Date: {$expense->expense_date}<br>";
        }
        
        // 3. Check with your exact query
        echo "<h3>3. Testing Your Report Query</h3>";
        
        $month = date('Y-m');
        $startOfMonth = \Carbon\Carbon::parse($month)->startOfMonth();
        $endOfMonth = \Carbon\Carbon::parse($month)->endOfMonth();
        
        $testQuery = Expense::with(['user', 'category'])
            ->where('status', 'approved')
            ->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
            ->get();
            
        echo "This Month Approved Expenses: " . $testQuery->count() . "<br>";
        
        // 4. Raw SQL check
        echo "<h3>4. Raw SQL Query</h3>";
        $sql = "SELECT * FROM expenses WHERE status = 'approved' AND deleted_at IS NULL";
        $results = DB::select($sql);
        echo "Raw SQL Results: " . count($results) . "<br>";
        
        dd('Debug Complete');
    }
}