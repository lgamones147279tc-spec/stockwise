@extends('layouts.app')

@section('title', 'Sales Management')
@section('page-heading', 'Sales Management')
@section('page-description', 'View and manage all recorded sales transactions.')

@section('content')

<style>
    .sales-page {
        width: 100%;
        padding: 5px 0;
        color: #1e293b;
    }

    /* MAIN CONTAINER */
    .sales-container {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
        overflow: hidden;
    }

    /* HEADER */
    .sales-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .sales-header h2 {
        color: #1e3a5f;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .sales-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    /* BUTTONS */
    .btn-add {
        display: inline-block;
        background: #1e3a5f;
        color: white;
        padding: 11px 17px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-add:hover {
        background: #294d76;
        color: white;
    }

    .btn-view {
        display: inline-block;
        background: #e0f2fe;
        color: #075985;
        padding: 7px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-view:hover {
        background: #bae6fd;
        color: #0c4a6e;
    }

    /* SUCCESS MESSAGE */
    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        padding: 12px 16px;
        border-radius: 6px;
        margin: 18px 22px 0;
        font-size: 13px;
        font-weight: 500;
    }

    /* TABLE */
    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .sales-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .sales-table th,
    .sales-table td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .sales-table th {
        background: #f1f4f9;
        color: #475569;
        font-weight: 700;
        white-space: nowrap;
    }

    .sales-table tbody tr:hover {
        background: #f8fafc;
    }

    .sales-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* SCROLLABLE TEXT */
    .scroll-cell {
        max-width: 190px;
        overflow-x: auto;
        white-space: nowrap;
        padding-bottom: 5px;
    }

    .scroll-cell::-webkit-scrollbar {
        height: 4px;
    }

    .scroll-cell::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    /* AMOUNT */
    .sales-amount {
        color: #1e3a5f;
        font-weight: 700;
        white-space: nowrap;
    }

    /* PAYMENT BADGE */
    .payment-badge {
        display: inline-block;
        background: #f1f5f9;
        color: #475569;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* EMPTY STATE */
    .empty {
        text-align: center !important;
        padding: 40px 20px !important;
        color: #64748b;
        font-size: 13px;
    }

    /* PAGINATION */
    .pagination-wrapper {
        padding: 18px 22px;
        border-top: 1px solid #e2e8f0;
    }

    .pagination-wrapper nav {
        display: flex;
        justify-content: flex-end;
    }

    .pagination-wrapper p {
        color: #64748b;
        font-size: 12px;
    }

    .pagination-wrapper a,
    .pagination-wrapper span {
        font-size: 13px;
    }

    /* RESPONSIVE */
    @media (max-width: 600px) {
        .sales-header {
            padding: 16px;
            align-items: flex-start;
        }

        .sales-header > div {
            width: 100%;
        }

        .btn-add {
            text-align: center;
        }

        .pagination-wrapper {
            padding: 15px;
            overflow-x: auto;
        }
    }

    /* PRINT */
    @media print {
        .sidebar,
        .header,
        .btn-add,
        .btn-view,
        .pagination-wrapper,
        .no-print {
            display: none !important;
        }

        .main {
            margin: 0 !important;
            padding: 0 !important;
        }

        body {
            background: white !important;
        }

        .sales-container {
            box-shadow: none;
            border: 1px solid #ddd;
        }

        .table-wrapper {
            overflow: visible;
        }

        .sales-table {
            min-width: 100%;
            font-size: 10px;
        }

        .sales-table th,
        .sales-table td {
            padding: 8px;
        }

        .scroll-cell {
            overflow: visible;
            white-space: normal;
        }
    }
</style>

<div class="sales-page">

    <div class="sales-container">

        {{-- SALES HEADER --}}
        <div class="sales-header">

            <div>
                <h2>Sales History</h2>
                <p>View and monitor all recorded sales transactions.</p>
            </div>

            <a href="{{ route('sales.create') }}" class="btn-add">
                + New Sale
            </a>

        </div>


        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))

            <div class="alert-success">
                ✓ {{ session('success') }}
            </div>

        @endif


        {{-- SALES TABLE --}}
        <div class="table-wrapper">

            <table class="sales-table">

                <thead>
                    <tr>
                        <th>Invoice No.</th>
                        <th>Customer</th>
                        <th>Payment Method</th>
                        <th>Total Amount</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($sales as $sale)

                        <tr>

                            <td>
                                <div class="scroll-cell">
                                    {{ $sale->invoice_number }}
                                </div>
                            </td>

                            <td>
                                <div class="scroll-cell">
                                    {{ $sale->customer_name ?? 'Walk-in Customer' }}
                                </div>
                            </td>

                            <td>
                                <span class="payment-badge">
                                    {{ $sale->payment_method ?? 'N/A' }}
                                </span>
                            </td>

                            <td class="sales-amount">
                                ₱{{ number_format($sale->total_amount ?? 0, 2) }}
                            </td>

                            <td style="white-space: nowrap;">
                                {{ $sale->created_at?->format('M d, Y h:i A') ?? 'N/A' }}
                            </td>

                            <td>
                                <a href="{{ route('sales.show', $sale->id) }}"
                                   class="btn-view">
                                    View Details
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                No sales transactions found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($sales->hasPages())

            <div class="pagination-wrapper">
                {{ $sales->links() }}
            </div>

        @endif

    </div>

</div>

@endsection