@extends('layouts.app')

@section('title', 'User Management')
@section('page-heading', 'User Management')
@section('page-description', 'Manage StockWise staff accounts.')

@section('content')

<style>
    .users-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .users-table th,
    .users-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        font-size: 14px;
    }

    .users-table th {
        background: #f8fafc;
        color: #475569;
    }

    .status-badge {
        background: #dcfce7;
        color: #166534;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
    }

    .btn-warning {
        background: #f59e0b;
        color: #1e293b;
    }

    .btn-danger {
        background: #dc2626;
        color: white;
    }

    .table-wrapper {
        overflow-x: auto;
    }
</style>

<div class="card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Staff Accounts</h2>
            <p class="text-muted">View and manage registered staff.</p>
        </div>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            + Add Staff
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table class="users-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Staff Name</th>
                    <th>Email Address</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>

                        <td>{{ $user->name }}</td>

                        <td>{{ $user->email }}</td>

                        <td>
                            <span class="status-badge">Staff</span>
                        </td>

                        <td>
                            <a href="{{ route('users.edit', $user->id) }}"
                               class="btn btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('users.destroy', $user->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Are you sure you want to delete this staff account?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:30px;">
                            No Staff accounts registered yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>

</div>

@endsection