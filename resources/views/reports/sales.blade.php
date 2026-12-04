@extends('layouts.app')

@section('title', 'Sales Report')
@section('page-heading', 'Sales Report')
@section('page-description', 'View and monitor sales transactions.')

@section('content')

<style>
    .sales-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .summary-card {
        background: white;
        padding: 25px;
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
        font-size: 25px;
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

    .sales-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
        font-size: 13px;
    }

    .sales-table th,
    .sales-table td {
        padding: 14px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }

    .sales-table th {
        background: #f1f5f9;
        color: #475569;
    }

    .table-wrapper {
        overflow-x: auto;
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

    @media print {
        .sidebar,
        .header,
        .filter-card,
        .no-print {
            display: none !important;
        }

        .main {
            margin: 0 !important;
            padding: 0 !important;
        }

        body {
            background: white;
        }

        .summary-card,
        .table-card {
            box-shadow: none;
            border: 1px solid #ddd;
        }
    }
</style>

{{-- VALIDATION ERRORS --}}
@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- SALES SUMMARY --}}
<div class="sales-summary">

    <div class="summary-card">
        <h3>Total Sales</h3>
        <h2>₱{{ number_format($totalSales, 2) }}</h2>
    </div>

    <div class="summary-card">
        <h3>Total Transactions</h3>
        <h2>{{ number_format($totalTransactions) }}</h2>
    </div>

</div>

{{-- DATE FILTER --}}
<div class="filter-card no-print">

    <h3 style="margin-bottom:20px;color:#1e3a5f;">
        Filter Sales by Date
    </h3>

    <form action="{{ route('reports.sales') }}" method="GET">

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
                <button type="submit" class="btn btn-primary">
                    Apply Filter
                </button>

                <a href="{{ route('reports.sales') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
            </div>

        </div>

    </form>

</div>

{{-- SALES TABLE --}}
<div class="table-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 style="color:#1e3a5f;">Sales Transactions</h3>

        <button onclick="window.print()"
                class="btn btn-primary no-print">
            Print Report
        </button>

    </div>

    <div class="table-wrapper">

        <table class="sales-table">

            <thead>
                <tr>
                    <th>Invoice Number</th>
                    <th>Customer</th>
                    <th>Payment Method</th>
                    <th>Total Amount</th>
                    <th>Transaction Date</th>
                </tr>
            </thead>

            <tbody>

                @forelse($sales as $sale)

                    <tr>
                        <td>{{ $sale->invoice_number }}</td>

                        <td>
                            {{ $sale->customer_name ?? 'Walk-in Customer' }}
                        </td>

                        <td>
                            {{ $sale->payment_method ?? 'N/A' }}
                        </td>

                        <td>
                            ₱{{ number_format($sale->total_amount ?? 0, 2) }}
                        </td>

                        <td>
                            {{ $sale->created_at
                                ? \Carbon\Carbon::parse($sale->created_at)->format('M d, Y h:i A')
                                : 'N/A' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" style="text-align:center;padding:25px;">
                            No sales transactions found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination no-print">
        {{ $sales->links() }}
    </div>

    <div class="no-print" style="margin-top:20px;">
        <a href="{{ route('reports.index') }}"
           class="btn btn-secondary">
            Back to Reports
        </a>
    </div>

</div>

@endsection