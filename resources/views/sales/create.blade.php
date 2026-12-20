@extends('layouts.app')

@section('title', 'Create Sale')
@section('page-heading', 'New Sale')
@section('page-description', 'Record a new customer transaction.')

@section('content')

<style>
    .sale-container {
        max-width: 1000px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 7px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 11px;
        border: 1px solid #ddd;
        border-radius: 7px;
    }

    .sale-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .sale-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
        margin: 20px 0;
    }

    .sale-table th,
    .sale-table td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    .sale-table input,
    .sale-table select {
        padding: 9px;
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .btn {
        border: none;
        padding: 11px 18px;
        border-radius: 7px;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-add {
        background: #e8efff;
        color: #245bb2;
    }

    .btn-remove {
        background: #fee2e2;
        color: #b91c1c;
    }

    .btn-submit {
        background: #245bb2;
        color: white;
    }

    .btn-back {
        color: #555;
        text-decoration: none;
        margin-right: 10px;
    }

    .summary {
        max-width: 350px;
        margin-left: auto;
        padding: 20px;
        background: #f5f7fb;
        border-radius: 8px;
    }

    .summary h3 {
        margin-bottom: 12px;
    }

    .total {
        font-size: 23px;
        font-weight: bold;
        color: #245bb2;
    }

    .error {
        color: #dc2626;
        margin-bottom: 15px;
    }

    /* PRODUCT TYPE BADGES */
    .type-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        margin-top: 5px;
    }

    .type-genuine {
        background: #dcfce7;
        color: #166534;
    }

    .type-replacement {
        background: #dbeafe;
        color: #1e40af;
    }

    .product-option-info {
        font-size: 12px;
        color: #64748b;
        margin-top: 5px;
    }

    @media(max-width: 650px) {
        .sale-container {
            padding: 15px;
        }
    }
</style>

<div class="sale-container">

    <h2>Customer Information</h2>

    @if($errors->any())
        <div class="error">
            <strong>Please check the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Customer Name</label>
            <input type="text" name="customer_name"
                value="{{ old('customer_name') }}"
                placeholder="Enter customer name (optional)">
        </div>

        <h2>Products</h2>

        <div class="sale-table-wrapper">
            <table class="sale-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="productRows">
                    <tr class="product-row">
                        <td>
                            <select name="products[0][product_id]"
                                class="product-select" required>
                                <option value="">Select Product</option>

                                @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                        data-price="{{ $product->selling_price }}"
                                        data-stock="{{ $product->stock_quantity }}"
                                        data-type="{{ $product->product_type }}">
                                        {{ $product->product_name }}
                                        ({{ $product->product_type }} - Stock: {{ $product->stock_quantity }})
                                    </option>
                                @endforeach
                            </select>

                            <div class="product-option-info type-display">
                                Select a product to view its type.
                            </div>
                        </td>

                        <td>
                            <input type="number"
                                name="products[0][quantity]"
                                class="quantity"
                                min="1"
                                value="1"
                                required>
                        </td>

                        <td class="unit-price">₱0.00</td>
                        <td class="subtotal">₱0.00</td>

                        <td>
                            <button type="button"
                                class="btn btn-remove remove-row">
                                Remove
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <button type="button" id="addProduct"
            class="btn btn-add">
            + Add Product
        </button>

        <div class="summary">
            <h3>Payment Summary</h3>

            <p>Total Amount:</p>
            <p class="total" id="grandTotal">₱0.00</p>

            <input type="hidden" name="total_amount" id="totalInput">

            <div class="form-group">
                <label>Payment Method</label>
                <select name="payment_method" required>
                    <option value="">Select Payment</option>
                    <option value="Cash">Cash</option>
                    <option value="GCash">GCash</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>
            </div>

            <div class="form-group">
                <label>Amount Received</label>
                <input type="number"
                    name="amount_received"
                    id="amountReceived"
                    min="0"
                    step="0.01"
                    required>
            </div>

            <p>Change:</p>
            <p class="total" id="changeAmount">₱0.00</p>
        </div>

        <div style="margin-top:25px;">
            <a href="{{ route('sales.index') }}" class="btn-back">
                Cancel
            </a>

            <button type="submit" class="btn btn-submit">
                Complete Sale
            </button>
        </div>

    </form>
</div>

<script>
    let rowCount = 1;

    const rows = document.getElementById('productRows');
    const grandTotal = document.getElementById('grandTotal');
    const totalInput = document.getElementById('totalInput');
    const amountReceived = document.getElementById('amountReceived');
    const changeAmount = document.getElementById('changeAmount');

    function money(value) {
        return '₱' + value.toFixed(2);
    }

    function updateProductType(row) {
        const select = row.querySelector('.product-select');
        const option = select.options[select.selectedIndex];
        const type = option?.dataset.type || '';
        const display = row.querySelector('.type-display');

        if (type === 'Genuine') {
            display.innerHTML =
                '<span class="type-badge type-genuine">Genuine / Original</span>';
        } else if (type === 'Replacement') {
            display.innerHTML =
                '<span class="type-badge type-replacement">Replacement / Aftermarket</span>';
        } else {
            display.textContent = 'Select a product to view its type.';
        }
    }

    function calculateTotal() {
        let total = 0;

        document.querySelectorAll('.product-row').forEach(row => {
            const select = row.querySelector('.product-select');
            const quantity = row.querySelector('.quantity');

            const option = select.options[select.selectedIndex];
            const price = parseFloat(option?.dataset.price || 0);
            const stock = parseInt(option?.dataset.stock || 0);
            const qty = parseInt(quantity.value || 0);

            const subtotal = price * qty;

            row.querySelector('.unit-price').textContent = money(price);
            row.querySelector('.subtotal').textContent = money(subtotal);

            quantity.max = stock;

            if (qty > stock) {
                quantity.setCustomValidity(
                    'Quantity exceeds available stock.'
                );
            } else {
                quantity.setCustomValidity('');
            }

            total += subtotal;
        });

        grandTotal.textContent = money(total);
        totalInput.value = total.toFixed(2);

        const received = parseFloat(amountReceived.value || 0);
        changeAmount.textContent = money(Math.max(0, received - total));
    }

    document.getElementById('addProduct').addEventListener('click', () => {
        const firstRow = document.querySelector('.product-row');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelector('.product-select').name =
            `products[${rowCount}][product_id]`;

        newRow.querySelector('.quantity').name =
            `products[${rowCount}][quantity]`;

        newRow.querySelector('.product-select').selectedIndex = 0;
        newRow.querySelector('.quantity').value = 1;

        updateProductType(newRow);

        rows.appendChild(newRow);

        rowCount++;
        calculateTotal();
    });

    rows.addEventListener('click', event => {
        if (event.target.classList.contains('remove-row')) {
            if (document.querySelectorAll('.product-row').length > 1) {
                event.target.closest('.product-row').remove();
                calculateTotal();
            }
        }
    });

    rows.addEventListener('change', event => {
        if (event.target.classList.contains('product-select')) {
            updateProductType(event.target.closest('.product-row'));
        }

        calculateTotal();
    });

    rows.addEventListener('input', calculateTotal);
    amountReceived.addEventListener('input', calculateTotal);

    calculateTotal();
</script>

@endsection