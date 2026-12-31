<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mda;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->with(['mda', 'roles'])->orderBy('name')->paginate(20),
            'roles' => Role::orderBy('label')->get(),
            'mdas' => Mda::active()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:10'],
            'role_id' => ['required', 'exists:roles,id'],
            'mda_id' => ['nullable', 'exists:mdas,id'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'mda_id' => $data['mda_id'] ?? null,
            'is_active' => true,
        ]);

        $user->roles()->sync([$data['role_id']]);
        $audit->log('user.created', $user, null, ['email' => $user->email]);

        return back()->with('status', 'Staff user created.');
    }

    public function toggleActive(User $user, AuditLogger $audit): RedirectResponse
    {
        $before = ['is_active' => $user->is_active];
        $user->update(['is_active' => ! $user->is_active]);
        $audit->log('user.status_toggled', $user, $before, ['is_active' => $user->is_active]);

        return back()->with('status', 'User account status updated.');
    }
}
