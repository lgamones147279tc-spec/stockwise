@extends('layouts.app')

@section('title', 'Stock Movement Report')
@section('page-heading', 'Stock Movement Report')
@section('page-description', 'Monitor all stock in, stock out, and adjustment transactions.')

@section('content')

<style>
    .movement-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .summary-card {
        background: white;
        padding: 23px;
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
        font-size: 25px;
        color: #1e3a5f;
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
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 15px;
        align-items: end;
    }

    .movement-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .movement-table th,
    .movement-table td {
        padding: 13px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .movement-table th {
        background: #f1f5f9;
        color: #475569;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .type-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .badge-in {
        background: #dcfce7;
        color: #166534;
    }

    .badge-out {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-adjustment {
        background: #fef3c7;
        color: #92400e;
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

        .movement-table {
            min-width: 100%;
            font-size: 10px;
        }

        .movement-table th,
        .movement-table td {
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
    <h3>Stock Movement Report</h3>
    <p>Generated: {{ now()->format('M d, Y h:i A') }}</p>
    <hr>
</div>

{{-- SUMMARY CARDS --}}
<div class="movement-summary">

    <div class="summary-card">
        <h3>Total Transactions</h3>
        <h2>{{ number_format($totalTransactions) }}</h2>
    </div>

    <div class="summary-card">
        <h3>Total Stock In</h3>
        <h2>{{ number_format($totalStockIn) }}</h2>
    </div>

    <div class="summary-card">
        <h3>Total Stock Out</h3>
        <h2>{{ number_format($totalStockOut) }}</h2>
    </div>

    <div class="summary-card">
        <h3>Stock Adjustments</h3>
        <h2>{{ number_format($totalAdjustments) }}</h2>
    </div>

</div>

{{-- FILTERS --}}
<div class="filter-card no-print">

    <h3 style="color:#1e3a5f;margin-bottom:20px;">
        Filter Stock Transactions
    </h3>

    <form action="{{ route('reports.stock-movement') }}" method="GET">

        <div class="filter-grid">

            <div>
                <label class="form-label">Date From</label>
                <input
                    type="date"
                    name="date_from"
                    class="form-control"
                    value="{{ request('date_from') }}">
            </div>

            <div>
                <label class="form-label">Date To</label>
                <input
                    type="date"
                    name="date_to"
                    class="form-control"
                    value="{{ request('date_to') }}">
            </div>

            <div>
                <label class="form-label">Transaction Type</label>

                <select name="transaction_type" class="form-control">
                    <option value="">All Transactions</option>

                    <option value="stock_in"
                        {{ request('transaction_type') == 'stock_in' ? 'selected' : '' }}>
                        Stock In
                    </option>

                    <option value="stock_out"
                        {{ request('transaction_type') == 'stock_out' ? 'selected' : '' }}>
                        Stock Out
                    </option>

                    <option value="adjustment"
                        {{ request('transaction_type') == 'adjustment' ? 'selected' : '' }}>
                        Adjustment
                    </option>
                </select>
            </div>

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
                <button type="submit" class="btn btn-primary">
                    Apply Filter
                </button>

                <a href="{{ route('reports.stock-movement') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
            </div>

        </div>

    </form>

</div>

{{-- TRANSACTION TABLE --}}
<div class="table-card">

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:20px;">

        <h3 style="color:#1e3a5f;">Stock Transaction History</h3>

        <button onclick="window.print()"
                class="btn btn-primary no-print">
            Print Report
        </button>

    </div>

    <div class="table-wrapper">

        <table class="movement-table">

            <thead>
                <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Transaction Type</th>
                    <th>Quantity</th>
                    <th>Remarks</th>
                    <th>Recorded By</th>
                    <th>Transaction Date</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transactions as $transaction)

                    <tr>

                        <td>{{ $transaction->product_code }}</td>

                        <td>{{ $transaction->product_name }}</td>

                        <td>
                            @if($transaction->transaction_type == 'stock_in')
                                <span class="type-badge badge-in">
                                    Stock In
                                </span>
                            @elseif($transaction->transaction_type == 'stock_out')
                                <span class="type-badge badge-out">
                                    Stock Out
                                </span>
                            @else
                                <span class="type-badge badge-adjustment">
                                    Adjustment
                                </span>
                            @endif
                        </td>

                        <td>{{ number_format($transaction->quantity) }}</td>

                        <td>{{ $transaction->remarks ?? 'N/A' }}</td>

                        <td>{{ $transaction->recorded_by ?? 'N/A' }}</td>

                        <td>
                            {{ $transaction->created_at
                                ? \Carbon\Carbon::parse($transaction->created_at)->format('M d, Y h:i A')
                                : 'N/A' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" style="text-align:center;padding:25px;">
                            No stock transactions found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="pagination no-print">
        {{ $transactions->links() }}
    </div>

    <div class="no-print" style="margin-top:20px;">

        <a href="{{ route('reports.index') }}"
           class="btn btn-secondary">
            Back to Reports
        </a>

    </div>

</div>

@endsection