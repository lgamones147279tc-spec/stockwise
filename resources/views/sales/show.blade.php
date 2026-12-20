@extends('layouts.app')

@section('title', 'Sale Details')
@section('page-heading', 'Sales Invoice')
@section('page-description', 'View the details of this sales transaction.')

@section('content')

<style>
    .invoice-container {
        max-width: 900px;
        margin: auto;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }

    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        border-bottom: 2px solid #eee;
        padding-bottom: 20px;
        margin-bottom: 25px;
    }

    .invoice-header h2 {
        color: #245bb2;
        margin-bottom: 5px;
    }

    .invoice-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .info-box {
        background: #f5f7fb;
        padding: 15px;
        border-radius: 8px;
    }

    .info-box p {
        color: #777;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .info-box strong {
        color: #333;
    }

    .invoice-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
        margin-bottom: 25px;
    }

    .invoice-table th,
    .invoice-table td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    .invoice-table th {
        background: #f5f7fb;
    }

    .type-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        white-space: nowrap;
    }

    .type-genuine {
        background: #dcfce7;
        color: #166534;
    }

    .type-replacement {
        background: #dbeafe;
        color: #1e40af;
    }

    .type-unknown {
        background: #f1f5f9;
        color: #475569;
    }

    .payment-summary {
        max-width: 350px;
        margin-left: auto;
        background: #f5f7fb;
        padding: 20px;
        border-radius: 8px;
    }

    .payment-summary p {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .grand-total {
        font-size: 21px;
        font-weight: bold;
        color: #245bb2;
        border-top: 1px solid #ddd;
        padding-top: 12px;
    }

    .invoice-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 30px;
        gap: 10px;
    }

    .btn {
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-back {
        background: #eee;
        color: #333;
    }

    .btn-print {
        background: #245bb2;
        color: white;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        .invoice-container,
        .invoice-container * {
            visibility: visible;
        }

        .invoice-container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none;
        }

        .invoice-actions {
            display: none;
        }
    }

    @media(max-width: 600px) {
        .invoice-container {
            padding: 15px;
        }

        .invoice-info {
            grid-template-columns: 1fr;
        }

        .invoice-header {
            flex-direction: column;
        }
    }
</style>

<div class="invoice-container">

    <div class="invoice-header">
        <div>
            <h2>STOCKWISE</h2>
            <p>Motor Parts Inventory System</p>
            <p>Sales Invoice</p>
        </div>

        <div style="text-align:right;">
            <h3>INVOICE</h3>
            <strong>{{ $sale->invoice_number }}</strong>
        </div>
    </div>

    <div class="invoice-info">
        <div class="info-box">
            <p>Customer Name</p>
            <strong>{{ $sale->customer_name ?: 'Walk-in Customer' }}</strong>
        </div>

        <div class="info-box">
            <p>Transaction Date</p>
            <strong>{{ $sale->created_at?->format('F d, Y h:i A') }}</strong>
        </div>

        <div class="info-box">
            <p>Payment Method</p>
            <strong>{{ $sale->payment_method }}</strong>
        </div>

        <div class="info-box">
            <p>Invoice Number</p>
            <strong>{{ $sale->invoice_number }}</strong>
        </div>
    </div>

    <h3 style="margin-bottom:15px;">Purchased Products</h3>

    <div style="overflow-x:auto;">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Product Type</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($saleItems as $item)
                    <tr>
                        <td>
                            {{ $item->product?->product_name ?? 'Product unavailable' }}
                        </td>

                        <td>
                            @if($item->product?->product_type === 'Genuine')
                                <span class="type-badge type-genuine">
                                    Genuine / Original
                                </span>
                            @elseif($item->product?->product_type === 'Replacement')
                                <span class="type-badge type-replacement">
                                    Replacement / Aftermarket
                                </span>
                            @else
                                <span class="type-badge type-unknown">
                                    Unknown
                                </span>
                            @endif
                        </td>

                        <td>{{ $item->quantity }}</td>

                        <td>
                            ₱{{ number_format($item->unit_price, 2) }}
                        </td>

                        <td>
                            ₱{{ number_format($item->subtotal, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            No sale items found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="payment-summary">
        <p>
            <span>Total Amount</span>
            <strong>₱{{ number_format($sale->total_amount, 2) }}</strong>
        </p>

        <p>
            <span>Amount Received</span>
            <strong>₱{{ number_format($sale->amount_received, 2) }}</strong>
        </p>

        <p class="grand-total">
            <span>Change</span>
            <span>₱{{ number_format($sale->change_amount, 2) }}</span>
        </p>
    </div>

    <div style="text-align:center; margin-top:30px;">
        <p>Thank you for your purchase!</p>
        <strong>STOCKWISE - Motor Parts Inventory System</strong>
    </div>

    <div class="invoice-actions">
        <a href="{{ route('sales.index') }}" class="btn btn-back">
            Back to Sales
        </a>

        <button onclick="window.print()" class="btn btn-print">
            Print Invoice
        </button>
    </div>

</div>

@endsection