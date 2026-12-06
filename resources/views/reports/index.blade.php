@extends('layouts.app')

@section('title', 'Reports')
@section('page-heading', 'Reports Dashboard')
@section('page-description', 'Sales and inventory performance overview.')

@section('content')

<style>
    .report-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .report-card {
        background: white;
        padding: 23px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
        border-left: 4px solid #1e3a5f;
    }

    .report-card h3 {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .report-card h2 {
        font-size: 25px;
        color: #1e3a5f;
    }

    .report-section {
        background: white;
        padding: 23px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
        overflow-x: auto;
    }

    .report-section h3 {
        margin-bottom: 18px;
        color: #1e3a5f;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        min-width: 550px;
    }

    .report-table th,
    .report-table td {
        padding: 13px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .report-table th {
        background: #f1f5f9;
        color: #475569;
    }

    .report-links {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 25px;
    }

    .report-links a {
        display: inline-block;
        background: #1e3a5f;
        color: white;
        padding: 12px 17px;
        text-decoration: none;
        border-radius: 7px;
        font-size: 13px;
    }

    .report-links a:hover {
        background: #34577f;
    }

    .print-button {
        background: #f59e0b;
        color: #1e293b;
        padding: 12px 17px;
        border: 0;
        border-radius: 7px;
        cursor: pointer;
        font-size: 13px;
    }

    .empty-message {
        color: #64748b;
        padding: 18px 0;
        text-align: center;
    }

    @media print {
        .sidebar,
        .header,
        .report-links,
        .no-print {
            display: none !important;
        }

        .main {
            margin: 0 !important;
            padding: 0 !important;
        }

        body {
            background: white !important;
        }

        .report-card,
        .report-section {
            box-shadow: none;
            border: 1px solid #ddd;
        }
    }
</style>

{{-- REPORT SUMMARY --}}
<div class="report-grid">

    <div class="report-card">
        <h3>Total Sales</h3>
        <h2>₱{{ number_format($totalSales, 2) }}</h2>
    </div>

    <div class="report-card">
        <h3>Total Transactions</h3>
        <h2>{{ number_format($totalTransactions) }}</h2>
    </div>

    <div class="report-card">
        <h3>Total Products</h3>
        <h2>{{ number_format($totalProducts) }}</h2>
    </div>

    <div class="report-card">
        <h3>Low Stock Products</h3>
        <h2>{{ number_format($lowStockProducts) }}</h2>
    </div>

    <div class="report-card">
        <h3>Inventory Value</h3>
        <h2>₱{{ number_format($inventoryValue, 2) }}</h2>
    </div>

</div>

{{-- REPORT NAVIGATION --}}
<div class="report-links">

    <a href="{{ route('reports.sales') }}">
        Sales Report
    </a>

    {{-- CORRECTED INVENTORY REPORT LINK --}}
    <a href="{{ route('reports.inventory') }}">
        Inventory Records
    </a>

    <a href="{{ route('stock-transactions.index') }}">
        Stock Movement
    </a>

    <a href="{{ route('reports.stock-movement') }}">
    Stock Movement Report
</a>

    <button onclick="window.print()" class="print-button">
        Print Reports
    </button>

</div>

{{-- RECENT SALES --}}
<div class="report-section">

    <h3>Recent Sales Transactions</h3>

    @if($recentSales->count() > 0)

        <table class="report-table">

            <thead>
                <tr>
                    <th>Invoice Number</th>
                    <th>Customer</th>
                    <th>Payment Method</th>
                    <th>Total Amount</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

                @foreach($recentSales as $sale)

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

                @endforeach

            </tbody>

        </table>

    @else

        <p class="empty-message">
            No sales transactions found.
        </p>

    @endif

</div>

{{-- LOW STOCK PRODUCTS --}}
<div class="report-section">

    <h3>Low Stock Products</h3>

    @if($lowStockItems->count() > 0)

        <table class="report-table">

            <thead>
                <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Available Stock</th>
                    <th>Minimum Stock</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @foreach($lowStockItems as $product)

                    <tr>
                        <td>{{ $product->product_code }}</td>

                        <td>{{ $product->product_name }}</td>

                        <td>{{ $product->stock_quantity }}</td>

                        <td>{{ $product->minimum_stock }}</td>

                        <td style="color:#dc2626;font-weight:bold;">
                            Low Stock
                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <p class="empty-message">
            No low-stock products found.
        </p>

    @endif

</div>

@endsection