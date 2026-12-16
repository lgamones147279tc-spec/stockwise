@extends('layouts.app')

@section('title', 'Categories')
@section('page-heading', 'Category Management')
@section('page-description', 'Manage and organize your motor parts categories.')

@section('content')

<style>
    /* MAIN CONTAINER */
    .category-container {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    /* HEADER */
    .category-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .category-header h2 {
        color: #1e3a5f;
        font-size: 22px;
        font-weight: bold;
        margin: 0;
    }

    .category-header p {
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
    .category-alert {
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

    /* TABLE WRAPPER - ENTIRE TABLE SCROLLBAR */
    .category-table-container {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        border-radius: 8px;
        scrollbar-width: thin;
        scrollbar-color: #94a3b8 #e2e8f0;
    }

    .category-table-container::-webkit-scrollbar {
        height: 9px;
    }

    .category-table-container::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 10px;
    }

    .category-table-container::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 10px;
    }

    .category-table-container::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    /* TABLE */
    .category-table {
        width: 100%;
        min-width: 1000px;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .category-table th {
        background: #1e3a5f;
        color: white;
        padding: 13px;
        text-align: left;
        white-space: nowrap;
    }

    .category-table td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        color: #444;
        vertical-align: middle;
    }

    .category-table tbody tr:hover {
        background: #f8fafc;
    }

    /* COLUMN WIDTHS */
    .category-table th:nth-child(1),
    .category-table td:nth-child(1) {
        width: 70px;
    }

    .category-table th:nth-child(2),
    .category-table td:nth-child(2) {
        width: 220px;
    }

    .category-table th:nth-child(3),
    .category-table td:nth-child(3) {
        width: 350px;
    }

    .category-table th:nth-child(4),
    .category-table td:nth-child(4) {
        width: 150px;
    }

    .category-table th:nth-child(5),
    .category-table td:nth-child(5) {
        width: 210px;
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
    .category-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
        white-space: nowrap;
    }

    .category-actions form {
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
        .category-container {
            padding: 15px;
        }

        .category-header {
            align-items: flex-start;
        }

        .add-btn {
            display: inline-block;
        }
    }
</style>

<div class="category-container">

    {{-- HEADER --}}
    <div class="category-header">

        <div>
            <h2>Category List</h2>
            <p>View and manage all motor parts categories.</p>
        </div>

        <a href="{{ route('categories.create') }}"
           class="add-btn">
            + Add New Category
        </a>

    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="category-alert success-alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="category-alert error-alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="category-alert error-alert">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CATEGORY TABLE --}}
    <div class="category-table-container">

        <table class="category-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Products</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr>

                        <td>
                            {{ $categories->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $category->category_name }}
                        </td>

                        <td>
                            {{ $category->description ?: 'No description' }}
                        </td>

                        <td>
                            <span class="product-count">
                                {{ $category->products_count }}
                                {{ $category->products_count == 1 ? 'Product' : 'Products' }}
                            </span>
                        </td>

                        {{-- ACTIONS --}}
                        <td>

                            <div class="category-actions">

                                <a href="{{ route('categories.show', $category->id) }}"
                                   class="action-btn view-btn">
                                    View
                                </a>

                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="action-btn edit-btn">
                                    Edit
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this category?');">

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
                        <td colspan="5" class="empty-message">
                            No categories found. Add your first category.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="pagination-container">
        {{ $categories->links() }}
    </div>

</div>

@endsection