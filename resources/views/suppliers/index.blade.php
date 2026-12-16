@extends('layouts.app')

@section('title', 'Suppliers')
@section('page-heading', 'Supplier Management')
@section('page-description', 'Manage and monitor your motor parts suppliers.')

@section('content')

<style>
    /* MAIN CONTAINER */
    .supplier-container {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    /* HEADER */
    .supplier-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .supplier-header h2 {
        color: #1e3a5f;
        font-size: 22px;
        font-weight: bold;
        margin: 0;
    }

    .supplier-header p {
        color: #64748b;
        font-size: 14px;
        margin-top: 5px;
    }

    /* ADD BUTTON */
    .add-btn {
        background: #1e3a5f;
        color: white;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.2s;
    }

    .add-btn:hover {
        background: #f59e0b;
        color: #fff;
    }

    /* ALERTS */
    .supplier-alert {
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 15px;
    }

    .success-alert {
        background: #dcfce7;
        color: #166534;
    }

    .error-alert {
        background: #fee2e2;
        color: #991b1b;
    }

    /* SEARCH */
    .search-container {
        margin-bottom: 22px;
    }

    .search-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 220px;
        padding: 12px 15px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 14px;
        outline: none;
    }

    .search-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(37,99,235,.1);
    }

    .search-btn {
        background: #1e3a5f;
        color: white;
        padding: 11px 20px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        font-weight: bold;
    }

    .search-btn:hover {
        background: #34577f;
    }

    .clear-btn {
        background: #e2e8f0;
        color: #334155;
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: bold;
    }

    .clear-btn:hover {
        background: #cbd5e1;
        color: #1e293b;
    }

    .search-info {
        color: #64748b;
        font-size: 13px;
        margin-top: 10px;
    }

    /* TABLE WRAPPER - ENTIRE TABLE SCROLLBAR */
    .supplier-table-container {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        border-radius: 8px;
        scrollbar-width: thin;
        scrollbar-color: #94a3b8 #e2e8f0;
    }

    .supplier-table-container::-webkit-scrollbar {
        height: 9px;
    }

    .supplier-table-container::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 10px;
    }

    .supplier-table-container::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 10px;
    }

    .supplier-table-container::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    /* SUPPLIER TABLE */
    .supplier-table {
        width: 100%;
        min-width: 1200px;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .supplier-table th {
        background: #1e3a5f;
        color: white;
        padding: 13px;
        text-align: left;
        white-space: nowrap;
    }

    .supplier-table td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        color: #444;
        vertical-align: middle;
    }

    .supplier-table tbody tr:hover {
        background: #f8fafc;
    }

    /* COLUMN WIDTHS */
    .supplier-table th:nth-child(1),
    .supplier-table td:nth-child(1) {
        width: 70px;
    }

    .supplier-table th:nth-child(2),
    .supplier-table td:nth-child(2) {
        width: 200px;
    }

    .supplier-table th:nth-child(3),
    .supplier-table td:nth-child(3) {
        width: 180px;
    }

    .supplier-table th:nth-child(4),
    .supplier-table td:nth-child(4) {
        width: 150px;
    }

    .supplier-table th:nth-child(5),
    .supplier-table td:nth-child(5) {
        width: 220px;
    }

    .supplier-table th:nth-child(6),
    .supplier-table td:nth-child(6) {
        width: 150px;
    }

    .supplier-table th:nth-child(7),
    .supplier-table td:nth-child(7) {
        width: 230px;
    }

    /* PRODUCT COUNT */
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

    /* ACTION BUTTONS */
    .supplier-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
        white-space: nowrap;
    }

    .supplier-actions form {
        margin: 0;
        display: inline;
    }

    .action-btn {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        font-size: 12px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        flex-shrink: 0;
    }

    .view-btn {
        background: #2563eb;
    }

    .edit-btn {
        background: #f59e0b;
    }

    .delete-btn {
        background: #dc2626;
    }

    .view-btn:hover {
        background: #1d4ed8;
        color: white;
    }

    .edit-btn:hover {
        background: #d97706;
        color: white;
    }

    .delete-btn:hover {
        background: #b91c1c;
        color: white;
    }

    /* EMPTY MESSAGE */
    .empty-message {
        text-align: center;
        padding: 30px !important;
        color: #777 !important;
    }

    /* PAGINATION */
    .pagination-container {
        margin-top: 20px;
    }

    /* MOBILE */
    @media(max-width: 600px) {
        .supplier-container {
            padding: 15px;
        }

        .search-form {
            flex-direction: column;
        }

        .search-input,
        .search-btn,
        .clear-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="supplier-container">

    {{-- HEADER --}}
    <div class="supplier-header">

        <div>
            <h2>Supplier List</h2>
            <p>View and manage all registered motor parts suppliers.</p>
        </div>

        <a href="{{ route('suppliers.create') }}"
           class="add-btn">
            + Add New Supplier
        </a>

    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="supplier-alert success-alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="supplier-alert error-alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="supplier-alert error-alert">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SUPPLIER SEARCH --}}
    <div class="search-container">

        <form action="{{ route('suppliers.index') }}"
              method="GET"
              class="search-form">

            <input
                type="text"
                name="search"
                class="search-input"
                placeholder="Search supplier name, contact, phone..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="search-btn">
                Search
            </button>

            @if(request('search'))
                <a href="{{ route('suppliers.index') }}"
                   class="clear-btn">
                    Clear
                </a>
            @endif

        </form>

        @if(request('search'))
            <p class="search-info">
                Search results for:
                <strong>{{ request('search') }}</strong>
                — {{ $suppliers->total() }} supplier(s) found.
            </p>
        @else
            <p class="search-info">
                Showing {{ $suppliers->total() }} registered supplier(s).
            </p>
        @endif

    </div>

    {{-- SUPPLIER TABLE --}}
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

                        <td>
                            {{ $supplier->supplier_name }}
                        </td>

                        <td>
                            {{ $supplier->contact_person ?: 'Not provided' }}
                        </td>

                        <td>
                            {{ $supplier->phone ?: 'Not provided' }}
                        </td>

                        <td>
                            {{ $supplier->email ?: 'Not provided' }}
                        </td>

                        <td>
                            <span class="product-count">
                                {{ $supplier->products_count }}
                                {{ $supplier->products_count == 1 ? 'Product' : 'Products' }}
                            </span>
                        </td>

                        {{-- ACTIONS --}}
                        <td>

                            <div class="supplier-actions">

                                <a href="{{ route('suppliers.show', $supplier->id) }}"
                                   class="action-btn view-btn">
                                    View
                                </a>

                                <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                   class="action-btn edit-btn">
                                    Edit
                                </a>

                                <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this supplier?');">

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
                        <td colspan="7" class="empty-message">

                            @if(request('search'))
                                No suppliers found matching "{{ request('search') }}".
                            @else
                                No suppliers found. Add your first supplier.
                            @endif

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="pagination-container">
        {{ $suppliers->appends(request()->query())->links() }}
    </div>

</div>

@endsection