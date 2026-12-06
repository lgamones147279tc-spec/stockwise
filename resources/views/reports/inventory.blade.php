@extends('layouts.app')

@section('title', 'Inventory Report')
@section('page-heading', 'Inventory Report')
@section('page-description', 'Monitor product quantities, stock levels, and inventory valuation.')

@section('content')

<style>
    .inventory-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .summary-card {
        background: white;
        padding: 24px;
        border-radius: 10px;
        border-left: 4px solid #1e3a5f;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    .summary-card h3 {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 12px;
    }

    .summary-card h2 {
        color: #1e3a5f;
        font-size: 24px;
    }

    .filter-card,
    .table-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        align-items: end;
    }

    .inventory-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .inventory-table th,
    .inventory-table td {
        padding: 13px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .inventory-table th {
        background: #f1f5f9;
        color: #475569;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .stock-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .stock-normal {
        background: #dcfce7;
        color: #166534;
    }

    .stock-low {
        background: #fef3c7;
        color: #92400e;
    }

    .stock-out {
        background: #fee2e2;
        color: #991b1b;
    }

    .pagination {
        margin-top: 20px;
    }

    .pagination a,
    .pagination span {
        display: inline-block;
        padding: 8px 12px;
        margin: 3px;
        background: #f1f5f9;
        color: #1e3a5f;
        border-radius: 5px;
        text-decoration: none;
    }

    .report-heading {
        display: none;
    }

    @media print {
        .sidebar,
        .header,
        .filter-card,
        .no-print,
        nav,
        aside {
            display: none !important;
        }

        .main {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        body {
            background: white !important;
        }

        .report-heading {
            display: block;
            margin-bottom: 20px;
        }

        .summary-card,
        .table-card {
            box-shadow: none;
            border: 1px solid #ddd;
        }

        .table-wrapper {
            overflow: visible;
        }

        .inventory-table {
            min-width: 100%;
            font-size: 10px;
        }

        .inventory-table th,
        .inventory-table td {
            padding: 7px;
        }

        @page {
            size: landscape;
            margin: 12mm;
        }
    }
</style>

{{-- VALIDATION ERRORS --}}
@if($errors->any())
    <div style="background:#fee2e2;color:#991b1b;padding:15px;border-radius:8px;margin-bottom:20px;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- PRINT HEADING --}}
<div class="report-heading">
    <h2>StockWise - Motor Parts Inventory System</h2>
    <h3>Inventory Report</h3>
    <p>Generated: {{ now()->format('M d, Y h:i A') }}</p>
    <hr>
</div>

{{-- SUMMARY CARDS --}}
<div class="inventory-summary">

    <div class="summary-card">
        <h3>Total Products</h3>
        <h2>{{ number_format($totalProducts) }}</h2>
    </div>

    <div class="summary-card">
        <h3>Total Stock Quantity</h3>
        <h2>{{ number_format($totalStock) }}</h2>
    </div>

    <div class="summary-card">
        <h3>Total Inventory Value</h3>
        <h2>₱{{ number_format($inventoryValue, 2) }}</h2>
    </div>

    <div class="summary-card">
        <h3>Low Stock Products</h3>
        <h2>{{ number_format($lowStockProducts) }}</h2>
    </div>

</div>

{{-- SEARCH AND FILTER --}}
<div class="filter-card no-print">

    <h3 style="color:#1e3a5f;margin-bottom:20px;">
        Search and Filter Inventory
    </h3>

    <form action="{{ route('reports.inventory') }}" method="GET">

        <div class="filter-grid">

            <div>
                <label class="form-label">Search Product</label>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Product name or code"
                    value="{{ request('search') }}">
            </div>

            <div>
                <label class="form-label">Category</label>

                <select name="category_id" class="form-control">
                    <option value="">All Categories</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->category_name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div>
                <button type="submit" class="btn btn-primary">
                    Apply Filter
                </button>

                <a href="{{ route('reports.inventory') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
            </div>

        </div>

    </form>

</div>

{{-- INVENTORY TABLE --}}
<div class="table-card">

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:20px;">

        <h3 style="color:#1e3a5f;">Product Inventory Records</h3>

        <button onclick="window.print()"
                class="btn btn-primary no-print">
            Print Report
        </button>

    </div>

    <div class="table-wrapper">

        <table class="inventory-table">

            <thead>
                <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Purchase Price</th>
                    <th>Selling Price</th>
                    <th>Stock Quantity</th>
                    <th>Minimum Stock</th>
                    <th>Inventory Value</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr>
                        <td>{{ $product->product_code }}</td>

                        <td>{{ $product->product_name }}</td>

                        <td>{{ $product->category_name ?? 'Uncategorized' }}</td>

                        <td>
                            ₱{{ number_format($product->purchase_price, 2) }}
                        </td>

                        <td>
                            ₱{{ number_format($product->selling_price, 2) }}
                        </td>

                        <td>{{ number_format($product->stock_quantity) }}</td>

                        <td>{{ number_format($product->minimum_stock) }}</td>

                        <td>
                            ₱{{ number_format(
                                $product->stock_quantity * $product->purchase_price,
                                2
                            ) }}
                        </td>

                        <td>
                            @if($product->stock_quantity == 0)
                                <span class="stock-status stock-out">
                                    Out of Stock
                                </span>
                            @elseif($product->stock_quantity <= $product->minimum_stock)
                                <span class="stock-status stock-low">
                                    Low Stock
                                </span>
                            @else
                                <span class="stock-status stock-normal">
                                    In Stock
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="9" style="text-align:center;padding:25px;">
                            No inventory records found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="pagination no-print">
        {{ $products->links() }}
    </div>

    {{-- BACK BUTTON --}}
    <div class="no-print" style="margin-top:20px;">
        <a href="{{ route('reports.index') }}"
           class="btn btn-secondary">
            Back to Reports
        </a>
    </div>

</div>

@endsection