<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $user = Auth::user();

        return view('guest.profile', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string|max:1000',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required'       => 'Nama wajib diisi.',
            'email.required'      => 'Email wajib diisi.',
            'email.email'         => 'Format email tidak valid.',
            'email.unique'        => 'Email sudah digunakan oleh akun lain.',
            'profile_photo.image' => 'File foto profil harus berupa gambar.',
            'profile_photo.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'profile_photo.max'   => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $updateData = [
            'name'    => trim($validated['name']),
            'email'   => strtolower(trim($validated['email'])),
            'phone'   => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ];

        // Single File Upload untuk foto profil
        if ($request->hasFile('profile_photo')) {
            $this->deleteStoredPhoto($user->profile_photo);
            $updateData['profile_photo'] = $request->file('profile_photo')
                ->store('profiles', 'public');
        }

        $user->update($updateData);

        return redirect()->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.min'              => 'Password baru minimal 8 karakter.',
            'password.confirmed'        => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Password lama tidak sesuai.'])
                ->with('password_tab', true);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profile.edit')
            ->with('success', 'Password berhasil diubah.');
    }

    public function destroyPhoto(): RedirectResponse
    {
        $user = Auth::user();

        if ($user->profile_photo) {
            $this->deleteStoredPhoto($user->profile_photo);
            $user->update(['profile_photo' => null]);

            return redirect()->route('profile.edit')
                ->with('success', 'Foto profil berhasil dihapus.');
        }

        return redirect()->route('profile.edit')
            ->with('error', 'Tidak ada foto profil yang tersimpan.');
    }

    private function deleteStoredPhoto(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
