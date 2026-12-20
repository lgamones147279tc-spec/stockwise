<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * 1. REPORTS DASHBOARD
     */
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
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // LOW STOCK ITEMS
        $lowStockItems = DB::table('products')
            ->whereColumn('stock_quantity', '<=', 'minimum_stock')
            ->orderBy('stock_quantity', 'asc')
            ->limit(5)
            ->get();

        // SALES BY PRODUCT TYPE
        $typeSales = DB::table('sale_items')
            ->join(
                'sales',
                'sale_items.sale_id',
                '=',
                'sales.id'
            )
            ->join(
                'products',
                'sale_items.product_id',
                '=',
                'products.id'
            )
            ->select(
                'products.product_type',
                DB::raw('SUM(sale_items.quantity) as total_quantity'),
                DB::raw('SUM(sale_items.subtotal) as total_sales')
            )
            ->groupBy('products.product_type')
            ->get()
            ->keyBy('product_type');

        // INCLUDE BOTH TYPES EVEN IF THERE ARE NO SALES
        $productTypeSales = collect([
            'Genuine',
            'Replacement'
        ])->map(function ($type) use ($typeSales) {

            $record = $typeSales->get($type);

            return (object) [
                'product_type' => $type,
                'total_quantity' => $record->total_quantity ?? 0,
                'total_sales' => $record->total_sales ?? 0,
            ];
        });

        return view('reports.index', compact(
            'totalSales',
            'totalTransactions',
            'totalProducts',
            'lowStockProducts',
            'inventoryValue',
            'recentSales',
            'lowStockItems',
            'productTypeSales'
        ));
    }


    /**
     * 2. SALES REPORT
     */
    public function sales(Request $request)
    {
        // VALIDATE DATE FILTERS
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from'
            ],
        ]);

        // BASE SALES QUERY
        $query = DB::table('sales');

        // DATE FROM
        if ($request->filled('date_from')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->date_from
            );
        }

        // DATE TO
        if ($request->filled('date_to')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->date_to
            );
        }

        // TOTAL SALES
        $totalSales = (clone $query)
            ->sum('total_amount');

        // TOTAL TRANSACTIONS
        $totalTransactions = (clone $query)
            ->count();

        // SALES RECORDS
        $sales = (clone $query)
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // GENUINE AND REPLACEMENT SALES QUERY
        $typeSalesQuery = DB::table('sale_items')
            ->join(
                'sales',
                'sale_items.sale_id',
                '=',
                'sales.id'
            )
            ->join(
                'products',
                'sale_items.product_id',
                '=',
                'products.id'
            );

        // APPLY DATE FROM FILTER
        if ($request->filled('date_from')) {
            $typeSalesQuery->whereDate(
                'sales.created_at',
                '>=',
                $request->date_from
            );
        }

        // APPLY DATE TO FILTER
        if ($request->filled('date_to')) {
            $typeSalesQuery->whereDate(
                'sales.created_at',
                '<=',
                $request->date_to
            );
        }

        // GROUP SALES BY PRODUCT TYPE
        $typeSales = $typeSalesQuery
            ->select(
                'products.product_type',
                DB::raw('SUM(sale_items.quantity) as total_quantity'),
                DB::raw('SUM(sale_items.subtotal) as total_sales')
            )
            ->groupBy('products.product_type')
            ->get()
            ->keyBy('product_type');

        // INCLUDE BOTH TYPES EVEN IF THERE ARE NO SALES
        $productTypeSales = collect([
            'Genuine',
            'Replacement'
        ])->map(function ($type) use ($typeSales) {

            $record = $typeSales->get($type);

            return (object) [
                'product_type' => $type,
                'total_quantity' => $record->total_quantity ?? 0,
                'total_sales' => $record->total_sales ?? 0,
            ];
        });

        return view('reports.sales', compact(
            'totalSales',
            'totalTransactions',
            'sales',
            'productTypeSales'
        ));
    }


    /**
     * 3. INVENTORY REPORT
     */
    public function inventory(Request $request)
    {
        // VALIDATE FILTERS
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id'
            ],
        ]);

        // BASE PRODUCT QUERY
        $query = DB::table('products')
            ->leftJoin(
                'categories',
                'products.category_id',
                '=',
                'categories.id'
            );

        // SEARCH PRODUCT NAME OR CODE
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where(
                    'products.product_code',
                    'like',
                    "%{$search}%"
                )->orWhere(
                    'products.product_name',
                    'like',
                    "%{$search}%"
                );

            });
        }

        // FILTER BY CATEGORY
        if ($request->filled('category_id')) {
            $query->where(
                'products.category_id',
                $request->category_id
            );
        }

        // TOTAL PRODUCTS
        $totalProducts = (clone $query)
            ->count('products.id');

        // TOTAL STOCK QUANTITY
        $totalStock = (clone $query)
            ->sum('products.stock_quantity');

        // TOTAL INVENTORY VALUE
        $inventoryValue = (clone $query)
            ->selectRaw(
                'COALESCE(SUM(products.stock_quantity * products.purchase_price), 0) as total'
            )
            ->value('total');

        // LOW STOCK PRODUCTS
        $lowStockProducts = (clone $query)
            ->whereColumn(
                'products.stock_quantity',
                '<=',
                'products.minimum_stock'
            )
            ->count('products.id');

        // INVENTORY RECORDS
        $products = (clone $query)
            ->select(
                'products.*',
                'categories.category_name'
            )
            ->orderBy('products.product_name')
            ->paginate(15)
            ->withQueryString();

        // CATEGORY LIST
        $categories = DB::table('categories')
            ->orderBy('category_name')
            ->get();

        return view('reports.inventory', compact(
            'totalProducts',
            'totalStock',
            'inventoryValue',
            'lowStockProducts',
            'products',
            'categories'
        ));
    }


    /**
     * 4. STOCK MOVEMENT REPORT
     */
    public function stockMovement(Request $request)
    {
        // VALIDATE FILTERS
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from'
            ],
            'transaction_type' => [
                'nullable',
                'in:stock_in,stock_out,adjustment'
            ],
            'search' => [
                'nullable',
                'string',
                'max:100'
            ],
        ]);

        // BASE QUERY
        $query = DB::table('stock_transactions')
            ->join(
                'products',
                'stock_transactions.product_id',
                '=',
                'products.id'
            )
            ->leftJoin(
                'users',
                'stock_transactions.user_id',
                '=',
                'users.id'
            );

        // FILTER START DATE
        if ($request->filled('date_from')) {
            $query->whereDate(
                'stock_transactions.created_at',
                '>=',
                $request->date_from
            );
        }

        // FILTER END DATE
        if ($request->filled('date_to')) {
            $query->whereDate(
                'stock_transactions.created_at',
                '<=',
                $request->date_to
            );
        }

        // FILTER TRANSACTION TYPE
        if ($request->filled('transaction_type')) {
            $query->where(
                'stock_transactions.transaction_type',
                $request->transaction_type
            );
        }

        // SEARCH PRODUCT NAME OR CODE
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where(
                    'products.product_name',
                    'like',
                    "%{$search}%"
                )->orWhere(
                    'products.product_code',
                    'like',
                    "%{$search}%"
                );

            });
        }

        // TOTAL TRANSACTIONS
        $totalTransactions = (clone $query)
            ->count('stock_transactions.id');

        // TOTAL STOCK IN QUANTITY
        $totalStockIn = (clone $query)
            ->where(
                'stock_transactions.transaction_type',
                'stock_in'
            )
            ->sum('stock_transactions.quantity');

        // TOTAL STOCK OUT QUANTITY
        $totalStockOut = (clone $query)
            ->where(
                'stock_transactions.transaction_type',
                'stock_out'
            )
            ->sum('stock_transactions.quantity');

        // TOTAL ADJUSTMENTS
        $totalAdjustments = (clone $query)
            ->where(
                'stock_transactions.transaction_type',
                'adjustment'
            )
            ->count('stock_transactions.id');

        // TRANSACTION RECORDS
        $transactions = (clone $query)
            ->select(
                'stock_transactions.*',
                'products.product_code',
                'products.product_name',
                'users.name as recorded_by'
            )
            ->orderByDesc('stock_transactions.created_at')
            ->paginate(15)
            ->withQueryString();

        return view('reports.stock-movement', compact(
            'totalTransactions',
            'totalStockIn',
            'totalStockOut',
            'totalAdjustments',
            'transactions'
        ));
    }
}