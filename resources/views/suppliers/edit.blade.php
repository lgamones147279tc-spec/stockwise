@extends('layouts.app')

@section('title', 'Edit Supplier')
@section('page-heading', 'Edit Supplier')
@section('page-description', 'Update your supplier information.')

@section('content')

<style>
    .supplier-form-panel {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        max-width: 850px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    .supplier-form-panel h2 {
        color: #1e3a5f;
        font-size: 20px;
        margin-bottom: 10px;
    }

    .form-description {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 25px;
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
        .supplier-form-panel {
            padding: 20px;
        }
    }
</style>

<div class="supplier-form-panel">

    <h2>Supplier Information</h2>

    <p class="form-description">
        Update the supplier's contact and business information below.
    </p>

    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('suppliers._form')

        <div class="form-actions">
            <button type="submit" class="form-btn btn-save">
                Update Supplier
            </button>

            <a href="{{ route('suppliers.index') }}" class="form-btn btn-cancel">
                Cancel
            </a>
        </div>
    </form>

</div>

@endsection