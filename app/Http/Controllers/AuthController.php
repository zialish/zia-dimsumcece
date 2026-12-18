<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return $this->redirectByRole(Auth::user(), 'Login berhasil!');
        }

        return back()
            ->with('error', 'Email atau password salah.')
            ->withInput($request->only('email'));
    }

    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'     => trim($request->name),
            'email'    => strtolower(trim($request->email)),
            'password' => Hash::make($request->password),
            'role'     => 'Pelanggan',
        ]);

        try {
            $user->notify(new WelcomeUser());
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email sambutan: ' . $e->getMessage());

            return redirect('/auth')
                ->with('success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
        }

        return redirect('/auth')
            ->with('success', 'Registrasi berhasil! Email sambutan telah dikirim, silakan login.');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (! $user) {
                $user = User::create([
                    'name'     => $googleUser->getName() ?? $googleUser->getNickname() ?? 'Pengguna Google',
                    'email'    => $googleUser->getEmail(),
                    'password' => Hash::make(Str::random(32)),
                    'role'     => 'Pelanggan',
                ]);

                try {
                    $user->notify(new WelcomeUser());
                } catch (\Throwable $e) {
                    Log::error('Gagal mengirim email sambutan Google OAuth: ' . $e->getMessage());
                }
            }

            Auth::login($user);
            request()->session()->regenerate();

            return $this->redirectByRole($user, 'Login dengan Google berhasil!');
        } catch (\Throwable $e) {
            Log::error('Google OAuth callback gagal: ' . $e->getMessage());

            return redirect('/auth')
                ->with('error', 'Login dengan Google gagal. Silakan coba lagi.');
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/auth')
            ->with('success', 'Berhasil logout.');
    }

    protected function redirectByRole(User $user, string $message): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->intended('/admin')
                ->with('success', $message);
        }

        if ($user->isPelanggan()) {
            return redirect()->intended('/')
                ->with('success', $message);
        }

        Auth::logout();

        return redirect('/auth')
            ->with('error', 'Role akun tidak dikenali. Hubungi administrator.');
    }
}
