@extends('layouts.app')

@section('content')

<style>
    .product-page {
        padding: 20px;
    }

    .product-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .product-header h2 {
        margin: 0;
        font-weight: bold;
    }

    .product-table-container {
        width: 100%;
        overflow-x: auto;
        background: white;
        border-radius: 10px;
        border: 1px solid #dee2e6;
    }

    .product-table {
        width: 100%;
        min-width: 1350px;
        border-collapse: collapse;
        table-layout: auto;
    }

    .product-table th,
    .product-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #dee2e6;
        text-align: left;
        vertical-align: middle;
        white-space: nowrap;
    }

    .product-table th {
        background: #f1f4f9;
        font-weight: 700;
        color: #333;
    }

    .product-table tbody tr:hover {
        background: #f8f9fa;
    }

    .product-name {
        min-width: 220px;
        white-space: normal !important;
        font-weight: 600;
    }

    .product-category {
        min-width: 150px;
    }

    .product-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .product-actions form {
        margin: 0;
    }

    .action-btn {
        display: inline-block;
        padding: 8px 13px;
        border-radius: 5px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
    }

    .view-btn {
        background: #198754;
        color: white;
    }

    .view-btn:hover {
        background: #146c43;
        color: white;
    }

    .edit-btn {
        background: #0d6efd;
        color: white;
    }

    .edit-btn:hover {
        background: #0b5ed7;
        color: white;
    }

    .delete-btn {
        background: #dc3545;
        color: white;
    }

    .delete-btn:hover {
        background: #bb2d3b;
    }

    .status-badge {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        display: inline-block;
    }

    .in-stock {
        background: #d1e7dd;
        color: #0f5132;
    }

    .low-stock {
        background: #fff3cd;
        color: #856404;
    }

    .out-stock {
        background: #f8d7da;
        color: #842029;
    }

    .product-alert {
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    .success-alert {
        background: #d1e7dd;
        color: #0f5132;
    }

    .error-alert {
        background: #f8d7da;
        color: #842029;
    }

    .pagination-container {
        margin-top: 20px;
    }
</style>

<div class="product-page">

    {{-- Page Header --}}
    <div class="product-header">
        <div>
            <h2>Product List</h2>
            <p style="color: #6c757d; margin-top: 5px;">
                Manage your motor parts inventory
            </p>
        </div>

        <a href="{{ route('products.create') }}"
           class="btn btn-primary">
            + Add New Product
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="product-alert success-alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="product-alert error-alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="product-alert error-alert">
            <ul style="margin: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Products Table --}}
    <div class="product-table-container">

        <table class="product-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Purchase Price</th>
                    <th>Selling Price</th>
                    <th>Stock Quantity</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr>

                        <td>
                            {{ $products->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $product->product_code }}
                        </td>

                        <td class="product-name">
                            {{ $product->product_name }}
                        </td>

                        <td class="product-category">
                            {{ $product->category?->category_name ?? 'Uncategorized' }}
                        </td>

                        <td>
                            ₱{{ number_format($product->purchase_price, 2) }}
                        </td>

                        <td>
                            ₱{{ number_format($product->selling_price, 2) }}
                        </td>

                        <td>
                            {{ $product->stock_quantity }}
                        </td>

                        <td>
                            @if($product->stock_quantity <= 0)

                                <span class="status-badge out-stock">
                                    Out of Stock
                                </span>

                            @elseif($product->stock_quantity <= $product->minimum_stock)

                                <span class="status-badge low-stock">
                                    Low Stock
                                </span>

                            @else

                                <span class="status-badge in-stock">
                                    In Stock
                                </span>

                            @endif
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="product-actions">

                                {{-- View --}}
                                <a href="{{ route('products.show', $product->id) }}"
                                   class="action-btn view-btn">
                                    View
                                </a>

                                {{-- Edit --}}
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="action-btn edit-btn">
                                    Edit
                                </a>

                                {{-- Delete --}}
                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this product?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-btn delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9"
                            style="text-align: center; padding: 30px;">
                            No products found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="pagination-container">
        {{ $products->links() }}
    </div>

</div>

@endsection