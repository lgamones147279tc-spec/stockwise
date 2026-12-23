@extends('layouts.app')

@section('title', 'Stock Management')
@section('page-heading', 'Stock Management')
@section('page-description', 'Manage product quantities and monitor all stock transactions.')

@section('content')

<style>
    .stock-card, .history-card {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,.06);
        margin-bottom: 25px;
    }

    .stock-header, .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .stock-header h3, .history-header h3 {
        color: #1e3a5f;
        font-size: 18px;
        margin: 0;
    }

    .stock-header p, .history-header p {
        color: #94a3b8;
        font-size: 13px;
        margin: 6px 0 0;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .stock-table, .history-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .stock-table th, .history-table th {
        background: #1e3a5f;
        color: white;
        text-align: left;
        padding: 14px;
        white-space: nowrap;
    }

    .stock-table td, .history-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #475569;
        vertical-align: middle;
    }

    .stock-table tr:hover, .history-table tr:hover {
        background: #f8fafc;
    }

    .stock-number {
        font-size: 18px;
        font-weight: 700;
        color: #1e3a5f;
    }

    .stock-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-good {
        background: #dcfce7;
        color: #15803d;
    }

    .status-low {
        background: #fef3c7;
        color: #92400e;
    }

    .status-out {
        background: #fee2e2;
        color: #b91c1c;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-stock {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 7px;
        color: white;
        font-size: 22px;
        font-weight: bold;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-in {
        background: #16a34a;
    }

    .btn-in:hover {
        background: #15803d;
    }

    .btn-out {
        background: #dc2626;
    }

    .btn-out:hover {
        background: #b91c1c;
    }

    .btn-stock:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
    }

    .type-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .stock-in {
        background: #dcfce7;
        color: #15803d;
    }

    .stock-out {
        background: #fee2e2;
        color: #b91c1c;
    }

    .adjustment {
        background: #fef3c7;
        color: #92400e;
    }

    .empty-message {
        text-align: center;
        padding: 30px !important;
        color: #64748b;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    /* MODAL */
    .stock-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15,23,42,.6);
        z-index: 999999;
        align-items: center;
        justify-content: center;
        padding: 15px;
    }

    .modal-content {
        background: white;
        width: 100%;
        max-width: 430px;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,.2);
    }

    .modal-content h3 {
        color: #1e3a5f;
        margin: 0 0 8px;
    }

    .modal-description {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .modal-product {
        background: #f1f5f9;
        padding: 13px;
        border-radius: 8px;
        margin-bottom: 18px;
        color: #1e3a5f;
    }

    .modal-label {
        display: block;
        margin-bottom: 7px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .modal-input {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 15px;
        margin-bottom: 17px;
        box-sizing: border-box;
    }

    .modal-input:focus {
        outline: none;
        border-color: #2563eb;
    }

    .modal-actions {
        display: flex;
        gap: 10px;
        margin-top: 5px;
    }

    .modal-actions button {
        flex: 1;
        padding: 12px;
        border: none;
        border-radius: 7px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-confirm {
        color: white;
    }

    .btn-confirm-in {
        background: #16a34a;
    }

    .btn-confirm-out {
        background: #dc2626;
    }

    .btn-cancel {
        background: #e2e8f0;
        color: #334155;
    }

    .pagination {
        margin-top: 20px;
        overflow-x: auto;
    }

    .pagination svg {
        width: 16px;
        height: 16px;
    }

    @media(max-width: 600px) {
        .stock-card, .history-card {
            padding: 15px;
        }

        .stock-header, .history-header {
            align-items: flex-start;
        }
    }
</style>

<div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- STOCK MANAGEMENT TABLE --}}
    <div class="stock-card">

        <div class="stock-header">
            <div>
                <h3>Product Stock Management</h3>
                <p>Use the plus and minus buttons to manage product quantities.</p>
            </div>

            <a href="{{ route('stock-transactions.create') }}"
               style="background:#1e3a5f;color:white;padding:11px 17px;
               border-radius:7px;text-decoration:none;font-size:13px;">
                + Advanced Transaction
            </a>
        </div>

        <div class="table-wrapper">
            <table class="stock-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Current Stock</th>
                        <th>Minimum Stock</th>
                        <th>Status</th>
                        <th>Stock Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)

                        @php
                            $current = (int) ($product->stock_quantity ?? 0);
                            $minimum = (int) ($product->minimum_stock ?? 0);

                            if ($current <= 0) {
                                $status = 'Out of Stock';
                                $statusClass = 'status-out';
                            } elseif ($current <= $minimum) {
                                $status = 'Low Stock';
                                $statusClass = 'status-low';
                            } else {
                                $status = 'In Stock';
                                $statusClass = 'status-good';
                            }
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong style="color:#1e3a5f;">
                                    {{ $product->product_name }}
                                </strong>
                                <br>
                                <small style="color:#94a3b8;">
                                    {{ $product->product_code }}
                                </small>
                            </td>

                            <td>
                                <span class="stock-number">
                                    {{ number_format($current) }}
                                </span>
                            </td>

                            <td>{{ number_format($minimum) }}</td>

                            <td>
                                <span class="stock-status {{ $statusClass }}">
                                    {{ $status }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    {{-- STOCK IN --}}
                                    <button type="button"
                                        class="btn-stock btn-in"
                                        title="Stock In"
                                        onclick="openStockModal(
                                            '{{ $product->id }}',
                                            '{{ addslashes($product->product_name) }}',
                                            '{{ $current }}',
                                            'stock_in'
                                        )">
                                        +
                                    </button>

                                    {{-- STOCK OUT --}}
                                    <button type="button"
                                        class="btn-stock btn-out"
                                        title="Stock Out"
                                        {{ $current <= 0 ? 'disabled' : '' }}
                                        onclick="openStockModal(
                                            '{{ $product->id }}',
                                            '{{ addslashes($product->product_name) }}',
                                            '{{ $current }}',
                                            'stock_out'
                                        )">
                                        −
                                    </button>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="empty-message">
                                No products available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- STOCK HISTORY TABLE --}}
    <div class="history-card">

        <div class="history-header">
            <div>
                <h3>Stock Transaction Records</h3>
                <p>Complete history of stock-in, stock-out, and adjustments.</p>
            </div>
        </div>

        <div class="table-wrapper">

            <table class="history-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Transaction Type</th>
                        <th>Quantity</th>
                        <th>Performed By</th>
                        <th>Remarks</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transactions as $transaction)

                        @php
                            $type = $transaction->transaction_type;
                        @endphp

                        <tr>
                            <td>
                                {{ $transactions->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>
                                    {{ $transaction->product->product_name ?? 'Deleted Product' }}
                                </strong>
                                <br>
                                <small style="color:#94a3b8;">
                                    {{ $transaction->product->product_code ?? 'N/A' }}
                                </small>
                            </td>

                            <td>
                                <span class="type-badge
                                    {{ $type === 'stock_in' ? 'stock-in' :
                                    ($type === 'stock_out' ? 'stock-out' : 'adjustment') }}">
                                    {{ ucwords(str_replace('_', ' ', $type)) }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ number_format($transaction->quantity) }}</strong>
                            </td>

                            <td>{{ $transaction->user->name ?? 'Unknown' }}</td>

                            <td>{{ $transaction->remarks ?: '—' }}</td>

                            <td>
                                {{ $transaction->created_at
                                    ? $transaction->created_at->format('M d, Y h:i A')
                                    : 'N/A' }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty-message">
                                No stock transactions recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <div class="pagination">
            {{ $transactions->links() }}
        </div>

    </div>

</div>

{{-- STOCK IN / STOCK OUT MODAL --}}
<div class="stock-modal" id="stockModal">

    <div class="modal-content">

        <h3 id="modalTitle">Stock In</h3>

        <p class="modal-description" id="modalDescription">
            Enter the quantity for this transaction.
        </p>

        <div class="modal-product">
            <strong id="modalProductName"></strong>
            <br>
            <small>
                Current Stock:
                <strong id="modalCurrentStock">0</strong>
            </small>
        </div>

        <form action="{{ route('stock-transactions.store') }}"
              method="POST"
              id="stockForm">

            @csrf

            <input type="hidden" name="product_id" id="modalProductId">

            <input type="hidden"
                   name="transaction_type"
                   id="modalTransactionType">

            <label class="modal-label" for="modalQuantity">
                Quantity
            </label>

            <input type="number"
                   name="quantity"
                   id="modalQuantity"
                   class="modal-input"
                   min="1"
                   step="1"
                   placeholder="Enter quantity"
                   required>

            <label class="modal-label" for="modalRemarks">
                Remarks (Optional)
            </label>

            <input type="text"
                   name="remarks"
                   id="modalRemarks"
                   class="modal-input"
                   maxlength="1000"
                   placeholder="Enter remarks">

            <div class="modal-actions">

                <button type="button"
                        class="btn-cancel"
                        onclick="closeStockModal()">
                    Cancel
                </button>

                <button type="submit"
                        class="btn-confirm btn-confirm-in"
                        id="confirmButton">
                    Confirm Stock In
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    function openStockModal(id, name, currentStock, type) {

        const modal = document.getElementById('stockModal');

        document.getElementById('modalProductId').value = id;
        document.getElementById('modalProductName').textContent = name;
        document.getElementById('modalCurrentStock').textContent = currentStock;

        document.getElementById('modalTransactionType').value = type;

        const title = document.getElementById('modalTitle');
        const description = document.getElementById('modalDescription');
        const confirmButton = document.getElementById('confirmButton');
        const quantity = document.getElementById('modalQuantity');

        quantity.value = '';
        quantity.removeAttribute('max');

        document.getElementById('modalRemarks').value = '';

        if (type === 'stock_in') {

            title.textContent = 'Stock In';
            description.textContent = 'Enter the quantity of products received.';
            confirmButton.textContent = 'Confirm Stock In';
            confirmButton.className = 'btn-confirm btn-confirm-in';

        } else {

            title.textContent = 'Stock Out';
            description.textContent = 'Enter the quantity of products released.';
            confirmButton.textContent = 'Confirm Stock Out';
            confirmButton.className = 'btn-confirm btn-confirm-out';

            quantity.max = currentStock;
        }

        modal.style.display = 'flex';
        quantity.focus();
    }

    function closeStockModal() {
        document.getElementById('stockModal').style.display = 'none';
    }

    // Close when clicking outside the modal
    document.getElementById('stockModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeStockModal();
        }
    });

    // Close with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeStockModal();
        }
    });

    // Restore modal after validation errors
    @if($errors->any() && old('product_id'))
        openStockModal(
            @json(old('product_id')),
            @json(optional($products->firstWhere('id', old('product_id')))->product_name ?? 'Selected Product'),
            @json(optional($products->firstWhere('id', old('product_id')))->stock_quantity ?? 0),
            @json(old('transaction_type', 'stock_in'))
        );

        document.getElementById('modalQuantity').value = @json(old('quantity'));
        document.getElementById('modalRemarks').value = @json(old('remarks'));
    @endif
</script>

@endsection