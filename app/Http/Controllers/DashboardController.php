<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Dashboard statistics
        $totalProducts = DB::table('products')->count();

        $totalCategories = DB::table('categories')->count();

        $totalSuppliers = DB::table('suppliers')->count();

        $totalSales = DB::table('sales')->count();

        // Total sales amount
        $salesAmount = DB::table('sales')
            ->sum('total_amount');

        // Total inventory value based on purchase price
        $inventoryValue = DB::table('products')
            ->selectRaw('SUM(stock_quantity * purchase_price) as total')
            ->value('total') ?? 0;

        // Products running low on stock
        $lowStockProducts = DB::table('products')
            ->whereColumn('stock_quantity', '<=', 'minimum_stock')
            ->orderBy('stock_quantity')
            ->limit(5)
            ->get();

        // Latest sales
        $recentSales = DB::table('sales')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalSuppliers',
            'totalSales',
            'salesAmount',
            'inventoryValue',
            'lowStockProducts',
            'recentSales'
        ));
    }
}