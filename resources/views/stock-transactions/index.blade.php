@extends('layouts.app')

@section('title', 'Stock History')
@section('page-heading', 'Stock History')
@section('page-description', 'Monitor and review all inventory stock transactions.')

@section('content')

<style>
    .history-container {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    /* STATISTICS CARDS */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: #fff;
        padding: 23px;
        border-radius: 12px;
        border-left: 4px solid #1e3a5f;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        box-sizing: border-box;
    }

    .stat-card p {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin: 0 0 12px;
    }

    .stat-card h2 {
        color: #1e3a5f;
        font-size: 25px;
        font-weight: 700;
        margin: 0;
        overflow-wrap: anywhere;
    }

    /* HISTORY SECTION */
    .history-card {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .history-header h3 {
        color: #1e3a5f;
        font-size: 18px;
        font-weight: 700;
        margin: 0;
    }

    .history-header p {
        color: #94a3b8;
        font-size: 13px;
        margin: 6px 0 0;
    }

    /* ADD BUTTON */
    .btn-add {
        display: inline-block;
        background: #1e3a5f;
        color: #fff;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
        white-space: nowrap;
    }

    .btn-add:hover {
        background: #f59e0b;
        color: #1e293b;
    }

    /* TABLE SCROLLBAR */
    .table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        border-radius: 8px;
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

    /* HISTORY TABLE */
    .history-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 13px;
    }

    .history-table th {
        background: #1e3a5f;
        color: #fff;
        text-align: left;
        padding: 14px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .history-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #475569;
        font-size: 13px;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .history-table tbody tr:hover {
        background: #f8fafc;
    }

    .history-table th:nth-child(1) { width: 5%; }
    .history-table th:nth-child(2) { width: 19%; }
    .history-table th:nth-child(3) { width: 14%; }
    .history-table th:nth-child(4) { width: 9%; }
    .history-table th:nth-child(5) { width: 15%; }
    .history-table th:nth-child(6) { width: 20%; }
    .history-table th:nth-child(7) { width: 18%; }

    /* TRANSACTION BADGES */
    .type-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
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

    /* EMPTY MESSAGE */
    .empty-message {
        color: #64748b;
        padding: 30px 10px !important;
        text-align: center;
        font-size: 14px;
    }

    /* PAGINATION */
    .pagination {
        margin-top: 20px;
        width: 100%;
        overflow-x: auto;
    }

    .pagination nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .pagination svg {
        width: 14px !important;
        height: 14px !important;
        max-width: 14px !important;
        max-height: 14px !important;
    }

    .pagination a,
    .pagination span,
    .pagination button {
        font-size: 13px !important;
    }

    .pagination a {
        padding: 8px 12px !important;
    }

    .pagination svg path {
        stroke-width: 2;
    }

    .pagination button svg {
        width: 14px !important;
        height: 14px !important;
    }

    /* RESPONSIVE DESIGN */
    @media (max-width: 700px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .history-card {
            padding: 15px;
        }

        .history-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .btn-add {
            width: 100%;
            text-align: center;
            box-sizing: border-box;
        }
    }

    /* PRINT DESIGN */
    @media print {
        .sidebar,
        .header,
        .btn-add,
        .pagination {
            display: none !important;
        }

        .history-container {
            width: 100% !important;
        }

        .history-card,
        .stat-card {
            box-shadow: none;
            border: 1px solid #ddd;
            break-inside: avoid;
        }

        .table-wrapper {
            overflow: visible !important;
        }

        .history-table {
            min-width: 100% !important;
            font-size: 9px;
        }

        .history-table th,
        .history-table td {
            padding: 7px;
        }
    }
</style>

<div class="history-container">

    {{-- STATISTICS --}}
    <div class="stats-grid">

        <div class="stat-card">
            <p>Total Transactions</p>
            <h2>{{ number_format($transactions->total()) }}</h2>
        </div>

        <div class="stat-card" style="border-left-color:#f59e0b;">
            <p>Low Stock Products</p>
            <h2>{{ number_format($lowStockProducts->count()) }}</h2>
        </div>

        <div class="stat-card" style="border-left-color:#10b981;">
            <p>Products Being Tracked</p>
            <h2>{{ number_format(\App\Models\Product::count()) }}</h2>
        </div>

    </div>

    {{-- TRANSACTION HISTORY --}}
    <div class="history-card">

        <div class="history-header">

            <div>
                <h3>Stock Transaction Records</h3>
                <p>
                    Complete record of all stock-in, stock-out, and adjustment transactions.
                </p>
            </div>

            <a href="{{ route('stock-transactions.create') }}"
               class="btn-add">
                + Add Transaction
            </a>

        </div>

        {{-- TABLE --}}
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

                        @php
                            $type = $transaction->transaction_type;
                        @endphp

                        <tr>

                            <td>
                                {{ $transactions->firstItem() + $loop->index }}
                            </td>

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
                                <span class="type-badge
                                    {{ $type === 'stock_in' ? 'stock-in' :
                                       ($type === 'stock_out' ? 'stock-out' : 'adjustment') }}">

                                    {{ ucwords(str_replace('_', ' ', $type)) }}

                                </span>
                            </td>

                            <td>
                                <strong>
                                    {{ number_format($transaction->quantity) }}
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

        {{-- PAGINATION --}}
        <div class="pagination">
            {{ $transactions->links() }}
        </div>

    </div>

</div>

@endsection