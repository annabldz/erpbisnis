<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-users');

        $users = User::orderBy('name')->get();

        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('manage-users');

        $data = $request->validate([
            'role' => ['required', 'in:superadmin,admin,staff'],
        ]);

        if ($user->id === $request->user()->id && $data['role'] !== 'superadmin') {
            return back()->with('error', 'You cannot demote yourself');
        }

        if ($data['role'] === 'superadmin' && ! $request->user()->isSuperadmin()) {
            abort(403, 'Only a superadmin can assign superadmin role');
        }

        $user->update(['role' => $data['role']]);
        $this->logAction('role-change', 'user', $user->id, ['role' => $data['role']]);

        return back()->with('success', 'Role updated');
    }
}
