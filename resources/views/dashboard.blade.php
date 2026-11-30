<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StockWise | Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 245px;
            height: 100vh;
            background: #1e3a5f;
            color: white;
            padding: 25px 18px;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 45px;
            padding-left: 10px;
        }

        .brand span {
            color: #f59e0b;
        }

        .menu-title {
            color: #a8b8cc;
            font-size: 11px;
            margin: 20px 10px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px;
            margin-bottom: 6px;
            color: #dbeafe;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.2s;
            cursor: pointer;
        }

        .menu a.active,
        .menu a:hover {
            background: #34577f;
            color: white;
        }

        .logout {
            width: 100%;
            background: #f59e0b;
            color: #1e293b;
            padding: 12px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 25px;
        }

        .logout:hover {
            background: #d97706;
            color: white;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 245px;
            padding: 30px;
            min-height: 100vh;
        }

        /* HEADER */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 26px;
        }

        .topbar p {
            color: #64748b;
            margin-top: 7px;
            font-size: 14px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        /* STATISTICS CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .card p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .card h2 {
            font-size: 27px;
            overflow-wrap: anywhere;
        }

        .blue {
            border-left: 4px solid #3b82f6;
        }

        .purple {
            border-left: 4px solid #8b5cf6;
        }

        .green {
            border-left: 4px solid #10b981;
        }

        .orange {
            border-left: 4px solid #f59e0b;
        }

        /* DASHBOARD TABLES */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            padding: 23px;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow-x: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .panel h3 {
            margin-bottom: 20px;
            font-size: 17px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 300px;
        }

        th, td {
            text-align: left;
            padding: 13px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        th {
            color: #64748b;
            font-size: 12px;
            background: #f8fafc;
        }

        .badge {
            background: #fee2e2;
            color: #b91c1c;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
        }

        .empty {
            color: #94a3b8;
            text-align: center;
            padding: 20px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            padding: 20px 0;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .brand {
                margin-bottom: 15px;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            STOCK<span>WISE</span>
        </div>

        <div class="menu-title">Main Menu</div>

        <nav class="menu">

            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <!-- Products -->
            <a href="{{ route('products.index') }}"
               class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                Products
            </a>

            <!-- Categories -->
            <a href="{{ route('categories.index') }}"
               class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                Categories
            </a>

            <!-- Suppliers -->
            <a href="{{ route('suppliers.index') }}"
               class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                Suppliers
            </a>

            <div class="menu-title">Inventory</div>

            <a href="#" title="Coming soon">Stock In</a>
            <a href="#" title="Coming soon">Stock Out</a>
            <a href="#" title="Coming soon">Stock History</a>

            <div class="menu-title">Management</div>

            <a href="#" title="Coming soon">Sales</a>
            <a href="#" title="Coming soon">Reports</a>

        </nav>

        <!-- LOGOUT -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button class="logout" type="submit">
                Logout
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOP BAR -->
        <header class="topbar">

            <div>
                <h1>Dashboard</h1>
                <p>Welcome to your StockWise inventory system.</p>
            </div>

            <div class="admin">
                {{ ucfirst(Auth::user()->role) }}:
                {{ Auth::user()->name }}
            </div>

        </header>

        <!-- STATISTICS CARDS -->
        <section class="cards">

            <div class="card blue">
                <p>Total Products</p>
                <h2>{{ number_format($totalProducts) }}</h2>
            </div>

            <div class="card purple">
                <p>Total Categories</p>
                <h2>{{ number_format($totalCategories) }}</h2>
            </div>

            <div class="card green">
                <p>Total Suppliers</p>
                <h2>{{ number_format($totalSuppliers) }}</h2>
            </div>

            <div class="card orange">
                <p>Total Sales</p>
                <h2>{{ number_format($totalSales) }}</h2>
            </div>

        </section>

        <!-- FINANCIAL CARDS -->
        <section class="cards">

            <div class="card green">
                <p>Total Sales Revenue</p>
                <h2>
                    ₱{{ number_format($salesAmount, 2) }}
                </h2>
            </div>

            <div class="card blue">
                <p>Inventory Value (Cost)</p>
                <h2>
                    ₱{{ number_format($inventoryValue, 2) }}
                </h2>
            </div>

        </section>

        <!-- DASHBOARD TABLES -->
        <section class="content-grid">

            <!-- LOW STOCK -->
            <div class="panel">

                <h3>Low Stock Alerts</h3>

                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Stock</th>
                            <th>Minimum</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($lowStockProducts as $product)

                            <tr>
                                <td>
                                    {{ $product->product_name }}
                                </td>

                                <td>
                                    <span class="badge">
                                        {{ $product->stock_quantity }}
                                    </span>
                                </td>

                                <td>
                                    {{ $product->minimum_stock }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="empty">
                                    No low stock products found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            <!-- RECENT SALES -->
            <div class="panel">

                <h3>Recent Sales</h3>

                <table>
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentSales as $sale)

                            <tr>
                                <td>
                                    {{ $sale->invoice_number }}
                                </td>

                                <td>
                                    {{ $sale->customer_name ?? 'Walk-in' }}
                                </td>

                                <td>
                                    ₱{{ number_format($sale->total_amount, 2) }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="empty">
                                    No sales recorded yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="footer">
            © {{ date('Y') }} StockWise Inventory System.
            All rights reserved.
        </footer>

    </main>

</body>
</html>