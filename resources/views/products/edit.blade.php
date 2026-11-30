@extends('layouts.app')

@section('title', 'Edit Product')

@section('page-heading', 'Edit Product')

@section('page-description', 'Update your motor parts inventory information.')

@section('content')

<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3>Edit Product Information</h3>
                <p>Update the details of this motor part.</p>
            </div>

            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                Back to Products
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>Please check the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label for="product_code">Product Code</label>
                    <input
                        type="text"
                        name="product_code"
                        id="product_code"
                        class="form-control"
                        value="{{ old('product_code', $product->product_code) }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label for="product_name">Product Name</label>
                    <input
                        type="text"
                        name="product_name"
                        id="product_name"
                        class="form-control"
                        value="{{ old('product_name', $product->product_name) }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label for="category_id">Category</label>
                    <select
                        name="category_id"
                        id="category_id"
                        class="form-select"
                    >
                        <option value="">Select Category</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="supplier_id">Supplier</label>
                    <select
                        name="supplier_id"
                        id="supplier_id"
                        class="form-select"
                    >
                        <option value="">Select Supplier</option>

                        @foreach ($suppliers as $supplier)
                            <option
                                value="{{ $supplier->id }}"
                                {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}
                            >
                                {{ $supplier->supplier_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 mb-3">
                    <label for="description">Description</label>
                    <textarea
                        name="description"
                        id="description"
                        class="form-control"
                        rows="4"
                    >{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="purchase_price">Purchase Price (₱)</label>
                    <input
                        type="number"
                        name="purchase_price"
                        id="purchase_price"
                        class="form-control"
                        step="0.01"
                        min="0"
                        value="{{ old('purchase_price', $product->purchase_price) }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label for="selling_price">Selling Price (₱)</label>
                    <input
                        type="number"
                        name="selling_price"
                        id="selling_price"
                        class="form-control"
                        step="0.01"
                        min="0"
                        value="{{ old('selling_price', $product->selling_price) }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label for="stock_quantity">Current Stock</label>
                    <input
                        type="number"
                        id="stock_quantity"
                        class="form-control"
                        value="{{ $product->stock_quantity }}"
                        disabled
                    >
                    <small>Use Stock In or Stock Out to change inventory quantity.</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="minimum_stock">Minimum Stock Alert</label>
                    <input
                        type="number"
                        name="minimum_stock"
                        id="minimum_stock"
                        class="form-control"
                        min="0"
                        value="{{ old('minimum_stock', $product->minimum_stock) }}"
                        required
                    >
                </div>

            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Product
                </button>
            </div>

        </form>
    </div>
</div>

@endsection