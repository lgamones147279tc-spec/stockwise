<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // TOTAL SALES
        $totalSales = DB::table('sales')
            ->sum('total_amount');

        // TOTAL TRANSACTIONS
        $totalTransactions = DB::table('sales')
            ->count();

        // TOTAL PRODUCTS
        $totalProducts = DB::table('products')
            ->count();

        // LOW STOCK PRODUCTS
        $lowStockProducts = DB::table('products')
            ->whereColumn('stock_quantity', '<=', 'minimum_stock')
            ->count();

        // TOTAL INVENTORY VALUE
        $inventoryValue = DB::table('products')
            ->sum(DB::raw('stock_quantity * purchase_price'));

        // RECENT SALES
        $recentSales = DB::table('sales')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // LOW STOCK ITEMS
        $lowStockItems = DB::table('products')
            ->whereColumn('stock_quantity', '<=', 'minimum_stock')
            ->orderBy('stock_quantity', 'asc')
            ->limit(5)
            ->get();

        return view('reports.index', compact(
            'totalSales',
            'totalTransactions',
            'totalProducts',
            'lowStockProducts',
            'inventoryValue',
            'recentSales',
            'lowStockItems'
        ));
    }
    
    public function sales(Request $request)
{
    $request->validate([
        'date_from' => 'nullable|date',
        'date_to' => 'nullable|date|after_or_equal:date_from',
    ]);

    // Get sales records
    $query = DB::table('sales');

    // Filter start date
    if ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }

    // Filter end date
    if ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    // Calculate totals
    $totalSales = (clone $query)->sum('total_amount');

    $totalTransactions = (clone $query)->count();

    // Get sales records
    $sales = (clone $query)
        ->orderBy('created_at', 'desc')
        ->paginate(10)
        ->withQueryString();

    return view('reports.sales', compact(
        'totalSales',
        'totalTransactions',
        'sales'
    ));
}
}