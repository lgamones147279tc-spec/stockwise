<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon"
          type="image/png"
          href="{{ asset('images/stockwise-favicon.png') }}">

    <title>StockWise | @yield('title', 'Inventory Management')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #333;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 245px;
            height: 100vh;
            background: #1e3a5f;
            color: white;
            overflow-y: auto;
            z-index: 99999;
            padding-bottom: 20px;
        }

        .brand {
            padding: 25px 20px;
            font-size: 25px;
            font-weight: bold;
            color: #f59e0b;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .brand span {
            color: white;
        }

        .sidebar-menu {
            padding: 15px 0;
        }

        .menu-heading {
            padding: 15px 20px 8px;
            color: #aebed0;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #e5eaf0;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #294d76;
            color: #f59e0b;
            border-left: 4px solid #f59e0b;
            padding-left: 16px;
        }

        .sidebar .submenu a {
            padding-left: 38px;
            font-size: 13px;
        }

        .sidebar .submenu a:hover,
        .sidebar .submenu a.active {
            padding-left: 34px;
        }

        .main-content {
            margin-left: 245px;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .topbar h3 {
            color: #1e3a5f;
            font-size: 18px;
        }

        .user-info {
            font-size: 13px;
            color: #555;
        }

        .page-content {
            padding: 30px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: #1e3a5f;
            font-size: 25px;
            margin-bottom: 7px;
        }

        .page-header p {
            color: #777;
            font-size: 14px;
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            outline: none;
            font-size: 14px;
            background: white;
        }

        .form-control:focus {
            border-color: #1e3a5f;
            box-shadow: 0 0 0 2px rgba(30,58,95,0.1);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-primary {
            background: #1e3a5f;
            color: white;
        }

        .btn-primary:hover {
            background: #294d76;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #545b62;
        }

        .btn-warning {
            background: #f59e0b;
            color: #222;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-success {
            background: #198754;
            color: white;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }

        .alert-danger {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 13px 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        th {
            background: #f4f6f9;
            color: #1e3a5f;
            font-weight: bold;
        }

        tr:hover td {
            background: #fafafa;
        }

        .text-muted {
            color: #777;
        }

        .text-danger {
            color: #dc3545;
        }

        .text-success {
            color: #198754;
        }

        .logout-form {
            padding: 10px 20px;
        }

        .logout-btn {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 5px;
            background: #dc3545;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #bb2d3b;
        }

        /* LOGOUT CONFIRMATION MODAL */

        .logout-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1000000;
            background: rgba(0, 0, 0, 0.55);
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .logout-modal.show {
            display: flex;
        }

        .logout-modal-content {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 10px 35px rgba(0,0,0,0.2);
            animation: modalAppear 0.2s ease;
        }

        .logout-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #fff3e0;
            color: #f59e0b;
            font-size: 36px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-modal-content h2 {
            color: #1e3a5f;
            font-size: 21px;
            margin-bottom: 10px;
        }

        .logout-modal-content p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        .logout-modal-buttons {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .logout-modal-buttons button {
            flex: 1;
            padding: 11px 15px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .cancel-btn {
            background: #e2e8f0;
            color: #334155;
        }

        .cancel-btn:hover {
            background: #cbd5e1;
        }

        .confirm-logout-btn {
            background: #dc3545;
            color: white;
        }

        .confirm-logout-btn:hover {
            background: #bb2d3b;
        }

        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .pagination {
            display: flex;
            gap: 5px;
            list-style: none;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .pagination li a,
        .pagination li span {
            display: block;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #1e3a5f;
            font-size: 13px;
        }

        .pagination li.active span {
            background: #1e3a5f;
            color: white;
            border-color: #1e3a5f;
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                padding: 0 15px;
            }

            .page-content {
                padding: 18px;
            }

            .logout-modal-buttons {
                flex-direction: column-reverse;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    @php
        $currentUser = Auth::user();
        $isAdmin = $currentUser && $currentUser->role === 'admin';
    @endphp

    <aside class="sidebar">

        <div class="brand">
            Stock<span>Wise</span>
        </div>

        <nav class="sidebar-menu">

            <div class="menu-heading">Main Menu</div>

            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('products.index') }}"
               class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                Products
            </a>

            @if($isAdmin)

                <div class="menu-heading">Master Data</div>

                <a href="{{ route('categories.index') }}"
                   class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    Categories
                </a>

                <a href="{{ route('suppliers.index') }}"
                   class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                    Suppliers
                </a>

            @endif

            <div class="menu-heading">Inventory</div>

            <div class="submenu">

                <a href="{{ route('stock-transactions.create') }}"
                   class="{{ request()->routeIs('stock-transactions.create') ? 'active' : '' }}">
                    Stock In / Out
                </a>

                <a href="{{ route('stock-transactions.index') }}"
                   class="{{ request()->routeIs('stock-transactions.index') ? 'active' : '' }}">
                    Stock History
                </a>

                <a href="{{ route('stock-transactions.low-stock') }}"
                   class="{{ request()->routeIs('stock-transactions.low-stock') ? 'active' : '' }}">
                    Low Stock
                </a>

            </div>

            <div class="menu-heading">Management</div>

            <a href="{{ route('sales.index') }}"
               class="{{ request()->routeIs('sales.*') ? 'active' : '' }}">
                Sales
            </a>

            <a href="{{ route('reports.index') }}"
               class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                Reports
            </a>

            @if($isAdmin)

                <a href="{{ route('users.index') }}"
                   class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    User Management
                </a>

            @endif

        </nav>

        <!-- Logout Button -->
        <form id="logout-form"
              action="{{ route('logout') }}"
              method="POST"
              class="logout-form">
            @csrf

            <button type="button"
                    class="logout-btn"
                    onclick="openLogoutModal()">
                Logout
            </button>
        </form>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <h3>@yield('page-heading', 'Dashboard')</h3>

            <div class="user-info">
                {{ $currentUser->name ?? 'User' }}
                ({{ ucfirst($currentUser->role ?? 'staff') }})
            </div>
        </header>

        <section class="page-content">

            @hasSection('page-heading')
                <div class="page-header">
                    <h1>@yield('page-heading')</h1>
                    <p>@yield('page-description')</p>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </section>

    </main>

    <!-- LOGOUT CONFIRMATION MODAL -->
    <div id="logoutModal"
         class="logout-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="logoutModalTitle">

        <div class="logout-modal-content">

            <div class="logout-icon">!</div>

            <h2 id="logoutModalTitle">Confirm Logout</h2>

            <p>
                Are you sure you want to log out of your StockWise account?
            </p>

            <div class="logout-modal-buttons">

                <button type="button"
                        class="cancel-btn"
                        onclick="closeLogoutModal()">
                    Cancel
                </button>

                <button type="button"
                        class="confirm-logout-btn"
                        onclick="confirmLogout()">
                    Yes, Log Out
                </button>

            </div>

        </div>
    </div>

    <script>
        function openLogoutModal() {
            document.getElementById('logoutModal').classList.add('show');
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.remove('show');
        }

        function confirmLogout() {
            document.getElementById('logout-form').submit();
        }

        // Close modal when clicking outside the popup
        document.getElementById('logoutModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeLogoutModal();
            }
        });

        // Close modal when pressing Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeLogoutModal();
            }
        });
    </script>

    @stack('scripts')

</body>
</html>