<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['role', 'cabang'])->latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();
        $cabangs = Cabang::orderBy('nama')->get();

        return view('users.create', compact('roles', 'cabangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role_id' => ['required', 'exists:roles,id'],
            'cabang_id' => ['nullable', 'exists:cabangs,id'],
        ]);

        $role = Role::findOrFail($validated['role_id']);

        if ($role->name !== 'admin' && empty($validated['cabang_id'])) {
            return back()->withErrors(['cabang_id' => 'Cabang wajib diisi untuk role ini.'])->withInput();
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id'],
            'cabang_id' => $role->name === 'admin' ? null : $validated['cabang_id'],
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        $cabangs = Cabang::orderBy('nama')->get();

        return view('users.edit', compact('user', 'roles', 'cabangs'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'role_id' => ['required', 'exists:roles,id'],
            'cabang_id' => ['nullable', 'exists:cabangs,id'],
        ]);

        $role = Role::findOrFail($validated['role_id']);

        if ($role->name !== 'admin' && empty($validated['cabang_id'])) {
            return back()->withErrors(['cabang_id' => 'Cabang wajib diisi untuk role ini.'])->withInput();
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role_id = $validated['role_id'];
        $user->cabang_id = $role->name === 'admin' ? null : $validated['cabang_id'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
