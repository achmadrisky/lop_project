<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;  

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->latest();

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('nik', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik'                => ['required', 'string', 'max:20', 'unique:users,nik'],
            'name'               => ['required', 'string', 'max:100'],
            'email'              => ['required', 'email', 'max:100', 'unique:users,email'],
            'role'               => ['required', 'in:admin,am,user'],
            'password'           => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'telegram_chat_id'   => ['nullable', 'string', 'max:50'],
            'telegram_username'  => ['nullable', 'string', 'max:100'],
        ], [
            'nik.unique'         => 'NIK sudah terdaftar.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $validated['password']  = Hash::make($validated['password']);
        $validated['is_active'] = true;

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', "User {$validated['name']} berhasil ditambahkan.");
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nik'                => ['required', 'string', 'max:20', "unique:users,nik,{$user->id}"],
            'name'               => ['required', 'string', 'max:100'],
            'email'              => ['required', 'email', 'max:100', "unique:users,email,{$user->id}"],
            'role'               => ['required', 'in:admin,am,user'],
            'telegram_chat_id'   => ['nullable', 'string', 'max:50'],
            'telegram_username'  => ['nullable', 'string', 'max:100'],
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Password::min(8)->letters()->numbers()],
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        if ($user->id === Auth::id() && $validated['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Anda tidak bisa mengubah role akun sendiri.']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', "Data user {$user->name} berhasil diperbarui.");
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $nama = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User {$nama} berhasil dihapus.");
    }

    public function toggleActive(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$status}.");
    }
}