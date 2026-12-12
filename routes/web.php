<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\User\BudgetController;
use App\Http\Controllers\User\SavingGoalController;
use App\Http\Controllers\User\ReportController;
use App\Http\Controllers\User\SettingsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;

// Main Entry Point
Route::get('/', function () {

    if (Auth::check()) {

        $user = Auth::user();

        return $user->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }

    return redirect()->route('login');
});

// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Admin Routes
    Route::middleware('admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/users', [UserController::class, 'index'])
                ->name('users.index');

            Route::get('/users/{user}', [UserController::class, 'show'])
                ->name('users.show');

            // Edit User
            Route::get('/users/{user}/edit', [UserController::class, 'edit'])
                ->name('users.edit');

            Route::put('/users/{user}', [UserController::class, 'update'])
                ->name('users.update');

            // Activate User
            Route::post('/users/{user}/activate', [UserController::class, 'activate'])
                ->name('users.activate');

            // Deactivate User
            Route::post('/users/{user}/deactivate', [UserController::class, 'deactivate'])
                ->name('users.deactivate');

            // Delete User
            Route::delete('/users/{user}', [UserController::class, 'destroy'])
                ->name('users.destroy');

            // Category Management
            Route::get('/categories', [CategoryController::class, 'index'])
                ->name('categories.index');

            Route::get('/categories/create', [CategoryController::class, 'create'])
                ->name('categories.create');

            Route::post('/categories', [CategoryController::class, 'store'])
                ->name('categories.store');

            Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])
                ->name('categories.edit');

            Route::put('/categories/{category}', [CategoryController::class, 'update'])
                ->name('categories.update');

            Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
                ->name('categories.destroy');
        });

    // User Routes
    Route::middleware('user')
        ->prefix('user')
        ->name('user.')
        ->group(function () {

            Route::get('/dashboard', [UserDashboardController::class, 'index'])
                ->name('dashboard');

            // Category Management
            Route::get('/categories', [\App\Http\Controllers\User\CategoryController::class, 'index'])
                ->name('categories.index');

            Route::get('/categories/create', [\App\Http\Controllers\User\CategoryController::class, 'create'])
                ->name('categories.create');

            Route::post('/categories', [\App\Http\Controllers\User\CategoryController::class, 'store'])
                ->name('categories.store');

            Route::get('/categories/{category}/edit', [\App\Http\Controllers\User\CategoryController::class, 'edit'])
                ->name('categories.edit');

            Route::put('/categories/{category}', [\App\Http\Controllers\User\CategoryController::class, 'update'])
                ->name('categories.update');

            Route::delete('/categories/{category}', [\App\Http\Controllers\User\CategoryController::class, 'destroy'])
                ->name('categories.destroy');

            // Wallet Management
            Route::get('/wallets', [\App\Http\Controllers\User\WalletController::class, 'index'])
                ->name('wallets.index');

            Route::get('/wallets/create', [\App\Http\Controllers\User\WalletController::class, 'create'])
                ->name('wallets.create');

            Route::post('/wallets', [\App\Http\Controllers\User\WalletController::class, 'store'])
                ->name('wallets.store');

            Route::get('/wallets/{wallet}/edit', [\App\Http\Controllers\User\WalletController::class, 'edit'])
                ->name('wallets.edit');

            Route::put('/wallets/{wallet}', [\App\Http\Controllers\User\WalletController::class, 'update'])
                ->name('wallets.update');

            Route::delete('/wallets/{wallet}', [\App\Http\Controllers\User\WalletController::class, 'destroy'])
                ->name('wallets.destroy');

            Route::patch('/wallets/{wallet}/toggle-status', [
                \App\Http\Controllers\User\WalletController::class,
                'toggleStatus'
            ])->name('wallets.toggle-status');

            Route::get('/wallets/{wallet}', [\App\Http\Controllers\User\WalletController::class, 'show'])
                ->name('wallets.show');

            // Income Management
            Route::get('/income', [\App\Http\Controllers\User\TransactionController::class, 'index'])
                ->name('income.index');

            Route::get('/income/create', [\App\Http\Controllers\User\TransactionController::class, 'create'])
                ->name('income.create');

            Route::post('/income', [\App\Http\Controllers\User\TransactionController::class, 'store'])
                ->name('income.store');

            // Expense Management
            Route::get('/expense', [
                \App\Http\Controllers\User\TransactionController::class,
                'expenseIndex'
            ])->name('expense.index');

            Route::get('/expense/create', [
                \App\Http\Controllers\User\TransactionController::class,
                'expenseCreate'
            ])->name('expense.create');

            Route::post('/expense', [
                \App\Http\Controllers\User\TransactionController::class,
                'expenseStore'
            ])->name('expense.store');

            // Transaction History
            Route::get('/transactions', [
                \App\Http\Controllers\User\TransactionController::class,
                'history'
            ])->name('transactions.history');

            // Transaction Detail
            Route::get('/transactions/{transaction}', [
                \App\Http\Controllers\User\TransactionController::class,
                'show'
            ])->name('transactions.show');

            // Edit Transaction
            Route::get('/transactions/{transaction}/edit', [
                \App\Http\Controllers\User\TransactionController::class,
                'edit'
            ])->name('transactions.edit');

            // Update Transaction
            Route::put('/transactions/{transaction}', [
                \App\Http\Controllers\User\TransactionController::class,
                'update'
            ])->name('transactions.update');

            Route::delete('/transactions/{transaction}', [
                \App\Http\Controllers\User\TransactionController::class,
                'destroy'
            ])->name('transactions.destroy');

            // Transfer Antar-Wallet
            Route::get('/transfer/create', [
                \App\Http\Controllers\User\TransactionController::class,
                'transferCreate'
            ])->name('transfer.create');

            Route::post('/transfer', [
                \App\Http\Controllers\User\TransactionController::class,
                'transferStore'
            ])->name('transfer.store');

            // Budget Management
            Route::get('/budgets', [BudgetController::class, 'index'])
                ->name('budgets.index');

            Route::get('/budgets/create', [BudgetController::class, 'create'])
                ->name('budgets.create');

            Route::post('/budgets', [BudgetController::class, 'store'])
                ->name('budgets.store');

            Route::get('/budgets/{budget}/edit', [BudgetController::class, 'edit'])
                ->name('budgets.edit');

            Route::put('/budgets/{budget}', [BudgetController::class, 'update'])
                ->name('budgets.update');

            Route::delete('/budgets/{budget}', [BudgetController::class, 'destroy'])
                ->name('budgets.destroy');

            Route::patch('/budgets/{budget}/toggle-status', [BudgetController::class, 'toggleStatus'])
                ->name('budgets.toggle-status');

            // Saving Goals
            Route::get('/saving-goals', [SavingGoalController::class, 'index'])
                ->name('saving-goals.index');
            Route::get('/saving-goals/create', [SavingGoalController::class, 'create'])
                ->name('saving-goals.create');
            Route::post('/saving-goals', [SavingGoalController::class, 'store'])
                ->name('saving-goals.store');

            Route::get('/saving-goals/{savingGoal}/edit', [SavingGoalController::class, 'edit'])
                ->name('saving-goals.edit');
            Route::put('/saving-goals/{savingGoal}', [SavingGoalController::class, 'update'])
                ->name('saving-goals.update');
            Route::delete('/saving-goals/{savingGoal}', [SavingGoalController::class, 'destroy'])
                ->name('saving-goals.destroy');

            Route::patch('/saving-goals/{savingGoal}/progress', [SavingGoalController::class, 'updateProgress'])
                ->name('saving-goals.progress');
            Route::patch('/saving-goals/{savingGoal}/toggle-status', [SavingGoalController::class, 'toggleStatus'])
                ->name('saving-goals.toggle-status');

            // Financial Calendar
            Route::get('/financial-calendar', [\App\Http\Controllers\User\FinancialCalendarController::class, 'index'])
                ->name('financial-calendar.index');

            // Financial Reports
            Route::get('/reports', [ReportController::class, 'index'])
                ->name('reports.index');
            Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])
                ->name('reports.export.pdf');
            Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])
                ->name('reports.export.excel');

            // User Settings
            Route::get('/settings', [SettingsController::class, 'index'])
                ->name('settings.index');
            Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])
                ->name('settings.profile');
            Route::put('/settings/password', [SettingsController::class, 'updatePassword'])
                ->name('settings.password');
        });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
