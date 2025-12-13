<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\DriverSalaryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TruckController;
use App\Http\Controllers\TruckDepreciationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PodOrderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\CashController;
use App\Http\Controllers\ProfitLossController;
use App\Http\Controllers\BalanceSheetController;
use App\Http\Controllers\EquityChangesController;
use App\Http\Controllers\CashFlowController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

//DASHBOARD
Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

//CUSTOMER
Route::resource('customers', CustomerController::class);

// Drivers
Route::resource('drivers',DriverController::class);

//TRUCKS
Route::resource('trucks', TruckController::class);

//SERVICES
Route::resource('services',ServiceController::class);

//ORDERS
Route::resource('orders', OrderController::class);

//POD_ORDERS
Route::post('/orders/{order}/pod', [PodOrderController::class, 'store'])
    ->name('orders.pod.store');

// INVOICES
Route::resource('invoices', InvoiceController::class)->except(['edit', 'update', 'destroy']);
Route::post('invoices/{invoice}/post', [InvoiceController::class,'postInvoice'])->name('invoices.post');
Route::post('invoices/{invoice}/mark-as-paid', [InvoiceController::class,'markAsPaid'])->name('invoices.markAsPaid');;
Route::post('invoices/{invoice}/pay', [InvoiceController::class, 'payInvoice'])->name('invoices.pay');

//EXPENSE
Route::resource('expenses', ExpenseController::class);

//REVENUE
Route::get('revenues', [RevenueController::class, 'index'])->name('revenues.index');

//DriverSalery
Route::get('/driver-salary', [DriverSalaryController::class, 'index'])
    ->name('driver-salary.index');

Route::post('/driver-salary/recalculate', [DriverSalaryController::class, 'recalculate'])
    ->name('driver-salary.recalculate');

Route::post('/driver-salary/{salary}/pay', [DriverSalaryController::class, 'pay'])
    ->name('driver-salary.pay');

//TruckDepreciation
Route::get('/depreciation', [TruckDepreciationController::class, 'index'])
    ->name('depreciation.index');

Route::post('/depreciation/calc', [TruckDepreciationController::class, 'run'])
    ->name('depreciation.run');

//CashManual
Route::get('/cash', [CashController::class, 'index'])->name('cash.index');
Route::post('/cash', [CashController::class, 'store'])->name('cash.store');

//Reports
Route::get('/reports/profit-loss', [ProfitLossController::class, 'index'])
    ->name('reports.profit_loss');

Route::get('/reports/balance-sheet', [BalanceSheetController::class, 'index'])
    ->name('reports.balance_sheet');

Route::get('/reports/equity-changes', [EquityChangesController::class, 'index'])
    ->name('reports.equity_changes');

Route::get('/reports/cash-flow', [CashFlowController::class, 'index'])
    ->name('reports.cash_flow');


//PDF DOWNLOAD
Route::get('/reports/profit-loss/pdf', [ProfitLossController::class, 'exportPdf'])
    ->name('reports.profit-loss.pdf');

Route::get('/reports/balance-sheet/pdf', [BalanceSheetController::class, 'exportPdf'])
    ->name('reports.balance-sheet.pdf');

Route::get('/reports/equity-changes/pdf', [EquityChangesController::class, 'exportPdf'])
    ->name('reports.equity_changes.pdf');

Route::get('/reports/cash-flow/pdf', [CashFlowController::class, 'exportPdf'])
    ->name('reports.cash_flow.pdf');

//Login
Route::get('/loginshow', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// USER MANAGEMENT (protected)
Route::middleware('auth.token')->group(function () {
    Route::post('/users', [AuthController::class, 'storeUser'])->name('users.store');
    Route::get('/users', [AuthController::class, 'indexUsers'])
    ->name('users.index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

//Company-Profile
Route::view('/', 'company_profile.index')
    ->name('company.profile');
