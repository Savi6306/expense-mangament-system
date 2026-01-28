<?php

namespace App\Console\Commands;

use App\Models\Expense;
use Illuminate\Console\Command;
use Carbon\Carbon;

class FixExpenseDates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'expenses:fix-dates
                            {--dry-run : Show what would be fixed without actually updating}
                            {--date= : Set specific date (format: Y-m-d)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix expense_date for existing records that have null or invalid dates';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🚀 Starting Expense Dates Fix...');
        
        // Get options
        $dryRun = $this->option('dry-run');
        $specificDate = $this->option('date');
        
        if ($dryRun) {
            $this->warn('⚠️  DRY RUN MODE - No changes will be made');
        }
        
        // Find expenses with null or invalid expense_date
        $expenses = Expense::where(function($query) {
            $query->whereNull('expense_date')
                  ->orWhere('expense_date', '0000-00-00')
                  ->orWhere('expense_date', '')
                  ->orWhere('expense_date', '1970-01-01');
        })->get();
        
        $this->info("📊 Found {$expenses->count()} expenses with date issues");
        
        if ($expenses->isEmpty()) {
            $this->info('✅ All expenses have valid dates!');
            return 0;
        }
        
        $updatedCount = 0;
        
        foreach ($expenses as $expense) {
            // Determine which date to use
            $newDate = $this->determineNewDate($expense, $specificDate);
            
            $this->line("----------------------------------------");
            $this->line("Expense ID: {$expense->id}");
            $this->line("Current expense_date: " . ($expense->expense_date ?? 'NULL'));
            $this->line("Created at: " . $expense->created_at->format('Y-m-d'));
            $this->line("New expense_date: {$newDate}");
            
            if (!$dryRun) {
                try {
                    $expense->update(['expense_date' => $newDate]);
                    $this->info("✅ Updated successfully");
                    $updatedCount++;
                } catch (\Exception $e) {
                    $this->error("❌ Update failed: " . $e->getMessage());
                }
            } else {
                $this->info("📝 Would update (dry run)");
                $updatedCount++;
            }
        }
        
        $this->line("========================================");
        
        if ($dryRun) {
            $this->info("📋 DRY RUN SUMMARY:");
            $this->info("   Would fix: {$updatedCount} expenses");
            $this->info("   No changes were made");
        } else {
            $this->info("🎉 FIX SUMMARY:");
            $this->info("   Successfully fixed: {$updatedCount} expenses");
            
            // Verify fix
            $remainingIssues = Expense::where(function($query) {
                $query->whereNull('expense_date')
                      ->orWhere('expense_date', '0000-00-00')
                      ->orWhere('expense_date', '')
                      ->orWhere('expense_date', '1970-01-01');
            })->count();
            
            if ($remainingIssues > 0) {
                $this->warn("   Remaining issues: {$remainingIssues}");
            } else {
                $this->info("   ✅ All dates fixed!");
            }
        }
        
        return 0;
    }
    
    /**
     * Determine the new date for an expense
     */
    private function determineNewDate(Expense $expense, ?string $specificDate = null): string
    {
        // If specific date provided, use it
        if ($specificDate) {
            return $specificDate;
        }
        
        // Priority 1: Use expense_date if it's just formatted wrong
        if ($expense->expense_date && !in_array($expense->expense_date, ['0000-00-00', '', '1970-01-01'])) {
            try {
                return Carbon::parse($expense->expense_date)->format('Y-m-d');
            } catch (\Exception $e) {
                // If parsing fails, continue to other options
            }
        }
        
        // Priority 2: Use created_at date
        if ($expense->created_at) {
            return $expense->created_at->format('Y-m-d');
        }
        
        // Priority 3: Use updated_at date
        if ($expense->updated_at) {
            return $expense->updated_at->format('Y-m-d');
        }
        
        // Priority 4: Use current date as last resort
        return now()->format('Y-m-d');
    }
    
    /**
     * Show statistics about expense dates
     */
    private function showStatistics(): void
    {
        $this->info("\n📈 EXPENSE DATE STATISTICS:");
        
        $stats = [
            'total' => Expense::count(),
            'null_dates' => Expense::whereNull('expense_date')->count(),
            'empty_dates' => Expense::where('expense_date', '')->count(),
            'zero_dates' => Expense::whereIn('expense_date', ['0000-00-00', '1970-01-01'])->count(),
            'valid_dates' => Expense::whereNotNull('expense_date')
                                 ->where('expense_date', '!=', '')
                                 ->whereNotIn('expense_date', ['0000-00-00', '1970-01-01'])
                                 ->count(),
        ];
        
        foreach ($stats as $key => $value) {
            $this->line("   " . str_pad(str_replace('_', ' ', $key), 15) . ": {$value}");
        }
        
        // Show date range
        $oldest = Expense::whereNotNull('expense_date')
                        ->where('expense_date', '!=', '')
                        ->whereNotIn('expense_date', ['0000-00-00', '1970-01-01'])
                        ->orderBy('expense_date', 'asc')
                        ->first();
        
        $newest = Expense::whereNotNull('expense_date')
                        ->where('expense_date', '!=', '')
                        ->whereNotIn('expense_date', ['0000-00-00', '1970-01-01'])
                        ->orderBy('expense_date', 'desc')
                        ->first();
        
        if ($oldest && $newest) {
            $this->line("   " . str_pad('date range', 15) . ": {$oldest->expense_date} to {$newest->expense_date}");
        }
    }
}