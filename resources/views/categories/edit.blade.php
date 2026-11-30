<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockWise | Edit Category</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }
        body { background:#f1f5f9; color:#1e293b; }
        .sidebar { position:fixed; width:245px; height:100vh; background:#1e3a5f; color:white; padding:25px 18px; }
        .brand { font-size:25px; font-weight:bold; margin-bottom:45px; padding-left:10px; }
        .brand span { color:#f59e0b; }
        .menu a { display:block; padding:13px; margin-bottom:6px; color:#dbeafe; text-decoration:none; border-radius:7px; }
        .menu a:hover,.menu a.active { background:#34577f; }
        .main { margin-left:245px; padding:30px; }
        .panel { background:white; padding:30px; border-radius:10px; max-width:750px; margin-top:25px; box-shadow:0 2px 8px rgba(0,0,0,.05); }
        label { display:block; margin:20px 0 8px; font-weight:bold; font-size:14px; }
        input,textarea { width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:6px; font-size:14px; }
        textarea { height:120px; resize:vertical; }
        .btn { display:inline-block; padding:12px 20px; border:0; border-radius:6px; text-decoration:none; cursor:pointer; margin-top:22px; }
        .save { background:#1e3a5f; color:white; }
        .back { background:#e2e8f0; color:#334155; }
        .error { color:#dc2626; font-size:13px; margin-top:6px; }
        @media(max-width:650px) { .sidebar { position:static; width:100%; height:auto; } .main { margin-left:0; padding:18px; } }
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
    <h1>Edit Category</h1>
    <p style="color:#64748b;margin-top:8px;">Update your category information.</p>

    <div class="panel">
        <h2>Category Information</h2>

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Category Name</label>
            <input type="text" name="category_name"
                   value="{{ old('category_name', $category->category_name) }}"
                   required maxlength="100">
            @error('category_name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Description</label>
            <textarea name="description">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn save">Update Category</button>
            <a href="{{ route('categories.index') }}" class="btn back">Cancel</a>
        </form>
    </div>
</main>

</body>
</html>