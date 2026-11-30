<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockWise | Product Details</title>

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

        .menu a {
            display: block;
            padding: 13px;
            margin-bottom: 6px;
            color: #dbeafe;
            text-decoration: none;
            border-radius: 7px;
        }

        .menu a.active,
        .menu a:hover {
            background: #34577f;
        }

        .main {
            margin-left: 245px;
            padding: 30px;
        }

        .panel {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 900px;
            margin-top: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .item label {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .item p {
            font-size: 16px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .description {
            grid-column: span 2;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            margin-top: 25px;
        }

        .btn-back {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-edit {
            background: #1e3a5f;
            color: white;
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

            .details {
                grid-template-columns: 1fr;
            }

            .description {
                grid-column: span 1;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">STOCK<span>WISE</span></div>

    <nav class="menu">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('products.index') }}" class="active">Products</a>
    </nav>
</aside>

<main class="main">

    <h1>Product Details</h1>
    <p style="color:#64748b;margin-top:8px;">
        View complete motor parts information.
    </p>

    <div class="panel">

        <h2 style="margin-bottom:25px;">
            {{ $product->product_name }}
        </h2>

        <div class="details">

            <div class="item">
                <label>Product Code</label>
                <p>{{ $product->product_code }}</p>
            </div>

            <div class="item">
                <label>Product Name</label>
                <p>{{ $product->product_name }}</p>
            </div>

            <div class="item">
                <label>Category</label>
                <p>{{ $product->category?->category_name ?? 'Uncategorized' }}</p>
            </div>

            <div class="item">
                <label>Supplier</label>
                <p>{{ $product->supplier?->supplier_name ?? 'No Supplier' }}</p>
            </div>

            <div class="item">
                <label>Purchase Price</label>
                <p>₱{{ number_format($product->purchase_price, 2) }}</p>
            </div>

            <div class="item">
                <label>Selling Price</label>
                <p>₱{{ number_format($product->selling_price, 2) }}</p>
            </div>

            <div class="item">
                <label>Available Stock</label>
                <p>{{ $product->stock_quantity }}</p>
            </div>

            <div class="item">
                <label>Minimum Stock</label>
                <p>{{ $product->minimum_stock }}</p>
            </div>

            <div class="item description">
                <label>Description</label>
                <p>{{ $product->description ?: 'No description available.' }}</p>
            </div>

        </div>

        <a href="{{ route('products.index') }}" class="btn btn-back">
            Back
        </a>

        <a href="{{ route('products.edit', $product->id) }}"
           class="btn btn-edit">
            Edit Product
        </a>

    </div>

</main>

</body>
</html>