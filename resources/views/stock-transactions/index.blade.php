@extends('layouts.app')

@section('title', 'Stock History')
@section('page-heading', 'Stock History')
@section('page-description', 'Monitor all inventory movements and stock transactions.')

@section('content')

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        padding: 22px;
        border-radius: 10px;
        border-left: 4px solid #3b82f6;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .stat-card p {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .stat-card h2 {
        color: #1e293b;
        font-size: 25px;
    }

    .history-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .history-header h3 {
        color: #1e3a5f;
    }

    .btn-add {
        background: #1e3a5f;
        color: white;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .history-table th {
        background: #f8fafc;
        color: #64748b;
        text-align: left;
        padding: 14px;
        font-size: 13px;
    }

    .history-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #e5e7eb;
        color: #475569;
        font-size: 14px;
    }

    .type-badge {
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .stock-in {
        background: #dcfce7;
        color: #15803d;
    }

    .stock-out {
        background: #fee2e2;
        color: #b91c1c;
    }

    .adjustment {
        background: #fef3c7;
        color: #92400e;
    }

    .empty-message {
        text-align: center;
        padding: 35px;
        color: #94a3b8;
    }

    .pagination {
        margin-top: 20px;
    }

    @media(max-width: 700px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .history-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

{{-- Statistics --}}
<div class="stats-grid">

    <div class="stat-card">
        <p>Total Transactions</p>
        <h2>{{ $transactions->total() }}</h2>
    </div>

    <div class="stat-card" style="border-left-color:#10b981;">
        <p>Low Stock Products</p>
        <h2>{{ $lowStockProducts->count() }}</h2>
    </div>

    <div class="stat-card" style="border-left-color:#f59e0b;">
        <p>Products Being Tracked</p>
        <h2>{{ \App\Models\Product::count() }}</h2>
    </div>

</div>

{{-- Transaction History --}}
<div class="history-card">

    <div class="history-header">

        <div>
            <h3>Inventory Transactions</h3>
            <p style="color:#94a3b8; font-size:13px; margin-top:5px;">
                Complete record of stock movements.
            </p>
        </div>

        <a href="{{ route('stock-transactions.create') }}"
           class="btn-add">
            + Add Transaction
        </a>

    </div>

    <div class="table-wrapper">

        <table class="history-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Transaction Type</th>
                    <th>Quantity</th>
                    <th>Performed By</th>
                    <th>Remarks</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transactions as $transaction)

                    <tr>

                        <td>{{ $transactions->firstItem() + $loop->index }}</td>

                        <td>
                            <strong>
                                {{ $transaction->product->product_name ?? 'Deleted Product' }}
                            </strong>
                            <br>
                            <small style="color:#94a3b8;">
                                {{ $transaction->product->product_code ?? 'N/A' }}
                            </small>
                        </td>

                        <td>
                            @php
                                $type = $transaction->transaction_type;
                            @endphp

                            <span class="type-badge
                                {{ $type === 'stock_in' ? 'stock-in' :
                                   ($type === 'stock_out' ? 'stock-out' : 'adjustment') }}">

                                {{ ucwords(str_replace('_', ' ', $type)) }}

                            </span>
                        </td>

                        <td>
                            <strong>
                                {{ $transaction->quantity }}
                            </strong>
                        </td>

                        <td>
                            {{ $transaction->user->name ?? 'Unknown' }}
                        </td>

                        <td>
                            {{ $transaction->remarks ?: '—' }}
                        </td>

                        <td>
                            {{ $transaction->created_at
                                ? $transaction->created_at->format('M d, Y h:i A')
                                : 'N/A' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty-message">
                            No stock transactions recorded yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $transactions->links() }}
    </div>

</div>

@endsection