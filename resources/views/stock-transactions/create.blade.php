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

    .restock-panel {
        display: none;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-left: 4px solid #2563eb;
        padding: 18px;
        border-radius: 8px;
        margin-bottom: 22px;
    }

    .restock-panel h3 {
        color: #1e40af;
        font-size: 16px;
        margin-bottom: 12px;
    }

    .restock-details {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .restock-detail {
        background: #fff;
        padding: 12px;
        border-radius: 7px;
    }

    .restock-detail small {
        display: block;
        color: #64748b;
        font-size: 12px;
    }

    .restock-detail strong {
        display: block;
        color: #1e3a5f;
        font-size: 20px;
        margin-top: 5px;
    }

    .suggestion-message {
        color: #166534;
        font-size: 13px;
        font-weight: bold;
        margin-top: 14px;
    }

    @media(max-width: 600px) {
        .transaction-container {
            padding: 18px;
        }

        .restock-details {
            grid-template-columns: 1fr;
        }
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
                        data-stock="{{ $product->stock_quantity ?? 0 }}"
                        data-minimum="{{ $product->minimum_stock ?? 0 }}"
                        {{ old('product_id', $selectedProduct ?? request('product_id')) == $product->id ? 'selected' : '' }}>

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

        <!-- SMART RESTOCK RECOMMENDATION -->
        <div class="restock-panel" id="restockPanel">

            <h3>Smart Restock Recommendation</h3>

            <div class="restock-details">

                <div class="restock-detail">
                    <small>Current Stock</small>
                    <strong id="currentStock">0</strong>
                </div>

                <div class="restock-detail">
                    <small>Minimum Stock</small>
                    <strong id="minimumStock">0</strong>
                </div>

                <div class="restock-detail">
                    <small>Suggested Quantity</small>
                    <strong id="suggestedStock" style="color:#16a34a;">
                        0
                    </strong>
                </div>

            </div>

            <div class="suggestion-message" id="suggestionMessage">
                Restocking is recommended.
            </div>

        </div>

        <div class="form-group">
            <label for="quantity">Quantity</label>

            <input type="number"
                   name="quantity"
                   id="quantity"
                   class="form-control"
                   min="1"
                   step="1"
                   value="{{ old('quantity', $suggestedQuantity ?? '') }}"
                   placeholder="Enter quantity"
                   required>

            <p class="form-note" id="quantityNote">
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

<script>
document.addEventListener('DOMContentLoaded', function () {

    const productSelect = document.getElementById('product_id');
    const transactionType = document.getElementById('transaction_type');
    const quantityInput = document.getElementById('quantity');

    const restockPanel = document.getElementById('restockPanel');

    const currentStockDisplay = document.getElementById('currentStock');
    const minimumStockDisplay = document.getElementById('minimumStock');
    const suggestedStockDisplay = document.getElementById('suggestedStock');

    const suggestionMessage = document.getElementById('suggestionMessage');

    const remarks = document.getElementById('remarks');

    const initialSuggestedQuantity = @json($suggestedQuantity ?? null);

    function updateRecommendation() {

        const selectedOption = productSelect.options[productSelect.selectedIndex];

        if (!selectedOption || !selectedOption.value) {
            restockPanel.style.display = 'none';
            return;
        }

        if (transactionType.value !== 'stock_in') {
            restockPanel.style.display = 'none';
            return;
        }

        const currentStock = Number(selectedOption.dataset.stock || 0);
        const minimumStock = Number(selectedOption.dataset.minimum || 0);

        const targetStock = Math.max(1, minimumStock * 2);

        const suggestedQuantity = Math.max(
            1,
            targetStock - currentStock
        );

        currentStockDisplay.textContent = currentStock;
        minimumStockDisplay.textContent = minimumStock;
        suggestedStockDisplay.textContent = suggestedQuantity;

        restockPanel.style.display = 'block';

        suggestionMessage.textContent =
            'Recommended: Add ' + suggestedQuantity +
            ' units to reach a target stock of ' + targetStock + ' units.';

        // Only prefill automatically for a fresh recommendation.
        // Do not overwrite the user's quantity while editing.
        if (
            initialSuggestedQuantity !== null &&
            quantityInput.value === ''
        ) {
            quantityInput.value = initialSuggestedQuantity;
        }

        if (!quantityInput.value) {
            quantityInput.value = suggestedQuantity;
        }

        if (!remarks.value.trim()) {
            remarks.value = 'Smart Restock Recommendation: Suggested quantity ' +
                suggestedQuantity + ' units.';
        }
    }

    productSelect.addEventListener('change', function () {
        quantityInput.value = '';
        remarks.value = '';
        updateRecommendation();
    });

    transactionType.addEventListener('change', function () {
        if (transactionType.value !== 'stock_in') {
            restockPanel.style.display = 'none';
        } else {
            updateRecommendation();
        }
    });

    updateRecommendation();

});
</script>

@endsection