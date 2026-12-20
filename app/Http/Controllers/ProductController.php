<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Display and search products
    public function index(Request $request)
    {
        $search = $request->input('search');
        $productType = $request->input('product_type');

        $products = Product::with(['category', 'supplier'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('product_code', 'LIKE', "%{$search}%")
                      ->orWhere('product_name', 'LIKE', "%{$search}%");
                });
            })
            ->when($productType, function ($query, $productType) {
                $query->where('product_type', $productType);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact(
            'products',
            'search',
            'productType'
        ));
    }

    // Show create product form
    public function create()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('products.create', compact(
            'categories',
            'suppliers'
        ));
    }

    // Save new product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_code' => 'required|string|max:255|unique:products,product_code',
            'product_name' => 'required|string|max:255',
            'product_type' => 'required|in:Genuine,Replacement',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product added successfully!');
    }

    // Display a specific product
    public function show(Product $product)
    {
        $product->load(['category', 'supplier']);

        return view('products.show', compact('product'));
    }

    // Show edit product form
    public function edit(Product $product)
    {
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('products.edit', compact(
            'product',
            'categories',
            'suppliers'
        ));
    }

    // Update existing product
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'product_code' => 'required|string|max:255|unique:products,product_code,' . $product->id,
            'product_name' => 'required|string|max:255',
            'product_type' => 'required|in:Genuine,Replacement',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        // Current stock is not changed through product editing.
        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Check if the product has stock transactions
        if ($product->stockTransactions()->exists()) {
            return redirect()->route('products.index')
                ->with('error', 'Cannot delete this product because it has existing stock transactions.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully!');
    }
}