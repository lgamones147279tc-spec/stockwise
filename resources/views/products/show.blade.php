@extends('layouts.app')

@section('title', 'Product Details')
@section('page-heading', 'Product Details')
@section('page-description', 'View complete motor parts information.')

@section('content')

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

<style>
    .details-container {
        max-width: 1100px;
        background: #fff;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    }

    .details-container h2 {
        color: #1e3a5f;
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 30px;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 28px 35px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .detail-label {
        color: #64748b;
        font-size: 14px;
        font-weight: 500;
    }

    .detail-value {
        color: #1e293b;
        font-size: 17px;
        font-weight: bold;
        overflow-wrap: anywhere;
    }

    /* PRODUCT TYPE BADGES */
    .type-badge {
        display: inline-block;
        width: fit-content;
        padding: 8px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
    }

    .type-genuine {
        background: #dcfce7;
        color: #166534;
    }

    .type-replacement {
        background: #dbeafe;
        color: #1e40af;
    }

    /* STOCK STATUS */
    .stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        width: fit-content;
        padding: 8px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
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

    .stock-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .description-item {
        grid-column: span 2;
    }

    .details-actions {
        display: flex;
        gap: 10px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }

    /* BUTTONS */
    .btn {
        display: inline-block;
        padding: 12px 22px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-back {
        background: #e2e8f0;
        color: #334155;
    }

    .btn-back:hover {
        background: #cbd5e1;
        color: #1e293b;
    }

    .btn-edit {
        background: #1e3a5f;
        color: #fff;
    }

    .btn-edit:hover {
        background: #34577f;
        color: #fff;
    }

    /* RESPONSIVE */
    @media (max-width: 600px) {
        .details-container {
            padding: 20px;
        }

        .details-container h2 {
            font-size: 23px;
        }

        .details-grid {
            grid-template-columns: 1fr;
            gap: 22px;
        }

        .description-item {
            grid-column: span 1;
        }

        .details-actions {
            flex-direction: column;
        }

        .btn {
            text-align: center;
            width: 100%;
        }
    }
</style>

<div class="details-container">

    <!-- PRODUCT TITLE -->
    <h2>{{ $product->product_name }}</h2>

    <div class="details-grid">

        <!-- PRODUCT CODE -->
        <div class="detail-item">
            <span class="detail-label">Product Code</span>
            <span class="detail-value">
                {{ $product->product_code }}
            </span>
        </div>

        <!-- PRODUCT NAME -->
        <div class="detail-item">
            <span class="detail-label">Product Name</span>
            <span class="detail-value">
                {{ $product->product_name }}
            </span>
        </div>

        <!-- PRODUCT TYPE -->
        <div class="detail-item">
            <span class="detail-label">Product Type</span>

            @if($product->product_type === 'Genuine')
                <span class="type-badge type-genuine">
                    Genuine / Original
                </span>
            @else
                <span class="type-badge type-replacement">
                    Replacement / Aftermarket
                </span>
            @endif
        </div>

        <!-- CATEGORY -->
        <div class="detail-item">
            <span class="detail-label">Category</span>
            <span class="detail-value">
                {{ $product->category->category_name ?? 'No Category' }}
            </span>
        </div>

        <!-- SUPPLIER -->
        <div class="detail-item">
            <span class="detail-label">Supplier</span>
            <span class="detail-value">
                {{ $product->supplier->supplier_name ?? 'No Supplier' }}
            </span>
        </div>

        <!-- PURCHASE PRICE -->
        <div class="detail-item">
            <span class="detail-label">Purchase Price</span>
            <span class="detail-value">
                ₱{{ number_format($product->purchase_price, 2) }}
            </span>
        </div>

        <!-- SELLING PRICE -->
        <div class="detail-item">
            <span class="detail-label">Selling Price</span>
            <span class="detail-value">
                ₱{{ number_format($product->selling_price, 2) }}
            </span>
        </div>

        <!-- AVAILABLE STOCK -->
        <div class="detail-item">
            <span class="detail-label">Available Stock</span>

            <span class="detail-value">
                {{ $currentStock }} units
            </span>

            <span class="stock-badge {{ $stockClass }}">
                <span class="stock-dot"></span>
                {{ $stockStatus }}
            </span>
        </div>

        <!-- MINIMUM STOCK -->
        <div class="detail-item">
            <span class="detail-label">Minimum Stock</span>
            <span class="detail-value">
                {{ $minimumStock }} units
            </span>
        </div>

        <!-- DESCRIPTION -->
        <div class="detail-item description-item">
            <span class="detail-label">Description</span>
            <span class="detail-value">
                {{ $product->description ?: 'No Description' }}
            </span>
        </div>

    </div>

    <!-- ACTION BUTTONS -->
    <div class="details-actions">

        <a href="{{ route('products.index') }}"
           class="btn btn-back">
            Back
        </a>

        {{-- ADMIN ONLY: EDIT PRODUCT --}}
        @if(auth()->user()?->role === 'admin')
            <a href="{{ route('products.edit', $product->id) }}"
               class="btn btn-edit">
                Edit Product
            </a>
        @endif

    </div>

</div>

@endsection