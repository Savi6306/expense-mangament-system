<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Employee\EmployeeDashboardController;
use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Employee\ExpenseController;
use App\Http\Controllers\Employee\ExpenseCategoryController;
use App\Http\Controllers\Employee\ReportController;
use App\Http\Controllers\Employee\ProfileController;
use App\Http\Controllers\Manager\ManagerProfileController;
use App\Http\Controllers\Manager\ManagerExpenseController;
use App\Http\Controllers\Manager\ManagerReportController;
use App\Http\Controllers\Manager\ManagerEmployeeController;
use App\Http\Controllers\Manager\DebugReportController;
use App\Http\Controllers\LandingController;


// Landing Pages
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/about', [LandingController::class, 'about'])->name('about');
Route::get('/features', [LandingController::class, 'features'])->name('features');
Route::get('/pricing', [LandingController::class, 'pricing'])->name('pricing');
Route::get('/contact', [LandingController::class, 'contact'])->name('contact');
Route::post('/contact', [LandingController::class, 'contactSubmit'])->name('contact.submit');
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to login
//Route::get('/', function () {
   // return redirect()->route('login');
//});

/*
|--------------------------------------------------------------------------
| AUTH (Login / Logout)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| HOME REDIRECT (Role Based)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->get('/dashboard', function () {
    return auth()->user()->role === 'manager'
        ? redirect()->route('manager.dashboard')
        : redirect()->route('employee.dashboard');
})->name('home');

/*
|--------------------------------------------------------------------------
| EMPLOYEE ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])
            ->name('dashboard');

        // Expenses
        Route::resource('expenses', ExpenseController::class);

        Route::get(
            'expenses/{expense}/download-receipt',
            [ExpenseController::class, 'downloadReceipt']
        )->name('expenses.download-receipt');

        // Expense Categories
        Route::get(
            '/expense-categories',
            [ExpenseCategoryController::class, 'index']
        )->name('expenses.categories');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])
            ->name('reports.export');

        // Profile
        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');
            // Profile Avatar
Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])
    ->name('profile.avatar.update');


        // Password
        Route::get('/change-password', [ProfileController::class, 'editPassword'])
            ->name('password.edit');
        Route::put('/change-password', [ProfileController::class, 'updatePassword'])
            ->name('password.update');
    });

/*
|--------------------------------------------------------------------------
| MANAGER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [ManagerDashboardController::class, 'index'])
            ->name('dashboard');

        // Remove these lines (DashboardController doesn't exist)
        // Route::get('/dashboard/updates', [DashboardController::class, 'getUpdates']);
        // Route::get('/expenses/trend', [DashboardController::class, 'getExpenseTrend']);
        // Route::get('/employees/top', [DashboardController::class, 'getTopEmployees']);
        // Route::get('/departments/expenses', [DashboardController::class, 'getDepartmentExpenses']);
        
        // Bulk actions should use ManagerExpenseController
        Route::post('/expenses/bulk-approve', [ManagerExpenseController::class, 'bulkApprove'])
            ->name('expenses.bulk-approve');
        Route::post('/expenses/bulk-reject', [ManagerExpenseController::class, 'bulkReject'])
            ->name('expenses.bulk-reject');

        // Employee Management
        Route::resource('employees', ManagerEmployeeController::class);

        // Expenses Approvals
        Route::get('/expenses/approvals', [ManagerExpenseController::class, 'approvals'])
            ->name('expenses.approvals');
        
        Route::post('/expenses/{expense}/approve', [ManagerExpenseController::class, 'approve'])
            ->name('expenses.approve');
        
        Route::post('/expenses/{expense}/reject', [ManagerExpenseController::class, 'reject'])
            ->name('expenses.reject');

        // Reports
        Route::get('/reports', [ManagerReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/all', [ManagerReportController::class, 'showAll'])->name('reports.all');
        Route::get('/reports/export', [ManagerReportController::class, 'export'])->name('reports.export');
        Route::get('/reports/generate', [ManagerReportController::class, 'generate'])->name('reports.generate');

        // ✅✅✅ PROFILE ROUTES - CORRECTED ✅✅✅
        Route::get('/profile', [ManagerProfileController::class, 'index'])->name('profile');
        Route::get('/profile/edit', [ManagerProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/update', [ManagerProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/photo', [ManagerProfileController::class, 'updatePhoto'])->name('profile.update-photo');
    });