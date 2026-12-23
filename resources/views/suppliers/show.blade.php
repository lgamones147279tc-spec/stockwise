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
        color: #1e3a5f;
        margin-bottom: 5px;
        font-weight: 700;
    }

    .page-heading p {
        color: #777;
        font-size: 14px;
        margin-bottom: 0;
    }

    .details-card {
        background: #ffffff;
        padding: 28px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px;
    }

    .detail-item {
        border-bottom: 1px solid #eeeeee;
        padding-bottom: 15px;
        min-width: 0;
    }

    .detail-label {
        display: block;
        color: #777777;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .detail-value {
        color: #263445;
        font-size: 15px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .products-count {
        display: inline-block;
        background: #e8f0ff;
        color: #2563eb;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        transition: background 0.2s ease;
        border: none;
    }

    .btn-primary {
        background: #1e3a5f;
        color: #ffffff;
    }

    .btn-primary:hover {
        background: #162d4a;
        color: #ffffff;
    }

    .btn-secondary {
        background: #e5e7eb;
        color: #333333;
    }

    .btn-secondary:hover {
        background: #d1d5db;
        color: #333333;
    }

    .details-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    @media (max-width: 600px) {
        .details-card {
            padding: 20px;
        }

        .details-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .details-actions {
            flex-direction: column;
        }

        .details-actions .btn {
            width: 100%;
        }

        .page-heading {
            align-items: flex-start;
        }

        .page-heading > a {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="supplier-details-page">

    <!-- Page Heading -->
    <div class="page-heading">
        <div>
            <h2>Supplier Details</h2>
            <p>View the complete supplier information.</p>
        </div>

        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
            Back to Suppliers
        </a>
    </div>

    <!-- Supplier Details Card -->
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

        <!-- Action Buttons -->
        <div class="details-actions">

            @if(auth()->user()?->role === 'admin')
                <a href="{{ route('suppliers.edit', $supplier->id) }}"
                   class="btn btn-primary">
                    Edit Supplier
                </a>
            @endif

            <a href="{{ route('suppliers.index') }}"
               class="btn btn-secondary">
                Back to Suppliers
            </a>

        </div>

    </div>

</div>

@endsection