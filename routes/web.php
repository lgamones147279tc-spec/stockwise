<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;


// =====================================
// REDIRECT TO LOGIN
// =====================================

Route::get('/', function () {
    return redirect()->route('login');
});


// =====================================
// LOGIN ROUTES
// =====================================

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');


// =====================================
// AUTHENTICATED ROUTES
// =====================================

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');


    // =====================================
    // ADMIN ONLY - PRODUCT MANAGEMENT
    // =====================================

    Route::middleware('role:admin')->group(function () {

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');

        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{product}', [ProductController::class, 'update'])
            ->name('products.update');

        Route::patch('/products/{product}', [ProductController::class, 'update']);

        Route::delete('/products/{product}', [ProductController::class, 'destroy'])
            ->name('products.destroy');

    });


    // =====================================
    // ADMIN AND STAFF - VIEW PRODUCTS
    // =====================================

    Route::middleware('role:admin,staff')->group(function () {

        Route::get('/products', [ProductController::class, 'index'])
            ->name('products.index');

        Route::get('/products/{product}', [ProductController::class, 'show'])
            ->name('products.show');

    });


    // =====================================
    // ADMIN ONLY - CATEGORIES
    // =====================================

    Route::middleware('role:admin')->group(function () {

        Route::resource('categories', CategoryController::class);

    });


    // =====================================
    // ADMIN ONLY - SUPPLIERS
    // =====================================

    Route::middleware('role:admin')->group(function () {

        Route::resource('suppliers', SupplierController::class);

    });


    // =====================================
    // ADMIN AND STAFF - STOCK MANAGEMENT
    // =====================================

    Route::middleware('role:admin,staff')->group(function () {

        Route::get('/stock-transactions', [StockTransactionController::class, 'index'])
            ->name('stock-transactions.index');

        Route::get('/stock-transactions/create', [StockTransactionController::class, 'create'])
            ->name('stock-transactions.create');

        Route::post('/stock-transactions', [StockTransactionController::class, 'store'])
            ->name('stock-transactions.store');

        Route::get('/low-stock', [StockTransactionController::class, 'lowStock'])
            ->name('stock-transactions.low-stock');

    });


    // =====================================
    // ADMIN AND STAFF - SALES
    // =====================================

    Route::middleware('role:admin,staff')->group(function () {

        Route::resource('sales', SaleController::class)
            ->only(['index', 'create', 'store', 'show']);

    });


    // =====================================
    // ADMIN AND STAFF - REPORTS
    // =====================================

    Route::middleware('role:admin,staff')->group(function () {

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/sales', [ReportController::class, 'sales'])
            ->name('reports.sales');

        Route::get('/reports/inventory', [ReportController::class, 'inventory'])
            ->name('reports.inventory');

        Route::get('/reports/stock-movement', [ReportController::class, 'stockMovement'])
            ->name('reports.stock-movement');

    });


    // =====================================
    // ADMIN ONLY - USER MANAGEMENT
    // =====================================

    Route::middleware('role:admin')->group(function () {

        Route::resource('users', UserController::class)
            ->only([
                'index',
                'create',
                'store',
                'edit',
                'update',
                'destroy'
            ]);

    });

});