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

    /* SEARCH DESIGN */
    .search-container {
        margin-bottom: 22px;
    }

    .search-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 220px;
        padding: 12px 15px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 14px;
        outline: none;
    }

    .search-input:focus {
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

    .table-wrapper {
        overflow-x: auto;
    }

    .products-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .products-table th {
        background: #1e3a5f;
        color: white;
        padding: 13px;
        text-align: left;
    }

    .products-table td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        color: #444;
    }

    .products-table tr:hover {
        background: #f8fafc;
    }

    .action-btn {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        font-size: 12px;
        border: none;
        cursor: pointer;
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

    @media(max-width: 600px) {
        .products-container {
            padding: 15px;
        }

        .search-form {
            flex-direction: column;
        }

        .search-input,
        .search-btn,
        .clear-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="products-container">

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

    {{-- PRODUCT SEARCH --}}
    <div class="search-container">

        <form action="{{ route('products.index') }}"
              method="GET"
              class="search-form">

            <input
                type="text"
                name="search"
                class="search-input"
                placeholder="Search by Product Code or Product Name..."
                value="{{ $search }}"
            >

            <button type="submit" class="search-btn">
                Search
            </button>

            @if($search)
                <a href="{{ route('products.index') }}"
                   class="clear-btn">
                    Clear
                </a>
            @endif

        </form>

        @if($search)
            <p class="search-info">
                Search results for:
                <strong>{{ $search }}</strong>
                — {{ $products->total() }} product(s) found.
            </p>
        @else
            <p class="search-info">
                Showing {{ $products->total() }} registered product(s).
            </p>
        @endif

    </div>

    {{-- PRODUCT TABLE --}}
    <div class="table-wrapper">

        <table class="products-table">

            <thead>
                <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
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
                        <td>{{ $product->product_code }}</td>

                        <td>{{ $product->product_name }}</td>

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

                        <td>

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

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="empty-message">
                            @if($search)
                                No products found matching "{{ $search }}".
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