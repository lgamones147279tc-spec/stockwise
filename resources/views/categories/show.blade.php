@extends('layouts.app')

@section('title', 'Category Details')
@section('page-heading', 'Category Details')
@section('page-description', 'View category information and associated products.')

@section('content')

<style>
    .category-panel {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
        margin-bottom: 25px;
    }

    .category-panel h2 {
        color: #1e3a5f;
        font-size: 20px;
        margin-bottom: 20px;
    }

    .category-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .info-item label {
        display: block;
        color: #64748b;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .info-item p {
        color: #1e293b;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .category-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .category-btn {
        display: inline-block;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        border: none;
    }

    .btn-back {
        background: #e2e8f0;
        color: #334155;
    }

    .btn-edit {
        background: #1e3a5f;
        color: white;
    }

    .btn-edit:hover {
        background: #34577f;
    }

    .btn-back:hover {
        background: #cbd5e1;
    }

    .products-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .products-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .products-table th,
    .products-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        font-size: 14px;
    }

    .products-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
    }

    .products-table td {
        color: #334155;
    }

    .stock-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #dcfce7;
        color: #166534;
        font-size: 12px;
        font-weight: 600;
    }

    .empty-message {
        text-align: center !important;
        color: #64748b !important;
        padding: 25px !important;
    }

    @media (max-width: 650px) {
        .category-info-grid {
            grid-template-columns: 1fr;
        }

        .category-panel {
            padding: 18px;
        }
    }
</style>

<div class="category-panel">

    <h2>{{ $category->category_name }}</h2>

    <div class="category-info-grid">

        <div class="info-item">
            <label>Category ID</label>
            <p>{{ $category->id }}</p>
        </div>

        <div class="info-item">
            <label>Category Name</label>
            <p>{{ $category->category_name }}</p>
        </div>

        <div class="info-item">
            <label>Description</label>
            <p>{{ $category->description ?: 'No description available.' }}</p>
        </div>

        <div class="info-item">
            <label>Date Created</label>
            <p>{{ $category->created_at?->format('F d, Y') ?? 'N/A' }}</p>
        </div>

    </div>

    <div class="category-actions">
        <a href="{{ route('categories.index') }}" class="category-btn btn-back">
            Back
        </a>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('categories.edit', $category->id) }}"
               class="category-btn btn-edit">
                Edit Category
            </a>
        @endif
    </div>

</div>

<div class="category-panel">

    <h2>Products Under This Category</h2>

    <div class="products-table-wrapper">
        <table class="products-table">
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

                        <td>
                            ₱{{ number_format($product->selling_price, 2) }}
                        </td>

                        <td>
                            <span class="stock-badge">
                                {{ $product->stock_quantity }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-message">
                            No products assigned to this category.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection