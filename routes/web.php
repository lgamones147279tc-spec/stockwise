<?php

use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockTransactionController;

// Redirect to Login
Route::get('/', function () {
    return redirect()->route('login');
});

// Login Routes
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

// Protected Routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // Product Management
    Route::resource('products', ProductController::class);

    // Category Management
    Route::resource('categories', CategoryController::class);

    // Supplier Management
    Route::resource('suppliers', SupplierController::class);

    // Stock Transactions
    Route::get('/stock-transactions', [StockTransactionController::class, 'index'])
        ->name('stock-transactions.index');

    Route::get('/stock-transactions/create', [StockTransactionController::class, 'create'])
        ->name('stock-transactions.create');

    Route::post('/stock-transactions', [StockTransactionController::class, 'store'])
        ->name('stock-transactions.store');

    // Low Stock
    Route::get('/low-stock', [StockTransactionController::class, 'lowStock'])
        ->name('stock-transactions.low-stock');

     // Sales Management
Route::resource('sales', SaleController::class)
    ->only(['index', 'create', 'store', 'show']);  
    
    // REPORTS
Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');

    Route::get('/reports/sales', [ReportController::class, 'sales'])
    ->name('reports.sales');

    Route::get('/reports/inventory', [ReportController::class, 'inventory'])
    ->name('reports.inventory');

    Route::get('/reports/stock-movement', [ReportController::class, 'stockMovement'])
    ->name('reports.stock-movement');
});