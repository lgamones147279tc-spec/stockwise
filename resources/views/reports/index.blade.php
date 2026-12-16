@extends('layouts.app')

@section('title', 'Reports')
@section('page-heading', 'Reports Dashboard')
@section('page-description', 'Sales and inventory performance overview.')

@section('content')

<style>
    .report-container {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    /* SUMMARY CARDS */
    .report-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .report-card {
        background: #fff;
        padding: 23px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        border-left: 4px solid #1e3a5f;
        box-sizing: border-box;
    }

    .report-card h3 {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin: 0 0 12px;
    }

    .report-card h2 {
        font-size: 25px;
        color: #1e3a5f;
        font-weight: 700;
        margin: 0;
        overflow-wrap: anywhere;
    }

    /* REPORT NAVIGATION */
    .report-links {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
    }

    .report-links a {
        display: inline-block;
        background: #1e3a5f;
        color: #fff;
        padding: 11px 17px;
        text-decoration: none;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
    }

    .report-links a:hover {
        background: #f59e0b;
        color: #1e293b;
    }

    .print-button {
        background: #f59e0b;
        color: #1e293b;
        padding: 11px 17px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
    }

    .print-button:hover {
        background: #d97706;
        color: #fff;
    }

    /* REPORT SECTIONS */
    .report-section {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    .report-section h3 {
        margin: 0 0 18px;
        color: #1e3a5f;
        font-size: 18px;
        font-weight: 700;
    }

    /* TABLE SCROLLBAR */
    .report-table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        border-radius: 8px;
    }

    .report-table-wrapper::-webkit-scrollbar {
        height: 9px;
    }

    .report-table-wrapper::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 10px;
    }

    .report-table-wrapper::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 10px;
    }

    .report-table-wrapper::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    .report-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 13px;
    }

    .report-table th,
    .report-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        overflow-wrap: anywhere;
    }

    .report-table th {
        background: #1e3a5f;
        color: #fff;
        font-weight: 600;
        white-space: nowrap;
    }

    .report-table tbody tr:hover {
        background: #f8fafc;
    }

    .report-table th:nth-child(1) { width: 22%; }
    .report-table th:nth-child(2) { width: 20%; }
    .report-table th:nth-child(3) { width: 18%; }
    .report-table th:nth-child(4) { width: 18%; }
    .report-table th:nth-child(5) { width: 22%; }

    /* LOW STOCK STATUS */
    .low-stock-badge {
        display: inline-block;
        background: #fee2e2;
        color: #b91c1c;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .empty-message {
        color: #64748b;
        padding: 25px 10px;
        text-align: center;
        font-size: 14px;
    }

    @media (max-width: 600px) {
        .report-section {
            padding: 15px;
        }

        .report-card {
            padding: 18px;
        }

        .report-card h2 {
            font-size: 22px;
        }
    }

    /* PRINT DESIGN */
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
            width: 100% !important;
        }

        body {
            background: #fff !important;
        }

        .report-container {
            width: 100% !important;
        }

        .report-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .report-card,
        .report-section {
            box-shadow: none;
            border: 1px solid #ddd;
            break-inside: avoid;
        }

        .report-table-wrapper {
            overflow: visible !important;
        }

        .report-table {
            min-width: 100% !important;
            font-size: 10px;
        }
    }
</style>

<div class="report-container">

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

    <a href="{{ route('reports.inventory') }}">
        Inventory Records
    </a>

    <a href="{{ route('stock-transactions.index') }}">
        Stock History
    </a>

    <button onclick="window.print()" class="print-button">
        Print Reports
    </button>

</div>

    {{-- RECENT SALES --}}
    <div class="report-section">

        <h3>Recent Sales Transactions</h3>

        @if($recentSales->count() > 0)

            <div class="report-table-wrapper">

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

            </div>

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

            <div class="report-table-wrapper">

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

                                <td>
                                    <span class="low-stock-badge">
                                        Low Stock
                                    </span>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <p class="empty-message">
                No low-stock products found.
            </p>

        @endif

    </div>

</div>

@endsection