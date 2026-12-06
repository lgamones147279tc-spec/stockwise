@extends('layouts.app')

@section('title', 'Edit Staff')
@section('page-heading', 'Edit Staff Account')
@section('page-description', 'Update staff account information.')

@section('content')

<div class="card">

    <h2 class="mb-3">Update Staff Information</h2>

    <p class="text-muted mb-4">
        Update the staff member's name, email, or password.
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

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-12 mb-3">
                <label class="form-label">Full Name</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $user->name) }}"
                       required>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Email Address</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email', $user->email) }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">New Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Leave blank to keep current password">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Confirm New Password</label>

                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       placeholder="Confirm new password">
            </div>

        </div>

        <div class="alert alert-success">
            Leave both password fields blank if you do not want to change the password.
        </div>

        <div class="d-flex" style="gap:10px;">
            <button type="submit" class="btn btn-primary">
                Save Changes
            </button>

            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection