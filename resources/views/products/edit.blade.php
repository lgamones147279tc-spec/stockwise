@extends('layouts.app')

@section('title', 'Edit Product')
@section('page-heading', 'Edit Product')
@section('page-description', 'Update your motor parts inventory information.')

@section('content')

<style>
    .product-container {
        max-width: 1050px;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }

    .product-container h3 {
        color: #1e3a5f;
        font-size: 18px;
        margin-bottom: 25px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 20px;
    }

    .form-group {
        margin-bottom: 20px;
        min-width: 0;
    }

    .form-group.full {
        grid-column: span 2;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 9px;
        color: #334155;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 14px;
        outline: none;
        background: #fff;
        color: #1e293b;
    }

    .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(37,99,235,.1);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .form-control:disabled {
        background: #f1f5f9;
        color: #64748b;
        cursor: not-allowed;
    }

    .required {
        color: #dc2626;
    }

    .error-text {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .alert-error {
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
        margin-top: 10px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .btn {
        display: inline-block;
        padding: 12px 22px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        transition: .2s;
    }

    .btn-primary {
        background: #1e3a5f;
        color: #fff;
    }

    .btn-primary:hover {
        background: #34577f;
        color: #fff;
    }

    .btn-secondary {
        background: #e2e8f0;
        color: #334155;
    }

    .btn-secondary:hover {
        background: #cbd5e1;
        color: #1e293b;
    }

    .form-note {
        color: #64748b;
        font-size: 12px;
        margin-top: 6px;
    }

    @media(max-width: 650px) {
        .product-container {
            padding: 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: span 1;
        }

        .form-actions {
            flex-wrap: wrap;
        }
    }
</style>

<div class="product-container">

    <h3>Edit Product Information</h3>

    @if($errors->any())
        <div class="alert-error">
            <strong>Please correct the following errors:</strong>

            <ul style="margin: 10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <!-- PRODUCT CODE -->
            <div class="form-group">
                <label for="product_code">
                    Product Code <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="product_code"
                    name="product_code"
                    class="form-control"
                    value="{{ old('product_code', $product->product_code) }}"
                    maxlength="50"
                    required
                >

                @error('product_code')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- PRODUCT NAME -->
            <div class="form-group">
                <label for="product_name">
                    Product Name <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="product_name"
                    name="product_name"
                    class="form-control"
                    value="{{ old('product_name', $product->product_name) }}"
                    required
                >

                @error('product_name')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- PRODUCT TYPE -->
            <div class="form-group">
                <label for="product_type">
                    Product Type <span class="required">*</span>
                </label>

                <select
                    name="product_type"
                    id="product_type"
                    class="form-control"
                    required
                >
                    <option value="">Select Product Type</option>

                    <option
                        value="Genuine"
                        {{ old('product_type', $product->product_type) == 'Genuine' ? 'selected' : '' }}
                    >
                        Genuine / Original
                    </option>

                    <option
                        value="Replacement"
                        {{ old('product_type', $product->product_type) == 'Replacement' ? 'selected' : '' }}
                    >
                        Replacement / Aftermarket
                    </option>
                </select>

                <p class="form-note">
                    Identify whether the motor part is genuine or an aftermarket replacement.
                </p>

                @error('product_type')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- CATEGORY -->
            <div class="form-group">
                <label for="category_id">
                    Category <span class="required">*</span>
                </label>

                <select
                    name="category_id"
                    id="category_id"
                    class="form-control"
                    required
                >
                    <option value="">Select Category</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- SUPPLIER -->
            <div class="form-group">
                <label for="supplier_id">
                    Supplier <span class="required">*</span>
                </label>

                <select
                    name="supplier_id"
                    id="supplier_id"
                    class="form-control"
                    required
                >
                    <option value="">Select Supplier</option>

                    @foreach($suppliers as $supplier)
                        <option
                            value="{{ $supplier->id }}"
                            {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}
                        >
                            {{ $supplier->supplier_name }}
                        </option>
                    @endforeach
                </select>

                @error('supplier_id')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- DESCRIPTION -->
            <div class="form-group full">
                <label for="description">Description</label>

                <textarea
                    name="description"
                    id="description"
                    class="form-control"
                    placeholder="Enter product description..."
                >{{ old('description', $product->description) }}</textarea>

                @error('description')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- PURCHASE PRICE -->
            <div class="form-group">
                <label for="purchase_price">
                    Purchase Price (₱) <span class="required">*</span>
                </label>

                <input
                    type="number"
                    name="purchase_price"
                    id="purchase_price"
                    class="form-control"
                    value="{{ old('purchase_price', $product->purchase_price) }}"
                    step="0.01"
                    min="0"
                    required
                >

                @error('purchase_price')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- SELLING PRICE -->
            <div class="form-group">
                <label for="selling_price">
                    Selling Price (₱) <span class="required">*</span>
                </label>

                <input
                    type="number"
                    name="selling_price"
                    id="selling_price"
                    class="form-control"
                    value="{{ old('selling_price', $product->selling_price) }}"
                    step="0.01"
                    min="0"
                    required
                >

                @error('selling_price')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- CURRENT STOCK -->
            <div class="form-group">
                <label for="stock_quantity">Current Stock</label>

                <input
                    type="number"
                    id="stock_quantity"
                    class="form-control"
                    value="{{ $product->stock_quantity }}"
                    disabled
                >

                <p class="form-note">
                    Use Stock In or Stock Out to change inventory quantity.
                </p>
            </div>

            <!-- MINIMUM STOCK -->
            <div class="form-group">
                <label for="minimum_stock">
                    Minimum Stock Level <span class="required">*</span>
                </label>

                <input
                    type="number"
                    name="minimum_stock"
                    id="minimum_stock"
                    class="form-control"
                    value="{{ old('minimum_stock', $product->minimum_stock) }}"
                    min="0"
                    required
                >

                <p class="form-note">
                    StockWise uses this value for low-stock alerts.
                </p>

                @error('minimum_stock')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <!-- BUTTONS -->
        <div class="form-actions">

            <a href="{{ route('products.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Update Product
            </button>

        </div>

    </form>

</div>

@endsection