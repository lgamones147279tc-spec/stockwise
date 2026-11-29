<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockWise | Products</title>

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

        .brand span { color: #f59e0b; }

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

        .header h1 { font-size: 26px; }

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

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        input, select {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: white;
            outline: none;
            min-width: 170px;
        }

        input:focus, select:focus {
            border-color: #3b82f6;
        }

        button, .btn {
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

        .btn-primary:hover { background: #34577f; }

        .btn-search {
            background: #2563eb;
            color: white;
        }

        .btn-reset {
            background: #e2e8f0;
            color: #334155;
        }

        .panel {
            background: white;
            padding: 23px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
            overflow-x: auto;
        }

        .panel h3 {
            margin-bottom: 20px;
            font-size: 17px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            text-align: left;
            padding: 14px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        th {
            color: #64748b;
            font-size: 12px;
            background: #f8fafc;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .in-stock {
            background: #dcfce7;
            color: #15803d;
        }

        .low-stock {
            background: #fef3c7;
            color: #b45309;
        }

        .out-stock {
            background: #fee2e2;
            color: #b91c1c;
        }

        .actions {
            display: flex;
            gap: 6px;
        }

        .edit {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .alert {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .pagination {
            margin-top: 20px;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 30px;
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
        <a href="{{ route('products.index') }}" class="active">Products</a>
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
            <h1>Products</h1>
            <p>Manage your motor parts inventory.</p>
        </div>

        <div class="admin">
            Administrator: {{ Auth::user()->name }}
        </div>
    </header>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            Please check your submitted information.
        </div>
    @endif

    <div class="toolbar">

        <form action="{{ route('products.index') }}" method="GET"
              class="filters">

            <input
                type="text"
                name="search"
                placeholder="Search product or code..."
                value="{{ $search }}"
            >

            <select name="category">
                <option value="">All Categories</option>

                @foreach($categories as $item)
                    <option value="{{ $item->id }}"
                        {{ (string)$category === (string)$item->id ? 'selected' : '' }}>
                        {{ $item->category_name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-search">Search</button>

            <a href="{{ route('products.index') }}" class="btn btn-reset">
                Reset
            </a>

        </form>

        <a href="{{ route('products.create') }}"
           class="btn btn-primary">
            + Add Product
        </a>

    </div>

    <div class="panel">

        <h3>Product Inventory</h3>

        <table>
            <thead>
                <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th>Purchase Price</th>
                    <th>Selling Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr>
                        <td>{{ $product->product_code }}</td>

                        <td>{{ $product->product_name }}</td>

                        <td>
                            {{ $product->category?->category_name ?? 'Uncategorized' }}
                        </td>

                        <td>
                            {{ $product->supplier?->supplier_name ?? 'No Supplier' }}
                        </td>

                        <td>₱{{ number_format($product->purchase_price, 2) }}</td>

                        <td>₱{{ number_format($product->selling_price, 2) }}</td>

                        <td>{{ $product->stock_quantity }}</td>

                        <td>
                            @if($product->stock_quantity <= 0)
                                <span class="status out-stock">Out of Stock</span>
                            @elseif($product->stock_quantity <= $product->minimum_stock)
                                <span class="status low-stock">Low Stock</span>
                            @else
                                <span class="status in-stock">In Stock</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="btn edit">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this product?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="empty">
                            No products found. Click Add Product to register your first motor part.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

        <div class="pagination">
            {{ $products->links() }}
        </div>

    </div>

</main>

</body>
</html>