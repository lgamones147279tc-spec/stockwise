@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')
@section('page-description', 'Welcome to your StockWise inventory management system.')

@section('content')

<style>
    .dashboard-container {
        width: 100%;
    }

    /* SUMMARY CARDS */
    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 22px;
    }

    .dashboard-card {
        background: #ffffff;
        padding: 23px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border-left: 5px solid #1e3a5f;
        min-width: 0;
    }

    /* STOCKWISE BRAND COLORS */
    .dashboard-card.blue {
        border-left-color: #1e3a5f;
    }

    .dashboard-card.purple {
        border-left-color: #f59e0b;
    }

    .dashboard-card.green {
        border-left-color: #1e3a5f;
    }

    .dashboard-card.orange {
        border-left-color: #f59e0b;
    }

    .card-label {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 14px;
    }

    .card-value {
        color: #1e293b;
        font-size: 27px;
        font-weight: bold;
        overflow-wrap: anywhere;
    }

    .card-description {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 9px;
    }

    /* FINANCIAL CARDS */
    .financial-cards {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    /* QUICK ACTIONS */
    .quick-actions {
        background: #ffffff;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        margin-bottom: 25px;
    }

    .quick-actions h3 {
        color: #1e293b;
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 18px;
    }

    .quick-action-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .quick-action-link {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        text-decoration: none;
        transition: .2s ease;
        min-width: 0;
    }

    .quick-action-link:hover {
        border-color: #1e3a5f;
        background: #f8fafc;
        transform: translateY(-2px);
    }

    .quick-action-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #e8f0ff;
        color: #1e3a5f;
        border-radius: 9px;
        font-size: 20px;
    }

    .quick-action-text strong {
        display: block;
        color: #1e3a5f;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .quick-action-text span {
        color: #94a3b8;
        font-size: 12px;
    }

    /* CONTENT PANELS */
    .dashboard-panels {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .dashboard-panel {
        background: #ffffff;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        min-width: 0;
        overflow: hidden;
    }

    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .panel-header h3 {
        color: #1e293b;
        font-size: 18px;
        font-weight: bold;
    }

    .panel-link {
        color: #1e3a5f;
        font-size: 13px;
        text-decoration: none;
        font-weight: bold;
        white-space: nowrap;
    }

    .panel-link:hover {
        color: #f59e0b;
    }

    /* TABLE */
    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 350px;
    }

    .dashboard-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: bold;
        text-align: left;
        padding: 14px 12px;
        border-bottom: 1px solid #e2e8f0;
    }

    .dashboard-table td {
        color: #334155;
        font-size: 13px;
        padding: 15px 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .dashboard-table tr:last-child td {
        border-bottom: none;
    }

    .dashboard-table tbody tr:hover {
        background: #f8fafc;
    }

    /* STOCK STATUS */
    .low-stock-badge {
        display: inline-block;
        background: #fee2e2;
        color: #b91c1c;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .normal-badge {
        display: inline-block;
        background: #dcfce7;
        color: #15803d;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .empty-message {
        text-align: center;
        padding: 25px !important;
        color: #94a3b8 !important;
    }

    /* RESPONSIVE */
    @media (max-width: 1100px) {
        .dashboard-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-panels {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .dashboard-cards {
            grid-template-columns: 1fr;
        }

        .financial-cards {
            grid-template-columns: 1fr;
        }

        .quick-action-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-card {
            padding: 20px;
        }

        .dashboard-panel {
            padding: 18px;
        }

        .quick-actions {
            padding: 18px;
        }

        .card-value {
            font-size: 24px;
        }
    }
</style>

<div class="dashboard-container">

    {{-- INVENTORY SUMMARY --}}
    <section class="dashboard-cards">

        <div class="dashboard-card blue">
            <p class="card-label">Total Products</p>
            <h2 class="card-value">
                {{ number_format($totalProducts) }}
            </h2>
            <p class="card-description">
                Products registered in inventory
            </p>
        </div>

        <div class="dashboard-card purple">
            <p class="card-label">Total Categories</p>
            <h2 class="card-value">
                {{ number_format($totalCategories) }}
            </h2>
            <p class="card-description">
                Available product categories
            </p>
        </div>

        <div class="dashboard-card green">
            <p class="card-label">Total Suppliers</p>
            <h2 class="card-value">
                {{ number_format($totalSuppliers) }}
            </h2>
            <p class="card-description">
                Registered suppliers
            </p>
        </div>

        <div class="dashboard-card orange">
            <p class="card-label">Total Sales</p>
            <h2 class="card-value">
                {{ number_format($totalSales) }}
            </h2>
            <p class="card-description">
                Recorded sales transactions
            </p>
        </div>

    </section>


    {{-- FINANCIAL SUMMARY --}}
    <section class="financial-cards">

        <div class="dashboard-card green">
            <p class="card-label">Total Sales Revenue</p>
            <h2 class="card-value">
                ₱{{ number_format($salesAmount, 2) }}
            </h2>
            <p class="card-description">
                Total recorded sales amount
            </p>
        </div>

        <div class="dashboard-card blue">
            <p class="card-label">Inventory Value (Cost)</p>
            <h2 class="card-value">
                ₱{{ number_format($inventoryValue, 2) }}
            </h2>
            <p class="card-description">
                Current inventory value based on purchase prices
            </p>
        </div>

    </section>


    {{-- QUICK ACTIONS --}}
    <section class="quick-actions">

        <h3>Quick Actions</h3>

        <div class="quick-action-grid">

            {{-- REPORTS --}}
            <a href="{{ route('reports.index') }}" class="quick-action-link">
                <div class="quick-action-icon">
                    📊
                </div>

                <div class="quick-action-text">
                    <strong>View Reports</strong>
                    <span>Check inventory and sales reports</span>
                </div>
            </a>

            {{-- PRODUCTS --}}
            <a href="{{ route('products.index') }}" class="quick-action-link">
                <div class="quick-action-icon">
                    📦
                </div>

                <div class="quick-action-text">
                    <strong>View Products</strong>
                    <span>Manage your inventory products</span>
                </div>
            </a>

            {{-- SALES --}}
            <a href="{{ route('sales.index') }}" class="quick-action-link">
                <div class="quick-action-icon">
                    🧾
                </div>

                <div class="quick-action-text">
                    <strong>View Sales</strong>
                    <span>Review recorded sales transactions</span>
                </div>
            </a>

        </div>

    </section>


    {{-- LOW STOCK AND RECENT SALES --}}
    <section class="dashboard-panels">

        {{-- LOW STOCK ALERTS --}}
        <div class="dashboard-panel">

            <div class="panel-header">
                <h3>Low Stock Alerts</h3>

                <a href="{{ route('stock-transactions.low-stock') }}"
                   class="panel-link">
                    View All
                </a>
            </div>

            <div class="table-wrapper">

                <table class="dashboard-table">

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Available Stock</th>
                            <th>Minimum</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($lowStockProducts as $product)

                            <tr>
                                <td>
                                    <strong>
                                        {{ $product->product_name }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="low-stock-badge">
                                        {{ $product->stock_quantity }}
                                    </span>
                                </td>

                                <td>
                                    {{ $product->minimum_stock }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="empty-message">
                                    No low stock products found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- RECENT SALES --}}
        <div class="dashboard-panel">

            <div class="panel-header">
                <h3>Recent Sales</h3>

                <a href="{{ route('sales.index') }}"
                   class="panel-link">
                    View All
                </a>
            </div>

            <div class="table-wrapper">

                <table class="dashboard-table">

                    <thead>
                        <tr>
                            <th>Invoice Number</th>
                            <th>Customer</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentSales as $sale)

                            <tr>
                                <td>
                                    <strong>
                                        {{ $sale->invoice_number }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $sale->customer_name ?? 'Walk-in Customer' }}
                                </td>

                                <td>
                                    <strong>
                                        ₱{{ number_format($sale->total_amount, 2) }}
                                    </strong>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="empty-message">
                                    No sales recorded yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>


    {{-- FOOTER --}}
    <div style="text-align:center; color:#94a3b8; font-size:12px; padding:25px 0 10px;">
        © {{ date('Y') }} StockWise Inventory System. All rights reserved.
    </div>

</div>

@endsection