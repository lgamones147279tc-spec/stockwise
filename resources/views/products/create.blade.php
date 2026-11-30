<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StockWise | Add Product</title>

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
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 26px;
        }

        .header p {
            color: #64748b;
            margin-top: 7px;
            font-size: 14px;
        }

        .panel {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 1050px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .panel h3 {
            margin-bottom: 25px;
            font-size: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full {
            grid-column: span 2;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #3b82f6;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .required {
            color: #dc2626;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            padding: 12px 22px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-primary {
            background: #1e3a5f;
            color: white;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: span 1;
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
        <h1>Add New Product</h1>
        <p>Register a new motor part in your inventory.</p>
    </header>

    <div class="panel">

        <h3>Product Information</h3>

        @if($errors->any())
            <div class="alert">
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 10px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST">

            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Product Code <span class="required">*</span></label>
                    <input
                        type="text"
                        name="product_code"
                        value="{{ old('product_code') }}"
                        placeholder="Example: MP-001"
                        maxlength="50"
                        required
                    >
                    @error('product_code')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Product Name <span class="required">*</span></label>
                    <input
                        type="text"
                        name="product_name"
                        value="{{ old('product_name') }}"
                        placeholder="Enter product name"
                        required
                    >
                    @error('product_name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id">
                        <option value="">Select Category</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Supplier</label>
                    <select name="supplier_id">
                        <option value="">Select Supplier</option>

                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->supplier_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('supplier_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Description</label>
                    <textarea
                        name="description"
                        placeholder="Enter product description..."
                    >{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Purchase Price (₱) <span class="required">*</span></label>
                    <input
                        type="number"
                        name="purchase_price"
                        value="{{ old('purchase_price', '0.00') }}"
                        step="0.01"
                        min="0"
                        required
                    >
                    @error('purchase_price')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Selling Price (₱) <span class="required">*</span></label>
                    <input
                        type="number"
                        name="selling_price"
                        value="{{ old('selling_price', '0.00') }}"
                        step="0.01"
                        min="0"
                        required
                    >
                    @error('selling_price')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Initial Stock Quantity <span class="required">*</span></label>
                    <input
                        type="number"
                        name="stock_quantity"
                        value="{{ old('stock_quantity', 0) }}"
                        min="0"
                        required
                    >
                    @error('stock_quantity')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Minimum Stock Level <span class="required">*</span></label>
                    <input
                        type="number"
                        name="minimum_stock"
                        value="{{ old('minimum_stock', 5) }}"
                        min="0"
                        required
                    >
                    @error('minimum_stock')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-actions">

                <a href="{{ route('products.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Save Product
                </button>

            </div>

        </form>

    </div>

</main>

</body>
</html>