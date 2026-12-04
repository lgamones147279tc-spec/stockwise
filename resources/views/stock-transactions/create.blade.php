@extends('layouts.app')

@section('title', 'Add Stock Transaction')
@section('page-heading', 'Stock Management')
@section('page-description', 'Record stock in, stock out, and inventory adjustments.')

@section('content')

<style>
    .transaction-container {
        max-width: 850px;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #334155;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 14px;
        background: #fff;
    }

    .form-control:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37,99,235,.1);
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .btn-submit {
        background: #2563eb;
        color: #fff;
        padding: 12px 22px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-submit:hover {
        background: #1d4ed8;
    }

    .btn-cancel {
        display: inline-block;
        margin-left: 8px;
        background: #64748b;
        color: #fff;
        padding: 12px 22px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: bold;
    }

    .btn-cancel:hover {
        background: #475569;
        color: #fff;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    .error-text {
        color: #dc2626;
        font-size: 12px;
        margin-top: 5px;
    }

    .form-note {
        color: #64748b;
        font-size: 12px;
        margin-top: 6px;
    }
</style>

<div class="transaction-container">

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            Please check the form for errors.
        </div>
    @endif

    <form action="{{ route('stock-transactions.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="transaction_type">Transaction Type</label>

            <select name="transaction_type"
                    id="transaction_type"
                    class="form-control"
                    required>

                <option value="stock_in"
                    {{ old('transaction_type', $transactionType) === 'stock_in' ? 'selected' : '' }}>
                    Stock In
                </option>

                <option value="stock_out"
                    {{ old('transaction_type', $transactionType) === 'stock_out' ? 'selected' : '' }}>
                    Stock Out
                </option>

                <option value="adjustment"
                    {{ old('transaction_type', $transactionType) === 'adjustment' ? 'selected' : '' }}>
                    Adjustment
                </option>

            </select>

            @error('transaction_type')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="product_id">Select Product</label>

            <select name="product_id"
                    id="product_id"
                    class="form-control"
                    required>

                <option value="">-- Select Product --</option>

                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ old('product_id', request('product_id')) == $product->id ? 'selected' : '' }}>

                        {{ $product->product_code }}
                        - {{ $product->product_name }}
                        (Current Stock: {{ $product->stock_quantity ?? 0 }})

                    </option>
                @endforeach

            </select>

            @error('product_id')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="quantity">Quantity</label>

            <input type="number"
                   name="quantity"
                   id="quantity"
                   class="form-control"
                   min="1"
                   step="1"
                   value="{{ old('quantity') }}"
                   placeholder="Enter quantity"
                   required>

            <p class="form-note">
                For Stock In, enter the quantity received.
                For Stock Out, enter the quantity released.
                For Adjustment, enter the actual counted stock.
            </p>

            @error('quantity')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="remarks">Remarks</label>

            <textarea name="remarks"
                      id="remarks"
                      class="form-control"
                      placeholder="Enter remarks (optional)">{{ old('remarks') }}</textarea>

            @error('remarks')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-submit">
            Save Transaction
        </button>

        <a href="{{ route('stock-transactions.index') }}" class="btn-cancel">
            Cancel
        </a>

    </form>

</div>

@endsection