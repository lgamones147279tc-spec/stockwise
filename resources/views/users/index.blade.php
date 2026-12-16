@extends('layouts.app')

@section('title', 'User Management')
@section('page-heading', 'User Management')
@section('page-description', 'Manage StockWise staff accounts.')

@section('content')

<style>
    .users-container {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    .users-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .users-header h2 {
        margin: 0 0 5px;
        color: #1e293b;
        font-size: 22px;
        font-weight: 700;
    }

    .users-header p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .users-table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        border-radius: 8px;
    }

    .users-table-wrapper::-webkit-scrollbar {
        height: 9px;
    }

    .users-table-wrapper::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 10px;
    }

    .users-table-wrapper::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 10px;
    }

    .users-table-wrapper::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    .users-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .users-table th,
    .users-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .users-table th {
        background: #1e3a5f;
        color: #fff;
        font-weight: 600;
        white-space: nowrap;
    }

    .users-table tbody tr:hover {
        background: #f8fafc;
    }

    .users-table th:nth-child(1) { width: 7%; }
    .users-table th:nth-child(2) { width: 25%; }
    .users-table th:nth-child(3) { width: 32%; }
    .users-table th:nth-child(4) { width: 16%; }
    .users-table th:nth-child(5) { width: 20%; }

    .role-badge {
        display: inline-block;
        background: #dcfce7;
        color: #166534;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-add-user {
        background: #1e3a5f;
        color: #fff;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        display: inline-block;
        border: none;
    }

    .btn-add-user:hover {
        background: #f59e0b;
        color: #1e293b;
    }

    .btn-edit-user {
        background: #f59e0b;
        color: #1e293b;
        padding: 7px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 13px;
        display: inline-block;
        border: none;
    }

    .btn-delete-user {
        background: #dc2626;
        color: #fff;
        padding: 7px 12px;
        border-radius: 5px;
        font-size: 13px;
        border: none;
        cursor: pointer;
    }

    .btn-edit-user:hover {
        background: #d97706;
        color: #fff;
    }

    .btn-delete-user:hover {
        background: #b91c1c;
    }

    .user-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .user-actions form {
        margin: 0;
    }

    .users-empty {
        text-align: center !important;
        padding: 30px !important;
        color: #64748b;
    }

    @media (max-width: 600px) {
        .users-container {
            padding: 15px;
        }

        .users-header {
            align-items: flex-start;
        }
    }
</style>

<div class="users-container">

    <div class="users-header">
        <div>
            <h2>Staff Accounts</h2>
            <p>View and manage registered staff.</p>
        </div>

        <a href="{{ route('users.create') }}" class="btn-add-user">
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

    <div class="users-table-wrapper">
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
                        <td>
                            {{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}
                        </td>

                        <td>{{ $user->name }}</td>

                        <td>{{ $user->email }}</td>

                        <td>
                            <span class="role-badge">
                                {{ ucfirst($user->role ?? 'staff') }}
                            </span>
                        </td>

                        <td>
                            <div class="user-actions">
                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="btn-edit-user">
                                    Edit
                                </a>

                                <form action="{{ route('users.destroy', $user->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this staff account?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete-user">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="users-empty">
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