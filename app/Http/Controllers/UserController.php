<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::withCount('orders')->orderByDesc('id')->get();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'role'     => ['required', Rule::in(['Admin', 'Pelanggan'])],
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:1000',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function show(string $id): View
    {
        $user = User::with(['orders' => fn ($q) => $q->latest()])->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    public function edit(string $id): View
    {
        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if ($user->isAdmin() && $user->id !== Auth::id()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Akun Admin lain tidak dapat diubah sembarangan.');
        }

        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role'     => ['required', Rule::in(['Admin', 'Pelanggan'])],
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:1000',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($user->isAdmin() && $data['role'] !== 'Admin') {
            return back()
                ->withErrors(['role' => 'Role akun Admin tidak dapat diturunkan sembarangan.'])
                ->withInput();
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->isAdmin()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Akun Admin tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
