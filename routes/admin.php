<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\ProfileController;
/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AdminLoginController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/login', [AdminLoginController::class, 'login']);

Route::post('/logout', [AdminLoginController::class, 'logout'])
    ->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware('admin')
    ->name('admin.')          // 🔥 THIS LINE FIXES THE ERROR
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('admin.dashboard.chart');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('admin.dashboard.stats');
        // Users
        Route::resource('users', UserController::class)->except(['show']);

        // Departments
        Route::resource('departments', DepartmentController::class);
        // ✅ ADD THIS ROUTE
  
        // ✅ EXPORT ROUTE
        Route::get(
            'departments/export',
            [DepartmentController::class, 'export']
        )->name('departments.export');
        // ✅ BULK ACTION ROUTE (CORRECT)
        Route::post(
            'departments/bulk-actions',
            [DepartmentController::class, 'bulkActions']
        )->name('departments.bulk.actions');

         Route::get('/departments/{department}/show', [DepartmentController::class, 'show'])
        ->name('admin.departments.show');
    
    // Trashed Departments
    Route::get('/departments/trashed', [DepartmentController::class, 'trashed'])
        ->name('admin.departments.trashed');
    
    Route::post('/departments/{id}/restore', [DepartmentController::class, 'restore'])
        ->name('admin.departments.restore');
    
    Route::delete('/departments/{id}/force-delete', [DepartmentController::class, 'forceDelete'])
        ->name('admin.departments.force-delete');
    
    // Categories Routes
    // Categories Routes - Updated to match your route names
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('/categories/{id}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
    
    // Add these routes for your form pages
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
     
        // Expenses Main Routes
        Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
        Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::get('/expenses/{expense}', [ExpenseController::class, 'show'])->name('expenses.show');
        Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
        Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
        
        // AJAX Actions
        Route::post('/expenses/{expense}/approve', [ExpenseController::class, 'approve'])
            ->name('expenses.approve');
        Route::post('/expenses/{expense}/reject', [ExpenseController::class, 'reject'])
            ->name('expenses.reject');
        Route::post('/expenses/bulk-action', [ExpenseController::class, 'bulkAction'])
            ->name('expenses.bulk-action');
        Route::get('/expenses/export', [ExpenseController::class, 'export'])
            ->name('expenses.export');
        
        // Expense Categories - FIXED: Use ExpenseCategoryController
        Route::resource('categories', CategoryController::class)->except(['show']);
        
        // Reports
        Route::get('/expenses/reports/summary', [ExpenseController::class, 'reportSummary'])
            ->name('expenses.reports.summary');
        Route::get('/expenses/reports/monthly', [ExpenseController::class, 'reportMonthly'])
            ->name('expenses.reports.monthly');
        Route::get('/expenses/reports/category-wise', [ExpenseController::class, 'reportCategoryWise'])
            ->name('expenses.reports.category-wise');
    

        });
// routes/web.php में
Route::get('/test-expense-form', function() {
    return view('admin.expenses.test-create');
})->middleware(['auth']);


Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Reports Routes - CLEAN VERSION
    Route::prefix('reports')->name('reports.')->group(function () {
        
        // Main reports pages
        Route::get('/', [ReportsController::class, 'index'])->name('index');
        Route::get('/monthly', [ReportsController::class, 'monthly'])->name('monthly');
        Route::get('/category-wise', [ReportsController::class, 'categoryWise'])->name('categoryWise');
        
        // Export pages
        Route::get('/export', [ReportsController::class, 'exportIndex'])->name('export.index');
        Route::get('/export/monthly', [ReportsController::class, 'exportMonthly'])->name('exportMonthly');
        
        // Other report types
        Route::get('/custom', [ReportsController::class, 'customReports'])->name('custom');
        Route::post('/custom', [ReportsController::class, 'customReports'])->name('custom.generate');
        Route::get('/budget-alerts', [ReportsController::class, 'budgetAlertReport'])->name('budgetAlerts');
        Route::get('/yearly', [ReportsController::class, 'yearlyReport'])->name('yearly');
        Route::get('/transactions', [ReportsController::class, 'transactionReport'])->name('transactions');
        
        // Report management
        Route::get('/history', [ReportsController::class, 'reportHistory'])->name('history');
        Route::get('/view/{id}', [ReportsController::class, 'viewReport'])->name('view');
        Route::get('/download/{id}', [ReportsController::class, 'downloadReport'])->name('download');
        Route::get('/generate', [ReportsController::class, 'generateReport'])->name('generate.form');
        Route::post('/generate', [ReportsController::class, 'generateReport'])->name('generate');
        Route::delete('/delete/{id}', [ReportsController::class, 'deleteReport'])->name('delete');
        
    // ADD THESE MISSING ROUTES:
    Route::get('/scheduled', [ReportsController::class, 'scheduledReports'])->name('scheduled');
    Route::get('/export/all', [ReportsController::class, 'exportAll'])->name('export.all');
    Route::get('/templates', [ReportsController::class, 'templates'])->name('templates');
    Route::get('/settings', [ReportsController::class, 'settings'])->name('settings');
        // Export actions (POST routes)
        Route::get('/export/pdf', [ReportsController::class, 'exportPdf'])
    ->name('export.pdf');

        Route::post('/export/excel', [ReportsController::class, 'exportExcel'])->name('export.excel');
        //Route::post('/export/pdf', [ReportsController::class, 'exportPdf'])->name('export.pdf');
        
    });
    
});
// Transactions Routes
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('transactions', TransactionController::class);
    
    // Additional transaction routes
    Route::get('transactions/export/excel', [TransactionController::class, 'exportExcel'])->name('transactions.export.excel');
    Route::get('transactions/stats/quick', [TransactionController::class, 'getQuickStats'])->name('transactions.stats.quick');
     Route::get('/export/pdf', [TransactionController::class, 'exportPdf'])->name('transactions.export.pdf');
    // Bulk actions 
    // Bulk operations
   
    // Bulk actions - CHANGE THESE NAMES
    Route::post('transactions/bulk-update', [TransactionController::class, 'bulkUpdate'])->name('transactions.bulk-update');
    Route::post('transactions/bulk-delete', [TransactionController::class, 'bulkDelete'])->name('transactions.bulk-delete');
});
Route::prefix('admin')
    ->middleware('auth:admin')
    ->name('admin.')
    ->group(function () {

        // SHOW
        Route::get('/settings/company-profile',
            [CompanyProfileController::class, 'index']
        )->name('settings.company-profile');

        // EDIT
        Route::get('/settings/company-profile/edit',
            [CompanyProfileController::class, 'edit']
        )->name('settings.company-profile.edit');

        // STORE / UPDATE
        Route::post('/settings/company-profile',
            [CompanyProfileController::class, 'store']
        )->name('settings.company-profile.store');

    });

    // In your admin routes group
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    // ... other routes ...
    
    // Profile Routes
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [ProfileController::class, 'update'])->name('update');
        // ✅ AVATAR SHOW (FIXED)
                Route::get('/avatar', [ProfileController::class, 'avatar'])
                    ->name('avatar');
                  //  Route::get('/security', [ProfileController::class, 'security'])
   // ->name('security');//
        Route::get('/change-password', [ProfileController::class, 'changePassword'])->name('change-password');
        Route::post('/update-password', [ProfileController::class, 'updatePassword'])->name('update-password');
        Route::post('/avatar', [ProfileController::class, 'updateAvatar'])->name('avatar.update');
        Route::delete('/avatar', [ProfileController::class, 'removeAvatar'])->name('avatar.remove');
   
    });
    
    
});