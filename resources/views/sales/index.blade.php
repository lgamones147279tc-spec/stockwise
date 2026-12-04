@extends('layouts.app')

@section('title', 'Sales Management')
@section('page-heading', 'Sales Management')
@section('page-description', 'View and manage all recorded sales transactions.')

@section('content')

<style>
    .sales-container {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }

    .sales-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
        gap: 15px;
    }

    .btn-add {
        background: #245bb2;
        color: white;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: bold;
    }

    .sales-table {
        width: 100%;
        border-collapse: collapse;
    }

    .sales-table th,
    .sales-table td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    .sales-table th {
        background: #f5f7fb;
        color: #344054;
    }

    .btn-view {
        color: #245bb2;
        text-decoration: none;
        font-weight: bold;
    }

    .empty {
        text-align: center !important;
        padding: 35px !important;
        color: #888;
    }

    .table-wrapper {
        overflow-x: auto;
    }
</style>

<div class="sales-container">

    <div class="sales-header">
        <div>
            <h2>Sales History</h2>
            <p>Recorded sales transactions</p>
        </div>

        <a href="{{ route('sales.create') }}" class="btn-add">
            + New Sale
        </a>
    </div>

    @if(session('success'))
        <div style="background:#d1fae5;color:#065f46;padding:12px;border-radius:7px;margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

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
                        <td>{{ $sale->invoice_number }}</td>
                        <td>{{ $sale->customer_name ?? 'Walk-in Customer' }}</td>
                        <td>{{ $sale->payment_method }}</td>
                        <td>₱{{ number_format($sale->total_amount, 2) }}</td>
                        <td>{{ $sale->created_at?->format('M d, Y h:i A') }}</td>
                        <td>
                            <a href="{{ route('sales.show', $sale->id) }}" class="btn-view">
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

    <div style="margin-top:20px;">
        {{ $sales->links() }}
    </div>

</div>

@endsection