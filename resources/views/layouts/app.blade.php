<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StockWise | @yield('title', 'Inventory Management')</title>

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

        .sidebar {
            position: fixed;
            width: 245px;
            height: 100vh;
            background: #1e3a5f;
            color: white;
            padding: 25px 18px;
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
        }

        .menu a {
            display: block;
            padding: 13px;
            margin-bottom: 6px;
            color: #dbeafe;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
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

        .main {
            margin-left: 245px;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .header h1 {
            font-size: 26px;
        }

        .header p {
            color: #64748b;
            margin-top: 7px;
            font-size: 14px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .form-control,
        .form-select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: white;
            outline: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3b82f6;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }

        .col-md-6 {
            width: 50%;
            padding: 10px;
        }

        .col-12 {
            width: 100%;
            padding: 10px;
        }

        .mb-3 {
            margin-bottom: 15px;
        }

        .mb-4 {
            margin-bottom: 25px;
        }

        .mt-3 {
            margin-top: 15px;
        }

        .d-flex {
            display: flex;
        }

        .justify-content-between {
            justify-content: space-between;
        }

        .align-items-center {
            align-items: center;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-primary {
            background: #1e3a5f;
            color: white;
        }

        .btn-primary:hover {
            background: #34577f;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .alert {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .text-muted {
            color: #64748b;
            font-size: 12px;
        }

        @media(max-width: 650px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .col-md-6 {
                width: 100%;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">STOCK<span>WISE</span></div>

        <div class="menu-title">Main Menu</div>

        <nav class="menu">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="#">Categories</a>
            <a href="#">Suppliers</a>

            <div class="menu-title">Inventory</div>
            <a href="#">Stock In</a>
            <a href="#">Stock Out</a>
            <a href="#">Stock History</a>

            <div class="menu-title">Management</div>
            <a href="#">Sales</a>
            <a href="#">Reports</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>

    </aside>

    <main class="main">

        <header class="header">
            <div>
                <h1>@yield('page-heading', 'StockWise')</h1>
                <p>@yield('page-description', 'Inventory Management System')</p>
            </div>

            <div class="admin">
                Administrator:
                {{ Auth::user()->name ?? 'Admin' }}
            </div>
        </header>

        @yield('content')

    </main>

</body>
</html>