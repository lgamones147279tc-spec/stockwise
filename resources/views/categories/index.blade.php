@extends('layouts.app')

@section('content')

<style>
    .category-page {
        padding: 20px;
    }

    .category-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .category-header h2 {
        margin: 0;
        font-weight: bold;
    }

    .category-table-container {
        width: 100%;
        overflow-x: auto;
        background: white;
        border-radius: 10px;
        border: 1px solid #dee2e6;
    }

    .category-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .category-table th,
    .category-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #dee2e6;
        text-align: left;
        vertical-align: middle;
    }

    .category-table th {
        background: #f1f4f9;
        font-weight: 700;
        color: #333;
        white-space: nowrap;
    }

    .category-table tbody tr:hover {
        background: #f8f9fa;
    }

    .category-name {
        font-weight: 600;
        min-width: 180px;
    }

    .category-description {
        min-width: 250px;
    }

    .product-count {
        background: #e0f2fe;
        color: #075985;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        display: inline-block;
    }

    .category-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .category-actions form {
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

    .category-alert {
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

    .pagination-container {
        margin-top: 20px;
    }
</style>

<div class="category-page">

    {{-- Page Header --}}
    <div class="category-header">
        <div>
            <h2>Category Management</h2>
            <p style="color: #6c757d; margin-top: 5px;">
                Manage your motor parts categories
            </p>
        </div>

        <a href="{{ route('categories.create') }}"
           class="btn btn-primary">
            + Add New Category
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="category-alert success-alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="category-alert error-alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="category-alert error-alert">
            <ul style="margin: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Category Table --}}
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

                        <td class="category-name">
                            {{ $category->category_name }}
                        </td>

                        <td class="category-description">
                            {{ $category->description ?: 'No description' }}
                        </td>

                        <td>
                            <span class="product-count">
                                {{ $category->products_count }}
                                {{ $category->products_count == 1 ? 'Product' : 'Products' }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="category-actions">

                                {{-- View --}}
                                <a href="{{ route('categories.show', $category->id) }}"
                                   class="action-btn view-btn">
                                    View
                                </a>

                                {{-- Edit --}}
                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="action-btn edit-btn">
                                    Edit
                                </a>

                                {{-- Delete --}}
                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this category?')">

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
                        <td colspan="5"
                            style="text-align: center; padding: 30px;">
                            No categories found. Add your first category.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="pagination-container">
        {{ $categories->links() }}
    </div>

</div>

@endsection