@extends('layouts.app')

@section('title', 'Add Staff')
@section('page-heading', 'Add Staff Account')
@section('page-description', 'Register a new StockWise staff member.')

@section('content')

<div class="card">

    <h2 class="mb-3">Staff Information</h2>

    <p class="text-muted mb-4">
        Complete the information below to create a Staff account.
    </p>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul style="margin:10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="row">

            <div class="col-12 mb-3">
                <label class="form-label">Full Name</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       placeholder="Enter staff full name"
                       required>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Email Address</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       placeholder="Enter staff email"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Minimum 8 characters"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Confirm Password</label>

                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       placeholder="Confirm password"
                       required>
            </div>

        </div>

        <div class="alert alert-success">
            The account will automatically be assigned the Staff role.
        </div>

        <div class="d-flex" style="gap:10px;">
            <button type="submit" class="btn btn-primary">
                Create Staff Account
            </button>

            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection