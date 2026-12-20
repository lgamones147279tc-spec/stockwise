@extends('layouts.app')

@section('title', 'Sales Report')
@section('page-heading', 'Sales Report')
@section('page-description', 'View, filter, and monitor sales transactions.')

@section('content')

@php
    $genuine = $productTypeSales->firstWhere('product_type', 'Genuine');
    $replacement = $productTypeSales->firstWhere('product_type', 'Replacement');

    $genuineQuantity = $genuine->total_quantity ?? 0;
    $genuineRevenue = $genuine->total_sales ?? 0;

    $replacementQuantity = $replacement->total_quantity ?? 0;
    $replacementRevenue = $replacement->total_sales ?? 0;

    $maxRevenue = max($genuineRevenue, $replacementRevenue, 1);

    $genuineWidth = ($genuineRevenue / $maxRevenue) * 100;
    $replacementWidth = ($replacementRevenue / $maxRevenue) * 100;
@endphp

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

    .type-comparison {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .type-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    .type-card h3 {
        color: #1e3a5f;
        font-size: 17px;
        margin-bottom: 15px;
    }

    .type-card .revenue {
        font-size: 24px;
        font-weight: bold;
        color: #1e3a5f;
        margin-bottom: 8px;
    }

    .type-card p {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 0;
    }

    .genuine-card {
        border-top: 4px solid #16a34a;
    }

    .replacement-card {
        border-top: 4px solid #2563eb;
    }

    .comparison-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    .comparison-row {
        margin-top: 20px;
    }

    .comparison-label {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 8px;
        font-size: 13px;
        color: #475569;
    }

    .bar-background {
        width: 100%;
        height: 12px;
        background: #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
    }

    .bar-fill {
        height: 100%;
        border-radius: 20px;
    }

    .genuine-bar {
        background: #16a34a;
    }

    .replacement-bar {
        background: #2563eb;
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
            font-family: Arial, sans-serif;
        }

        .report-heading {
            display: block;
            margin-bottom: 25px;
        }

        .summary-card,
        .type-card,
        .comparison-card,
        .table-card {
            box-shadow: none;
            border: 1px solid #ddd;
        }

        .sales-table {
            width: 100%;
            min-width: 100%;
            font-size: 11px;
        }

        .sales-table th,
        .sales-table td {
            padding: 8px;
        }

        .table-wrapper {
            overflow: visible;
        }

        @page {
            size: landscape;
            margin: 15mm;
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
    <h3>Sales Report</h3>
    <p>
        Report Period:
        {{ request('date_from') ? \Carbon\Carbon::parse(request('date_from'))->format('M d, Y') : 'All Dates' }}
        -
        {{ request('date_to') ? \Carbon\Carbon::parse(request('date_to'))->format('M d, Y') : 'Present' }}
    </p>
    <p>Generated: {{ now()->format('M d, Y h:i A') }}</p>
    <hr>
</div>

{{-- SUMMARY CARDS --}}
<div class="sales-summary">

    <div class="summary-card">
        <h3>Total Sales Revenue</h3>
        <h2>₱{{ number_format($totalSales, 2) }}</h2>
    </div>

    <div class="summary-card">
        <h3>Total Transactions</h3>
        <h2>{{ number_format($totalTransactions) }}</h2>
    </div>

</div>

{{-- SALES BY PRODUCT TYPE --}}
<div class="type-comparison">

    <div class="type-card genuine-card">
        <h3>Genuine Parts</h3>
        <div class="revenue">
            ₱{{ number_format($genuineRevenue, 2) }}
        </div>
        <p>{{ number_format($genuineQuantity) }} items sold</p>
    </div>

    <div class="type-card replacement-card">
        <h3>Replacement Parts</h3>
        <div class="revenue">
            ₱{{ number_format($replacementRevenue, 2) }}
        </div>
        <p>{{ number_format($replacementQuantity) }} items sold</p>
    </div>

</div>

{{-- REVENUE COMPARISON --}}
<div class="comparison-card">

    <h3 style="color:#1e3a5f;">Genuine vs Replacement Sales Comparison</h3>

    <div class="comparison-row">
        <div class="comparison-label">
            <strong>Genuine Parts</strong>
            <span>₱{{ number_format($genuineRevenue, 2) }}</span>
        </div>

        <div class="bar-background">
            <div class="bar-fill genuine-bar"
                 style="width: {{ $genuineWidth }}%;">
            </div>
        </div>
    </div>

    <div class="comparison-row">
        <div class="comparison-label">
            <strong>Replacement Parts</strong>
            <span>₱{{ number_format($replacementRevenue, 2) }}</span>
        </div>

        <div class="bar-background">
            <div class="bar-fill replacement-bar"
                 style="width: {{ $replacementWidth }}%;">
            </div>
        </div>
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

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:10px;">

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

    {{-- PAGINATION --}}
    <div class="pagination no-print">
        {{ $sales->links() }}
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