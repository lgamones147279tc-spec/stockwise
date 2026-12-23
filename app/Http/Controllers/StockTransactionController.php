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
    // ==========================================
    // STOCK MANAGEMENT AND STOCK HISTORY
    // ==========================================
    public function index()
    {
        // Get transaction history
        $transactions = StockTransaction::with(['product', 'user'])
            ->latest()
            ->paginate(10);

        // Get low stock products
        $lowStockProducts = Product::whereColumn(
            'stock_quantity',
            '<=',
            'minimum_stock'
        )->get();

        // Get all products for the Stock Management table
        $products = Product::orderBy('product_name')->get();

        return view('stock-transactions.index', compact(
            'transactions',
            'lowStockProducts',
            'products'
        ));
    }

    // ==========================================
    // STOCK IN / STOCK OUT FORM
    // ==========================================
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

        // Automatically select product when coming from Low Stock page
        $selectedProduct = $request->query('product_id');

        // Suggested restock quantity
        $suggestedQuantity = null;

        if ($selectedProduct) {

            $product = Product::findOrFail($selectedProduct);

            $minimumStock = (int) ($product->minimum_stock ?? 0);
            $currentStock = (int) ($product->stock_quantity ?? 0);

            // Target stock is twice the minimum stock
            $targetStock = max(1, $minimumStock * 2);

            $suggestedQuantity = max(
                1,
                $targetStock - $currentStock
            );
        }

        return view('stock-transactions.create', compact(
            'products',
            'transactionType',
            'selectedProduct',
            'suggestedQuantity'
        ));
    }

    // ==========================================
    // SAVE STOCK TRANSACTION
    // ==========================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'transaction_type' => 'required|in:stock_in,stock_out,adjustment',
            'quantity' => 'required|integer|min:1',
            'remarks' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            // Lock product record to prevent simultaneous stock conflicts
            $product = Product::where('id', $validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = (int) $validated['quantity'];
            $type = $validated['transaction_type'];

            // STOCK IN
            if ($type === 'stock_in') {

                $product->stock_quantity += $quantity;

            }

            // STOCK OUT
            elseif ($type === 'stock_out') {

                if ($product->stock_quantity < $quantity) {

                    throw ValidationException::withMessages([
                        'quantity' => 'Insufficient stock. Available stock: '
                            . $product->stock_quantity,
                    ]);

                }

                $product->stock_quantity -= $quantity;

            }

            // STOCK ADJUSTMENT
            elseif ($type === 'adjustment') {

                // Adjustment means setting the actual counted stock
                $product->stock_quantity = $quantity;

            }

            // Save updated product quantity
            $product->save();

            // Record transaction history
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

    // ==========================================
    // LOW STOCK PRODUCTS
    // WITH SMART RESTOCK RECOMMENDATION
    // ==========================================
    public function lowStock()
    {
        $products = Product::whereColumn(
            'stock_quantity',
            '<=',
            'minimum_stock'
        )
        ->orderBy('stock_quantity', 'asc')
        ->get();

        foreach ($products as $product) {

            $currentStock = (int) ($product->stock_quantity ?? 0);

            $minimumStock = (int) ($product->minimum_stock ?? 0);

            // Target stock is twice the minimum stock
            $targetStock = max(1, $minimumStock * 2);

            // Calculate suggested restock quantity
            $product->suggested_restock = max(
                0,
                $targetStock - $currentStock
            );

            $product->target_stock = $targetStock;

            // Determine stock status
            if ($currentStock <= 0) {

                $product->stock_status = 'Out of Stock';

            } elseif ($currentStock < $minimumStock) {

                $product->stock_status = 'Critical';

            } else {

                $product->stock_status = 'Reorder Point';

            }
        }

        return view('stock-transactions.low-stock', compact('products'));
    }
}