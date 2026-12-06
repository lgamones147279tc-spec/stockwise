<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    // Display all Staff accounts
    public function index(): View
    {
        $users = User::where('role', 'staff')
            ->latest()
            ->paginate(10);

        return view('users.index', compact('users'));
    }

    // Show create Staff form
    public function create(): View
    {
        return view('users.create');
    }

    // Save new Staff account
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'staff',
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Staff account created successfully!');
    }

    // Show edit Staff form
    public function edit(User $user): View
    {
        abort_unless($user->role === 'staff', 404);

        return view('users.edit', compact('user'));
    }

    // Update Staff account
    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'staff', 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Staff account updated successfully!');
    }

    // Delete Staff account
    public function destroy(User $user): RedirectResponse
    {
        abort_unless($user->role === 'staff', 404);

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Staff account deleted successfully!');
    }
}