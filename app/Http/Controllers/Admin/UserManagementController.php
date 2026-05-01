<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index()
    {
        $admins = User::whereIn('role', ['admin', 'super_admin'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.users.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:admin,super_admin',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Administrateur créé avec succès.');
    }

    public function edit(User $user)
    {
        // Empêcher de modifier un autre super_admin (sauf soi-même)
        if ($user->role === 'super_admin' && $user->id !== auth()->id()) {
            abort(403, 'Vous ne pouvez pas modifier un autre Super Admin.');
        }

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Empêcher de modifier un autre super_admin (sauf soi-même)
        if ($user->role === 'super_admin' && $user->id !== auth()->id()) {
            abort(403, 'Vous ne pouvez pas modifier un autre Super Admin.');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ];

        // Seul un super_admin peut changer le rôle
        if (auth()->user()->role === 'super_admin') {
            $rules['role'] = 'required|in:admin,super_admin';
        }

        // Mot de passe optionnel lors de la mise à jour
        if ($request->filled('password')) {
            $rules['password'] = 'min:8|confirmed';
        }

        $validated = $request->validate($rules);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (auth()->user()->role === 'super_admin' && isset($validated['role'])) {
            $user->role = $validated['role'];
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Administrateur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        // Empêcher de supprimer soi-même
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // Empêcher de supprimer un super_admin
        if ($user->role === 'super_admin') {
            abort(403, 'Les Super Admin ne peuvent pas être supprimés.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Administrateur supprimé avec succès.');
    }
}
