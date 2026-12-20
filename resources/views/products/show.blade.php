@extends('layouts.app')

@section('title', 'Product Details')
@section('page-heading', 'Product Details')
@section('page-description', 'View complete motor parts information.')

@section('content')

<style>
    .details-container {
        max-width: 1100px;
        background: #fff;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    }

    .details-container h2 {
        color: #1e293b;
        font-size: 28px;
        margin-bottom: 30px;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 28px 35px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .detail-label {
        color: #64748b;
        font-size: 15px;
    }

    .detail-value {
        color: #1e293b;
        font-size: 18px;
        font-weight: bold;
    }

    /* PRODUCT TYPE BADGES */
    .type-badge {
        display: inline-block;
        width: fit-content;
        padding: 8px 14px;
        border-radius: 20px;
        font-size: 14px;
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

    .description-item {
        grid-column: span 2;
    }

    .details-actions {
        display: flex;
        gap: 8px;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-block;
        padding: 14px 22px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 16px;
        border: none;
        cursor: pointer;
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
        background: #f59e0b;
    }

    .btn-back:hover {
        background: #cbd5e1;
    }

    @media (max-width: 600px) {
        .details-grid {
            grid-template-columns: 1fr;
        }

        .description-item {
            grid-column: span 1;
        }

        .details-container {
            padding: 20px;
        }
    }
</style>

<div class="details-container">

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

            <span>
                @if($product->product_type === 'Genuine')
                    <span class="type-badge type-genuine">
                        Genuine / Original
                    </span>
                @else
                    <span class="type-badge type-replacement">
                        Replacement / Aftermarket
                    </span>
                @endif
            </span>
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
                {{ $product->stock_quantity }}
            </span>
        </div>

        <!-- MINIMUM STOCK -->
        <div class="detail-item">
            <span class="detail-label">Minimum Stock</span>
            <span class="detail-value">
                {{ $product->minimum_stock }}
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

    <div class="details-actions">

        <a href="{{ route('products.index') }}" class="btn btn-back">
            Back
        </a>

        {{-- ADMIN ONLY: EDIT PRODUCT --}}
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('products.edit', $product->id) }}"
               class="btn btn-edit">
                Edit Product
            </a>
        @endif

    </div>

</div>

@endsection