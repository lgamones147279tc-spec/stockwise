@extends('layouts.app')

@section('title', 'Products')
@section('page-heading', 'Product Management')
@section('page-description', 'Manage and monitor your motor parts inventory.')

@section('content')

<style>
    .products-container {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    .products-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .products-header h2 {
        color: #1e3a5f;
        font-size: 22px;
    }

    .add-btn {
        background: #1e3a5f;
        color: white;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: bold;
    }

    .add-btn:hover {
        background: #f59e0b;
        color: #fff;
    }

    /* SEARCH AND FILTER */
    .search-container {
        margin-bottom: 22px;
    }

    .search-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-input,
    .filter-select {
        padding: 12px 15px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 14px;
        outline: none;
        background: white;
        color: #1e293b;
    }

    .search-input {
        flex: 1;
        min-width: 220px;
    }

    .filter-select {
        min-width: 190px;
        cursor: pointer;
    }

    .search-input:focus,
    .filter-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(37,99,235,.1);
    }

    .search-btn {
        background: #1e3a5f;
        color: white;
        padding: 11px 20px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        font-weight: bold;
    }

    .search-btn:hover {
        background: #34577f;
    }

    .clear-btn {
        background: #e2e8f0;
        color: #334155;
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: bold;
    }

    .clear-btn:hover {
        background: #cbd5e1;
        color: #1e293b;
    }

    .search-info {
        color: #64748b;
        font-size: 13px;
        margin-top: 10px;
    }

    /* PRODUCT TYPE BADGES */
    .type-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        white-space: nowrap;
    }

    .type-genuine {
        background: #dcfce7;
        color: #166534;
    }

    .type-replacement {
        background: #dbeafe;
        color: #1e40af;
    }

    /* TABLE */
    .table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        border-radius: 8px;
        scrollbar-width: thin;
        scrollbar-color: #94a3b8 #e2e8f0;
    }

    .table-wrapper::-webkit-scrollbar {
        height: 9px;
    }

    .table-wrapper::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 10px;
    }

    .table-wrapper::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 10px;
    }

    .table-wrapper::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    .products-table {
        width: 100%;
        min-width: 1350px;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .products-table th {
        background: #1e3a5f;
        color: white;
        padding: 13px;
        text-align: left;
        white-space: nowrap;
    }

    .products-table td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        color: #444;
        vertical-align: middle;
    }

    .products-table tr:hover {
        background: #f8fafc;
    }

    /* COLUMN WIDTHS */
    .products-table th:nth-child(1),
    .products-table td:nth-child(1) {
        width: 120px;
    }

    .products-table th:nth-child(2),
    .products-table td:nth-child(2) {
        width: 190px;
    }

    .products-table th:nth-child(3),
    .products-table td:nth-child(3) {
        width: 145px;
    }

    .products-table th:nth-child(4),
    .products-table td:nth-child(4) {
        width: 150px;
    }

    .products-table th:nth-child(5),
    .products-table td:nth-child(5) {
        width: 170px;
    }

    .products-table th:nth-child(6),
    .products-table td:nth-child(6) {
        width: 140px;
    }

    .products-table th:nth-child(7),
    .products-table td:nth-child(7) {
        width: 140px;
    }

    .products-table th:nth-child(8),
    .products-table td:nth-child(8) {
        width: 100px;
    }

    .products-table th:nth-child(9),
    .products-table td:nth-child(9) {
        width: 190px;
    }

    /* ACTION BUTTONS */
    .actions-cell {
        white-space: nowrap;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-wrap: nowrap;
    }

    .action-btn {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        font-size: 12px;
        border: none;
        cursor: pointer;
        flex-shrink: 0;
    }

    .view-btn {
        background: #2563eb;
    }

    .edit-btn {
        background: #f59e0b;
    }

    .delete-btn {
        background: #dc2626;
    }

    .view-btn:hover {
        background: #1d4ed8;
    }

    .edit-btn:hover {
        background: #d97706;
    }

    .delete-btn:hover {
        background: #b91c1c;
    }

    /* STOCK STATUS */
    .stock-low {
        color: #dc2626;
        font-weight: bold;
    }

    .stock-normal {
        color: #16a34a;
        font-weight: bold;
    }

    .empty-message {
        text-align: center;
        padding: 30px;
        color: #777;
    }

    /* ALERTS */
    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 15px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 15px;
    }

    /* MOBILE */
    @media(max-width: 600px) {
        .products-container {
            padding: 15px;
        }

        .search-form {
            flex-direction: column;
        }

        .search-input,
        .filter-select,
        .search-btn,
        .clear-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="products-container">

    {{-- HEADER --}}
    <div class="products-header">
        <div>
            <h2>Product List</h2>
            <p>View and monitor all available motor parts.</p>
        </div>

        {{-- ADMIN ONLY --}}
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('products.create') }}" class="add-btn">
                + Add Product
            </a>
        @endif
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- PRODUCT SEARCH AND FILTER --}}
    <div class="search-container">

        <form action="{{ route('products.index') }}"
              method="GET"
              class="search-form">

            <input
                type="text"
                name="search"
                class="search-input"
                placeholder="Search by Product Code or Product Name..."
                value="{{ $search ?? '' }}"
            >

            <select name="product_type" class="filter-select">
                <option value="">All Product Types</option>

                <option value="Genuine"
                    {{ ($productType ?? '') == 'Genuine' ? 'selected' : '' }}>
                    Genuine / Original
                </option>

                <option value="Replacement"
                    {{ ($productType ?? '') == 'Replacement' ? 'selected' : '' }}>
                    Replacement / Aftermarket
                </option>
            </select>

            <button type="submit" class="search-btn">
                Search / Filter
            </button>

            @if(!empty($search) || !empty($productType))
                <a href="{{ route('products.index') }}" class="clear-btn">
                    Clear
                </a>
            @endif

        </form>

        <p class="search-info">
            @if(!empty($search) || !empty($productType))
                Found {{ $products->total() }} matching product(s).

                @if(!empty($search))
                    Search: <strong>{{ $search }}</strong>
                @endif

                @if(!empty($productType))
                    | Type: <strong>{{ $productType }}</strong>
                @endif
            @else
                Showing {{ $products->total() }} registered product(s).
            @endif
        </p>

    </div>

    {{-- PRODUCT TABLE --}}
    <div class="table-wrapper">

        <table class="products-table">

            <thead>
                <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Product Type</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th>Purchase Price</th>
                    <th>Selling Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr>

                        <td>
                            {{ $product->product_code }}
                        </td>

                        <td>
                            {{ $product->product_name }}
                        </td>

                        {{-- PRODUCT TYPE --}}
                        <td>
                            @if($product->product_type === 'Genuine')
                                <span class="type-badge type-genuine">
                                    Genuine
                                </span>
                            @else
                                <span class="type-badge type-replacement">
                                    Replacement
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $product->category->category_name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $product->supplier->supplier_name ?? 'N/A' }}
                        </td>

                        <td>
                            ₱{{ number_format($product->purchase_price, 2) }}
                        </td>

                        <td>
                            ₱{{ number_format($product->selling_price, 2) }}
                        </td>

                        <td>
                            @if($product->stock_quantity <= $product->minimum_stock)
                                <span class="stock-low">
                                    {{ $product->stock_quantity }} (Low)
                                </span>
                            @else
                                <span class="stock-normal">
                                    {{ $product->stock_quantity }}
                                </span>
                            @endif
                        </td>

                        <td class="actions-cell">

                            <div class="action-buttons">

                                <a href="{{ route('products.show', $product->id) }}"
                                   class="action-btn view-btn">
                                    View
                                </a>

                                {{-- ADMIN ONLY --}}
                                @if(auth()->user()->role === 'admin')

                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="action-btn edit-btn">
                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Are you sure you want to delete this product?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-btn delete-btn">
                                            Delete
                                        </button>

                                    </form>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="empty-message">
                            @if(!empty($search) || !empty($productType))
                                No products found matching your search or filter.
                            @else
                                No products found.
                            @endif
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div style="margin-top: 20px;">
        {{ $products->links() }}
    </div>

</div>

@endsection