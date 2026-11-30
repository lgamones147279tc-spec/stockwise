@extends('layouts.app')

@section('content')

<style>
    .supplier-details-page {
        max-width: 950px;
        margin: 0 auto;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .page-heading h2 {
        color: #263445;
        margin-bottom: 5px;
    }

    .page-heading p {
        color: #777;
        font-size: 14px;
    }

    .details-card {
        background: white;
        padding: 28px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px;
    }

    .detail-item {
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
        min-width: 0;
    }

    .detail-label {
        display: block;
        color: #777;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .detail-value {
        color: #263445;
        font-size: 15px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .products-count {
        display: inline-block;
        background: #e8f0ff;
        color: #2563eb;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
    }

    .btn {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-secondary {
        background: #e5e7eb;
        color: #333;
    }

    .details-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    @media (max-width: 600px) {
        .details-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="supplier-details-page">

    <div class="page-heading">
        <div>
            <h2>Supplier Details</h2>
            <p>View the complete supplier information.</p>
        </div>

        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
            Back to Suppliers
        </a>
    </div>

    <div class="details-card">

        <div class="details-grid">

            <div class="detail-item">
                <span class="detail-label">Supplier Name</span>
                <div class="detail-value">
                    {{ $supplier->supplier_name }}
                </div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Contact Person</span>
                <div class="detail-value">
                    {{ $supplier->contact_person ?: 'Not provided' }}
                </div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Phone Number</span>
                <div class="detail-value">
                    {{ $supplier->phone ?: 'Not provided' }}
                </div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Email Address</span>
                <div class="detail-value">
                    {{ $supplier->email ?: 'Not provided' }}
                </div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Address</span>
                <div class="detail-value">
                    {{ $supplier->address ?: 'Not provided' }}
                </div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Associated Products</span>
                <div class="detail-value">
                    <span class="products-count">
                        {{ $supplier->products->count() }} Products
                    </span>
                </div>
            </div>

        </div>

        <div class="details-actions">
            <a href="{{ route('suppliers.edit', $supplier->id) }}"
               class="btn btn-primary">
                Edit Supplier
            </a>

            <a href="{{ route('suppliers.index') }}"
               class="btn btn-secondary">
                Back
            </a>
        </div>

    </div>

</div>

@endsection