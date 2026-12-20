@extends('layouts.app')

@section('title', 'Reports')
@section('page-heading', 'Reports Dashboard')
@section('page-description', 'Sales and inventory performance overview.')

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
    .reports-page {
        width: 100%;
        padding: 5px 0;
        color: #1e293b;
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
        padding: 22px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
        border-left: 4px solid #1e3a5f;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .report-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 14px rgba(0,0,0,.08);
    }

    .report-card h3 {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .report-card h2 {
        font-size: 24px;
        font-weight: 700;
        color: #1e3a5f;
        overflow-wrap: anywhere;
    }

    .report-card.sales { border-left-color: #f59e0b; }
    .report-card.transactions { border-left-color: #3b82f6; }
    .report-card.products { border-left-color: #10b981; }
    .report-card.low-stock { border-left-color: #dc2626; }
    .report-card.inventory { border-left-color: #8b5cf6; }

    /* PRODUCT TYPE COMPARISON */
    .type-section {
        background: #fff;
        padding: 22px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
        margin-bottom: 25px;
    }

    .type-section h3 {
        color: #1e3a5f;
        font-size: 17px;
        margin-bottom: 20px;
    }

    .type-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
    }

    .type-card {
        padding: 20px;
        border-radius: 8px;
        background: #f8fafc;
        border-top: 4px solid #16a34a;
    }

    .type-card.replacement {
        border-top-color: #2563eb;
    }

    .type-card h4 {
        color: #1e3a5f;
        font-size: 15px;
        margin-bottom: 12px;
    }

    .type-revenue {
        color: #1e3a5f;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .type-card p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .comparison-row {
        margin-top: 20px;
    }

    .comparison-label {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 8px;
        color: #475569;
        font-size: 13px;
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

    .genuine-bar { background: #16a34a; }
    .replacement-bar { background: #2563eb; }

    /* REPORT NAVIGATION */
    .report-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 25px;
    }

    .report-toolbar h3 {
        font-size: 17px;
        color: #1e3a5f;
        margin: 0;
    }

    .report-links {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .report-btn {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .report-btn.primary {
        background: #1e3a5f;
        color: white;
    }

    .report-btn.primary:hover { background: #294d76; }

    .report-btn.secondary {
        background: #e2e8f0;
        color: #334155;
    }

    .report-btn.secondary:hover { background: #cbd5e1; }

    .report-btn.print {
        background: #f59e0b;
        color: #1e293b;
    }

    .report-btn.print:hover { background: #d97706; }

    /* REPORT SECTIONS */
    .report-section {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
        margin-bottom: 25px;
        overflow: hidden;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 20px 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .section-header h3 {
        color: #1e3a5f;
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .section-count {
        background: #e0f2fe;
        color: #075985;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    /* TABLE */
    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .report-table th,
    .report-table td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .report-table th {
        background: #f1f4f9;
        color: #475569;
        font-weight: 700;
        white-space: nowrap;
    }

    .report-table tbody tr:hover { background: #f8fafc; }
    .report-table tbody tr:last-child td { border-bottom: none; }

    /* LONG TEXT SCROLL */
    .scroll-cell {
        max-width: 180px;
        overflow-x: auto;
        white-space: nowrap;
        padding-bottom: 5px;
    }

    .scroll-cell::-webkit-scrollbar { height: 4px; }

    .scroll-cell::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    /* STATUS */
    .status-badge {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-low { background: #fee2e2; color: #b91c1c; }
    .status-out { background: #ffedd5; color: #c2410c; }
    .status-normal { background: #dcfce7; color: #15803d; }

    .amount {
        color: #1e3a5f;
        font-weight: 700;
        white-space: nowrap;
    }

    /* EMPTY STATE */
    .empty-message {
        text-align: center;
        padding: 35px 20px;
        color: #64748b;
        font-size: 13px;
    }

    /* RESPONSIVE */
    @media (max-width: 650px) {
        .report-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .report-card { padding: 16px; }
        .report-card h2 { font-size: 19px; }

        .report-toolbar { align-items: flex-start; }
        .report-links { width: 100%; }

        .report-btn {
            padding: 9px 12px;
            font-size: 12px;
        }

        .section-header { padding: 16px; }
    }

    @media (max-width: 380px) {
        .report-grid { grid-template-columns: 1fr; }
    }

    /* PRINT */
    @media print {
        .sidebar,
        .header,
        .report-toolbar,
        .no-print {
            display: none !important;
        }

        .main {
            margin: 0 !important;
            padding: 0 !important;
        }

        .reports-page { padding: 0; }
        body { background: white !important; }

        .report-card,
        .report-section,
        .type-section {
            box-shadow: none !important;
            border: 1px solid #ddd;
            break-inside: avoid;
        }

        .report-grid,
        .type-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .table-wrapper { overflow: visible; }

        .report-table {
            min-width: 100%;
            font-size: 10px;
        }

        .report-table th,
        .report-table td {
            padding: 8px;
        }

        .scroll-cell {
            overflow: visible;
            white-space: normal;
        }
    }
</style>

<div class="reports-page">

    {{-- REPORT SUMMARY --}}
    <div class="report-grid">

        <div class="report-card sales">
            <h3>Total Sales</h3>
            <h2>₱{{ number_format($totalSales, 2) }}</h2>
        </div>

        <div class="report-card transactions">
            <h3>Total Transactions</h3>
            <h2>{{ number_format($totalTransactions) }}</h2>
        </div>

        <div class="report-card products">
            <h3>Total Products</h3>
            <h2>{{ number_format($totalProducts) }}</h2>
        </div>

        <div class="report-card low-stock">
            <h3>Low Stock Products</h3>
            <h2>{{ number_format($lowStockProducts) }}</h2>
        </div>

        <div class="report-card inventory">
            <h3>Inventory Value</h3>
            <h2>₱{{ number_format($inventoryValue, 2) }}</h2>
        </div>

    </div>

    {{-- GENUINE VS REPLACEMENT COMPARISON --}}
    <div class="type-section">

        <h3>Genuine vs. Replacement Sales Overview</h3>

        <div class="type-grid">

            <div class="type-card">
                <h4>Genuine Parts</h4>

                <div class="type-revenue">
                    ₱{{ number_format($genuineRevenue, 2) }}
                </div>

                <p>{{ number_format($genuineQuantity) }} items sold</p>
            </div>

            <div class="type-card replacement">
                <h4>Replacement Parts</h4>

                <div class="type-revenue">
                    ₱{{ number_format($replacementRevenue, 2) }}
                </div>

                <p>{{ number_format($replacementQuantity) }} items sold</p>
            </div>

        </div>

        {{-- REVENUE COMPARISON BARS --}}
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

    {{-- REPORT NAVIGATION --}}
    <div class="report-toolbar">

        <h3>Report Management</h3>

        <div class="report-links">

            <a href="{{ route('reports.sales') }}"
               class="report-btn primary">
                Sales Report
            </a>

            <a href="{{ route('reports.inventory') }}"
               class="report-btn primary">
                Inventory Records
            </a>

            <a href="{{ route('reports.stock-movement') }}"
               class="report-btn primary">
                Stock Movement
            </a>

            <button onclick="window.print()"
                    class="report-btn print">
                Print Reports
            </button>

        </div>

    </div>

    {{-- RECENT SALES --}}
    <div class="report-section">

        <div class="section-header">

            <h3>Recent Sales Transactions</h3>

            <span class="section-count">
                {{ $recentSales->count() }} Records
            </span>

        </div>

        @if($recentSales->count() > 0)

            <div class="table-wrapper">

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

                                <td>
                                    <div class="scroll-cell">
                                        {{ $sale->invoice_number }}
                                    </div>
                                </td>

                                <td>
                                    <div class="scroll-cell">
                                        {{ $sale->customer_name ?? 'Walk-in Customer' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $sale->payment_method ?? 'N/A' }}
                                </td>

                                <td class="amount">
                                    ₱{{ number_format($sale->total_amount ?? 0, 2) }}
                                </td>

                                <td style="white-space: nowrap;">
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

            <div class="empty-message">
                No sales transactions found.
            </div>

        @endif

    </div>

    {{-- LOW STOCK PRODUCTS --}}
    <div class="report-section">

        <div class="section-header">

            <h3>Low Stock Products</h3>

            <span class="section-count">
                {{ $lowStockItems->count() }} Products
            </span>

        </div>

        @if($lowStockItems->count() > 0)

            <div class="table-wrapper">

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

                                <td>
                                    <div class="scroll-cell">
                                        {{ $product->product_code }}
                                    </div>
                                </td>

                                <td>
                                    <div class="scroll-cell">
                                        {{ $product->product_name }}
                                    </div>
                                </td>

                                <td>
                                    <strong>{{ $product->stock_quantity }}</strong>
                                </td>

                                <td>
                                    {{ $product->minimum_stock }}
                                </td>

                                <td>

                                    @if($product->stock_quantity <= 0)

                                        <span class="status-badge status-out">
                                            Out of Stock
                                        </span>

                                    @else

                                        <span class="status-badge status-low">
                                            Low Stock
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty-message">
                No low-stock products found.
            </div>

        @endif

    </div>

</div>

@endsection