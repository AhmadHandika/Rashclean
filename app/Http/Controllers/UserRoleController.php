<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserRoleController extends Controller
{
    public function index(Request $request)
    {
        $users = User::select('id', 'name', 'email', 'role', 'created_at')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderByRaw("FIELD(role, 'super_admin', 'admin', 'customer')")
            ->paginate(10);

        return view('superadmin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', Rule::in(['admin', 'customer'])],
        ]);

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Role Super Admin tidak dapat diubah.');
        }

        $user->update(['role' => $request->role]);

        return back()->with('success', "Role {$user->name} berhasil diubah menjadi {$request->role}.");
    }

    public function promote(User $user)
    {
        if ($user->isSuperAdmin()) {
            return back()->with('error', 'User sudah Super Admin.');
        }

        if ($user->isAdmin()) {
            return back()->with('error', 'User sudah Admin.');
        }

        $user->update(['role' => User::ROLE_ADMIN]);

        return back()->with('success', "{$user->name} berhasil dipromosikan menjadi Admin.");
    }

    public function demote(User $user)
    {
        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Super Admin tidak dapat diturunkan.');
        }

        if ($user->isCustomer()) {
            return back()->with('error', 'User sudah Customer.');
        }

        $user->update(['role' => User::ROLE_CUSTOMER]);

        return back()->with('success', "{$user->name} berhasil diturunkan menjadi Customer.");
    }
}
