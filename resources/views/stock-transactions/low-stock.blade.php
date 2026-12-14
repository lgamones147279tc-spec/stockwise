@extends('layouts.app')

@section('title', 'Low Stock Products')
@section('page-heading', 'Smart Restock Recommendations')
@section('page-description', 'Monitor inventory levels and get automatic restocking suggestions.')

@section('content')

<style>
    .stock-container {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }

    .stock-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .summary-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
    }

    .summary-card h3 {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 8px;
    }

    .summary-card strong {
        font-size: 25px;
        color: #1e3a5f;
    }

    .stock-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        min-width: 850px;
    }

    .stock-table th,
    .stock-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        font-size: 14px;
    }

    .stock-table th {
        background: #f8fafc;
        color: #64748b;
    }

    .badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .badge-critical {
        background: #fee2e2;
        color: #b91c1c;
    }

    .badge-out {
        background: #fecaca;
        color: #991b1b;
    }

    .badge-reorder {
        background: #fef3c7;
        color: #92400e;
    }

    .recommendation {
        color: #15803d;
        font-weight: bold;
    }

    .no-restock {
        color: #64748b;
        font-size: 13px;
    }

    .btn-stock {
        display: inline-block;
        background: #16a34a;
        color: #fff;
        padding: 8px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
        white-space: nowrap;
    }

    .btn-stock:hover {
        background: #15803d;
        color: #fff;
    }

    .empty {
        text-align: center;
        color: #94a3b8;
        padding: 30px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .recommendation-note {
        background: #eff6ff;
        border-left: 4px solid #3b82f6;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 6px;
        color: #1e40af;
        font-size: 13px;
    }
</style>

@php
    $totalLowStock = $products->count();

    $outOfStock = $products->where('stock_status', 'Out of Stock')->count();

    $criticalStock = $products->where('stock_status', 'Critical')->count();

    $totalSuggested = $products->sum('suggested_restock');
@endphp

<div class="stock-container">

    <div class="stock-summary">

        <div class="summary-card">
            <h3>Low Stock Products</h3>
            <strong>{{ $totalLowStock }}</strong>
        </div>

        <div class="summary-card">
            <h3>Out of Stock</h3>
            <strong style="color:#dc2626;">
                {{ $outOfStock }}
            </strong>
        </div>

        <div class="summary-card">
            <h3>Critical Stock</h3>
            <strong style="color:#ea580c;">
                {{ $criticalStock }}
            </strong>
        </div>

        <div class="summary-card">
            <h3>Total Suggested Restock</h3>
            <strong style="color:#16a34a;">
                {{ $totalSuggested }}
            </strong>
            <small style="display:block;color:#64748b;">
                Units
            </small>
        </div>

    </div>

    <div class="recommendation-note">
        <strong>Smart Restock Recommendation:</strong>
        StockWise suggests replenishing products to twice their
        minimum stock level. These are recommendations only;
        inventory will change only after a Stock In transaction.
    </div>

    <div class="table-responsive">

        <table class="stock-table">

            <thead>
                <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Current Stock</th>
                    <th>Minimum Stock</th>
                    <th>Status</th>
                    <th>Suggested Restock</th>
                    <th>Recommendation</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr>

                        <td>{{ $product->product_code }}</td>

                        <td>
                            <strong>{{ $product->product_name }}</strong>
                        </td>

                        <td>
                            {{ $product->stock_quantity ?? 0 }}
                        </td>

                        <td>
                            {{ $product->minimum_stock ?? 0 }}
                        </td>

                        <td>
                            @if($product->stock_status === 'Out of Stock')
                                <span class="badge badge-out">
                                    Out of Stock
                                </span>
                            @elseif($product->stock_status === 'Critical')
                                <span class="badge badge-critical">
                                    Critical
                                </span>
                            @else
                                <span class="badge badge-reorder">
                                    Reorder Point
                                </span>
                            @endif
                        </td>

                        <td>
                            <strong style="color:#16a34a;">
                                {{ $product->suggested_restock }} units
                            </strong>
                        </td>

                        <td>
                            @if($product->suggested_restock > 0)
                                <span class="recommendation">
                                    Restock Recommended
                                </span>
                            @else
                                <span class="no-restock">
                                    Monitor Stock
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($product->suggested_restock > 0)
                                <a href="{{ route('stock-transactions.create', [
                                    'type' => 'stock_in',
                                    'product_id' => $product->id
                                ]) }}" class="btn-stock">
                                    Restock
                                </a>
                            @else
                                <span class="no-restock">
                                    No Action
                                </span>
                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="empty">
                            <strong>All products are sufficiently stocked!</strong>
                            <br>
                            No restocking recommendations at this time.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection