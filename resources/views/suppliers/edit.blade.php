@extends('layouts.app')

@section('title', 'Edit Supplier')
@section('page-heading', 'Edit Supplier')
@section('page-description', 'Update your supplier information.')

@section('content')

<style>
    .supplier-container {
        max-width: 1050px;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }

    .supplier-container h3 {
        color: #1e3a5f;
        font-size: 18px;
        margin-bottom: 25px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 20px;
    }

    .form-group {
        margin-bottom: 20px;
        min-width: 0;
    }

    .form-group.full {
        grid-column: span 2;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 9px;
        color: #334155;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 14px;
        outline: none;
        background: #fff;
        color: #1e293b;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(37,99,235,.1);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .required {
        color: #dc2626;
    }

    .error-text {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 14px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 10px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .btn {
        display: inline-block;
        padding: 12px 22px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        text-align: center;
        transition: .2s;
    }

    .btn-primary {
        background: #1e3a5f;
        color: #fff;
    }

    .btn-primary:hover {
        background: #34577f;
        color: #fff;
    }

    .btn-secondary {
        background: #e2e8f0;
        color: #334155;
    }

    .btn-secondary:hover {
        background: #cbd5e1;
        color: #1e293b;
    }

    @media(max-width: 650px) {
        .supplier-container {
            padding: 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: span 1;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions .btn {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="supplier-container">

    <h3>Supplier Information</h3>

    @if($errors->any())
        <div class="alert-error">
            <strong>Please correct the following errors:</strong>

            <ul style="margin: 10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('suppliers._form')

        <div class="form-actions">

            <a href="{{ route('suppliers.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Update Supplier
            </button>

        </div>

    </form>

</div>

@endsection