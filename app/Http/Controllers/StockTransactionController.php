<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockTransactionController extends Controller
{
    // STOCK HISTORY
    public function index()
    {
        $transactions = StockTransaction::with(['product', 'user'])
            ->latest()
            ->paginate(10);

        $lowStockProducts = Product::whereColumn(
            'stock_quantity',
            '<=',
            'minimum_stock'
        )->get();

        return view('stock-transactions.index', compact(
            'transactions',
            'lowStockProducts'
        ));
    }

    // STOCK IN / STOCK OUT FORM
    public function create(Request $request)
    {
        $transactionType = $request->query('type', 'stock_in');

        if (!in_array($transactionType, [
            'stock_in',
            'stock_out',
            'adjustment'
        ])) {
            abort(404);
        }

        $products = Product::orderBy('product_name')->get();

        return view('stock-transactions.create', compact(
            'products',
            'transactionType'
        ));
    }

    // SAVE STOCK TRANSACTION
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'transaction_type' => 'required|in:stock_in,stock_out,adjustment',
            'quantity' => 'required|integer|min:1',
            'remarks' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            $product = Product::where('id', $validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = (int) $validated['quantity'];
            $type = $validated['transaction_type'];

            if ($type === 'stock_in') {

                $product->stock_quantity += $quantity;

            } elseif ($type === 'stock_out') {

                if ($product->stock_quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Insufficient stock. Available stock: '
                            . $product->stock_quantity,
                    ]);
                }

                $product->stock_quantity -= $quantity;

            } elseif ($type === 'adjustment') {

                // Adjustment means setting the actual counted stock.
                $product->stock_quantity = $quantity;
            }

            $product->save();

            StockTransaction::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'transaction_type' => $type,
                'quantity' => $quantity,
                'remarks' => $validated['remarks'] ?? null,
            ]);
        });

        return redirect()
            ->route('stock-transactions.index')
            ->with('success', 'Stock transaction recorded successfully!');
    }

    // LOW STOCK PRODUCTS
    public function lowStock()
    {
        $products = Product::whereColumn(
            'stock_quantity',
            '<=',
            'minimum_stock'
        )->get();

        return view('stock-transactions.low-stock', compact('products'));
    }
}