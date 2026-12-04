<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    // Display sales history
    public function index()
    {
        $sales = Sale::latest()->paginate(10);

        return view('sales.index', compact('sales'));
    }

    // Display create sale form
    public function create()
    {
        $products = Product::where('stock_quantity', '>', 0)
            ->orderBy('product_name')
            ->get();

        return view('sales.create', compact('products'));
    }

    // Store a new sale
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'payment_method' => 'required|string|max:50',
            'amount_received' => 'required|numeric|min:0',

            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id|distinct',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        $sale = DB::transaction(function () use ($validated) {

            $items = [];
            $total = 0;

            // Lock products and calculate total
            foreach ($validated['products'] as $item) {

                $product = Product::where('id', $item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (int) $item['quantity'];

                if ($product->stock_quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'products' => "Insufficient stock for {$product->product_name}. Available stock: {$product->stock_quantity}.",
                    ]);
                }

                $price = (float) $product->selling_price;
                $subtotal = round($price * $quantity, 2);

                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];

                $total += $subtotal;
            }

            $total = round($total, 2);
            $received = round((float) $validated['amount_received'], 2);

            if ($received < $total) {
                throw ValidationException::withMessages([
                    'amount_received' => 'Amount received must be equal to or greater than the total amount.',
                ]);
            }

            // Create invoice
            $sale = Sale::create([
                'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'] ?? null,
                'total_amount' => $total,
                'payment_method' => $validated['payment_method'],
                'amount_received' => $received,
                'change_amount' => round($received - $total, 2),
            ]);

            // Save sale items and deduct inventory
            foreach ($items as $item) {

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product = $item['product'];

                $product->decrement('stock_quantity', $item['quantity']);

                // Record stock transaction
                StockTransaction::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'transaction_type' => 'stock_out',
                    'quantity' => $item['quantity'],
                    'remarks' => 'Sale Invoice: ' . $sale->invoice_number,
                ]);
            }

            return $sale;
        });

        return redirect()
            ->route('sales.show', $sale->id)
            ->with('success', 'Sale recorded successfully!');
    }

    // Display individual sale
    public function show($id)
    {
        $sale = Sale::findOrFail($id);

        $saleItems = SaleItem::with('product')
            ->where('sale_id', $sale->id)
            ->get();

        return view('sales.show', compact('sale', 'saleItems'));
    }
}