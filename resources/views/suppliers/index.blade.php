@extends('layouts.app')

@section('content')

<style>
    .supplier-page {
        padding: 20px;
    }

    .supplier-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .supplier-header h2 {
        margin: 0;
        font-weight: bold;
    }

    .supplier-table-container {
        width: 100%;
        overflow-x: auto;
        background: white;
        border-radius: 10px;
        border: 1px solid #dee2e6;
    }

    .supplier-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .supplier-table th,
    .supplier-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #dee2e6;
        text-align: left;
        vertical-align: middle;
    }

    .supplier-table th {
        background: #f1f4f9;
        font-weight: 700;
        color: #333;
        white-space: nowrap;
    }

    .supplier-table tbody tr:hover {
        background: #f8f9fa;
    }

    .supplier-name {
        font-weight: 600;
        min-width: 180px;
    }

    .supplier-contact {
        min-width: 150px;
    }

    .supplier-email {
        min-width: 190px;
    }

    .product-count {
        background: #e0f2fe;
        color: #075985;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        display: inline-block;
        white-space: nowrap;
    }

    .supplier-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .supplier-actions form {
        margin: 0;
    }

    .action-btn {
        display: inline-block;
        padding: 8px 13px;
        border-radius: 5px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        color: white;
    }

    .view-btn {
        background: #198754;
    }

    .view-btn:hover {
        background: #146c43;
        color: white;
    }

    .edit-btn {
        background: #0d6efd;
    }

    .edit-btn:hover {
        background: #0b5ed7;
        color: white;
    }

    .delete-btn {
        background: #dc3545;
    }

    .delete-btn:hover {
        background: #bb2d3b;
    }

    .supplier-alert {
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    .success-alert {
        background: #d1e7dd;
        color: #0f5132;
    }

    .error-alert {
        background: #f8d7da;
        color: #842029;
    }

    .search-form {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .search-form input {
        width: 300px;
        max-width: 100%;
        padding: 9px 12px;
        border: 1px solid #ced4da;
        border-radius: 5px;
        outline: none;
    }

    .search-btn {
        background: #0d6efd;
        color: white;
        border: none;
        padding: 9px 16px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 600;
    }

    .clear-btn {
        background: #6c757d;
        color: white;
        padding: 9px 16px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
    }

    .pagination-container {
        margin-top: 20px;
    }
</style>

<div class="supplier-page">

    {{-- Page Header --}}
    <div class="supplier-header">
        <div>
            <h2>Supplier Management</h2>
            <p style="color: #6c757d; margin-top: 5px;">
                Manage your motor parts suppliers
            </p>
        </div>

        <a href="{{ route('suppliers.create') }}"
           class="btn btn-primary">
            + Add New Supplier
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="supplier-alert success-alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="supplier-alert error-alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="supplier-alert error-alert">
            <ul style="margin: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Search Supplier --}}
    <form action="{{ route('suppliers.index') }}"
          method="GET"
          class="search-form">

        <input type="text"
               name="search"
               placeholder="Search supplier name, contact, phone..."
               value="{{ request('search') }}">

        <button type="submit" class="search-btn">
            Search
        </button>

        <a href="{{ route('suppliers.index') }}"
           class="clear-btn">
            Clear
        </a>

    </form>

    {{-- Supplier Table --}}
    <div class="supplier-table-container">

        <table class="supplier-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Supplier Name</th>
                    <th>Contact Person</th>
                    <th>Phone Number</th>
                    <th>Email Address</th>
                    <th>Products</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($suppliers as $supplier)

                    <tr>

                        <td>
                            {{ $suppliers->firstItem() + $loop->index }}
                        </td>

                        <td class="supplier-name">
                            {{ $supplier->supplier_name }}
                        </td>

                        <td class="supplier-contact">
                            {{ $supplier->contact_person ?: 'Not provided' }}
                        </td>

                        <td>
                            {{ $supplier->phone ?: 'Not provided' }}
                        </td>

                        <td class="supplier-email">
                            {{ $supplier->email ?: 'Not provided' }}
                        </td>

                        <td>
                            <span class="product-count">
                                {{ $supplier->products_count }}
                                {{ $supplier->products_count == 1 ? 'Product' : 'Products' }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="supplier-actions">

                                {{-- View --}}
                                <a href="{{ route('suppliers.show', $supplier->id) }}"
                                   class="action-btn view-btn">
                                    View
                                </a>

                                {{-- Edit --}}
                                <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                   class="action-btn edit-btn">
                                    Edit
                                </a>

                                {{-- Delete --}}
                                <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this supplier?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-btn delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                            style="text-align: center; padding: 30px;">

                            @if(request('search'))
                                No suppliers found matching your search.
                            @else
                                No suppliers found. Add your first supplier.
                            @endif

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="pagination-container">
        {{ $suppliers->links() }}
    </div>

</div>

@endsection