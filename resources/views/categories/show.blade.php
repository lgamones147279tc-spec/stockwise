<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockWise | Category Details</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }
        body { background:#f1f5f9; color:#1e293b; }
        .sidebar { position:fixed; width:245px; height:100vh; background:#1e3a5f; color:white; padding:25px 18px; }
        .brand { font-size:25px; font-weight:bold; margin-bottom:45px; padding-left:10px; }
        .brand span { color:#f59e0b; }
        .menu a { display:block; padding:13px; margin-bottom:6px; color:#dbeafe; text-decoration:none; border-radius:7px; }
        .menu a:hover,.menu a.active { background:#34577f; }
        .main { margin-left:245px; padding:30px; }
        .panel { background:white; padding:30px; border-radius:10px; margin-top:25px; box-shadow:0 2px 8px rgba(0,0,0,.05); }
        .info { margin-top:22px; }
        .info label { color:#64748b; font-size:13px; display:block; margin-bottom:7px; }
        .info p { font-weight:bold; overflow-wrap:anywhere; }
        .btn { display:inline-block; padding:11px 18px; border-radius:6px; text-decoration:none; margin-top:25px; }
        .back { background:#e2e8f0; color:#334155; }
        .edit { background:#1e3a5f; color:white; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th,td { padding:13px; text-align:left; border-bottom:1px solid #e2e8f0; }
        th { background:#f8fafc; }
        @media(max-width:650px) { .sidebar { position:static; width:100%; height:auto; } .main { margin-left:0; padding:18px; } .panel { overflow-x:auto; } table { min-width:500px; } }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">STOCK<span>WISE</span></div>
    <nav class="menu">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('products.index') }}">Products</a>
        <a href="{{ route('categories.index') }}" class="active">Categories</a>
    </nav>
</aside>

<main class="main">
    <h1>Category Details</h1>
    <p style="color:#64748b;margin-top:8px;">View category information and associated products.</p>

    <div class="panel">
        <h2>{{ $category->category_name }}</h2>

        <div class="info">
            <label>Category ID</label>
            <p>{{ $category->id }}</p>
        </div>

        <div class="info">
            <label>Category Name</label>
            <p>{{ $category->category_name }}</p>
        </div>

        <div class="info">
            <label>Description</label>
            <p>{{ $category->description ?: 'No description available.' }}</p>
        </div>

        <div class="info">
            <label>Date Created</label>
            <p>{{ $category->created_at?->format('F d, Y') ?? 'N/A' }}</p>
        </div>

        <a href="{{ route('categories.index') }}" class="btn back">Back</a>
        <a href="{{ route('categories.edit', $category->id) }}" class="btn edit">Edit Category</a>
    </div>

    <div class="panel">
        <h2>Products Under This Category</h2>

        <table>
            <thead>
                <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Selling Price</th>
                    <th>Stock Quantity</th>
                </tr>
            </thead>
            <tbody>
                @forelse($category->products as $product)
                    <tr>
                        <td>{{ $product->product_code }}</td>
                        <td>{{ $product->product_name }}</td>
                        <td>₱{{ number_format($product->selling_price, 2) }}</td>
                        <td>{{ $product->stock_quantity }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">No products assigned to this category.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>

</body>
</html>