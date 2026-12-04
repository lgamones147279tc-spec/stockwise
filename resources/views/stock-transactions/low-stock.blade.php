@extends('layouts.app')

@section('title', 'Low Stock Products')
@section('page-heading', 'Low Stock Products')
@section('page-description', 'Monitor products that need restocking.')

@section('content')

<style>
    .stock-container {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }

    .stock-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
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

    .low-badge {
        display: inline-block;
        background: #fee2e2;
        color: #b91c1c;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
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
    }

    .btn-stock:hover {
        background: #15803d;
        color: #fff;
    }

    .empty {
        text-align: center;
        color: #94a3b8;
        padding: 25px;
    }

    .table-responsive {
        overflow-x: auto;
    }
</style>

<div class="stock-container">

    <div class="table-responsive">
        <table class="stock-table">
            <thead>
                <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Current Stock</th>
                    <th>Minimum Stock</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->product_code }}</td>

                        <td>{{ $product->product_name }}</td>

                        <td>{{ $product->stock_quantity ?? 0 }}</td>

                        <td>{{ $product->minimum_stock ?? 0 }}</td>

                        <td>
                            <span class="low-badge">Low Stock</span>
                        </td>

                        <td>
                            <a href="{{ route('stock-transactions.create', [
                                'type' => 'stock_in',
                                'product_id' => $product->id
                            ]) }}" class="btn-stock">
                                Restock
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            No low stock products found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection