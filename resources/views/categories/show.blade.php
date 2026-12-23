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

    /* CATEGORY TITLE */
    .category-panel h2 {
        color: #1e3a5f;
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    /* CATEGORY INFORMATION */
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
        font-size: 15px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    /* BUTTONS */
    .category-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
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
        cursor: pointer;
        transition: .2s;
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
        color: white;
    }

    .btn-back:hover {
        background: #cbd5e1;
        color: #1e293b;
    }

    /* PRODUCTS TABLE */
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

    .products-table tbody tr:hover {
        background: #f8fafc;
    }

    /* STOCK STATUS BADGES */
    .stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .stock-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .stock-available {
        background: #dcfce7;
        color: #166534;
    }

    .stock-low {
        background: #fef3c7;
        color: #92400e;
    }

    .stock-out {
        background: #fee2e2;
        color: #991b1b;
    }

    /* EMPTY MESSAGE */
    .empty-message {
        text-align: center !important;
        color: #64748b !important;
        padding: 25px !important;
    }

    /* RESPONSIVE */
    @media (max-width: 650px) {
        .category-info-grid {
            grid-template-columns: 1fr;
        }

        .category-panel {
            padding: 18px;
        }

        .category-panel h2 {
            font-size: 19px;
        }

        .category-actions {
            flex-direction: column;
        }

        .category-btn {
            text-align: center;
        }
    }
</style>

<!-- CATEGORY INFORMATION PANEL -->
<div class="category-panel">

    <h2>{{ $category->category_name }}</h2>

    <div class="category-info-grid">

        <!-- CATEGORY ID -->
        <div class="info-item">
            <label>Category ID</label>
            <p>{{ $category->id }}</p>
        </div>

        <!-- CATEGORY NAME -->
        <div class="info-item">
            <label>Category Name</label>
            <p>{{ $category->category_name }}</p>
        </div>

        <!-- DESCRIPTION -->
        <div class="info-item">
            <label>Description</label>
            <p>{{ $category->description ?: 'No description available.' }}</p>
        </div>

        <!-- DATE CREATED -->
        <div class="info-item">
            <label>Date Created</label>
            <p>{{ $category->created_at?->format('F d, Y') ?? 'N/A' }}</p>
        </div>

    </div>

    <!-- ACTION BUTTONS -->
    <div class="category-actions">

        <a href="{{ route('categories.index') }}"
           class="category-btn btn-back">
            Back
        </a>

        {{-- ADMIN ONLY: EDIT CATEGORY --}}
        @if(auth()->user()?->role === 'admin')
            <a href="{{ route('categories.edit', $category->id) }}"
               class="category-btn btn-edit">
                Edit Category
            </a>
        @endif

    </div>

</div>

<!-- PRODUCTS UNDER CATEGORY PANEL -->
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

                    @php
                        $currentStock = (int) $product->stock_quantity;
                        $minimumStock = (int) $product->minimum_stock;

                        if ($currentStock <= 0) {
                            $stockStatus = 'Out of Stock';
                            $stockClass = 'stock-out';
                        } elseif ($currentStock <= $minimumStock) {
                            $stockStatus = 'Low Stock';
                            $stockClass = 'stock-low';
                        } else {
                            $stockStatus = 'In Stock';
                            $stockClass = 'stock-available';
                        }
                    @endphp

                    <tr>

                        <!-- PRODUCT CODE -->
                        <td>
                            {{ $product->product_code }}
                        </td>

                        <!-- PRODUCT NAME -->
                        <td>
                            <strong>{{ $product->product_name }}</strong>
                        </td>

                        <!-- SELLING PRICE -->
                        <td>
                            ₱{{ number_format($product->selling_price, 2) }}
                        </td>

                        <!-- STOCK QUANTITY AND STATUS -->
                        <td>
                            <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 7px;">

                                <strong>
                                    {{ $currentStock }} units
                                </strong>

                                <span class="stock-badge {{ $stockClass }}">
                                    <span class="stock-dot"></span>
                                    {{ $stockStatus }}
                                </span>

                            </div>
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