@extends('layouts.app')

@section('title', 'Add Category')
@section('page-heading', 'Add Category')
@section('page-description', 'Create a new motor parts category.')

@section('content')

<style>
    .category-form-panel {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        max-width: 850px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    .category-form-panel h2 {
        color: #1e3a5f;
        font-size: 20px;
        margin-bottom: 10px;
    }

    .form-description {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 14px;
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 14px;
        color: #1e293b;
        background: #fff;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-control:focus {
        border-color: #1e3a5f;
        box-shadow: 0 0 0 3px rgba(30,58,95,.10);
    }

    textarea.form-control {
        min-height: 130px;
        resize: vertical;
    }

    .error-message {
        color: #dc2626;
        font-size: 13px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .form-btn {
        display: inline-block;
        padding: 12px 20px;
        border: none;
        border-radius: 7px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-save {
        background: #1e3a5f;
        color: white;
    }

    .btn-save:hover {
        background: #34577f;
    }

    .btn-cancel {
        background: #e2e8f0;
        color: #334155;
    }

    .btn-cancel:hover {
        background: #cbd5e1;
    }

    @media(max-width: 650px) {
        .category-form-panel {
            padding: 20px;
        }
    }
</style>

<div class="category-form-panel">

    <h2>Category Information</h2>

    <p class="form-description">
        Enter the details below to register a new product category.
    </p>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="category_name">Category Name</label>

            <input
                type="text"
                id="category_name"
                name="category_name"
                class="form-control"
                value="{{ old('category_name') }}"
                placeholder="Enter category name"
                maxlength="100"
                required
            >

            @error('category_name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                class="form-control"
                placeholder="Enter category description"
            >{{ old('description') }}</textarea>

            @error('description')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="form-btn btn-save">
                Save Category
            </button>

            <a href="{{ route('categories.index') }}" class="form-btn btn-cancel">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection