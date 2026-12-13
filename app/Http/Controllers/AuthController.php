<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'Admin') {
                return redirect('/admin')
                    ->with('success', 'Login berhasil!');
            }

            if ($user->role === 'Pelanggan') {
                return redirect('/')
                    ->with('success', 'Login berhasil!');
            }

            Auth::logout();

            return back()->with('error', 'Role tidak dikenali.');
        }

        return back()
            ->with('error', 'Email atau password salah.')
            ->withInput($request->only('email'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'Pelanggan',
        ]);

        // Kirim email sambutan
        $user->notify(new WelcomeUser());

        return redirect('/auth')
            ->with('success', 'Registrasi berhasil! Silakan cek email Anda.');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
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
            }

            Auth::login($user);

            request()->session()->regenerate();

            if ($user->role === 'Admin') {
                return redirect('/admin')->with('success', 'Login dengan Google berhasil!');
            }

            if ($user->role === 'Pelanggan') {
                return redirect('/')->with('success', 'Login dengan Google berhasil!');
            }

            Auth::logout();

            return redirect('/auth')->with('error', 'Role tidak dikenali.');

        } catch (\Exception $e) {
            return redirect('/auth')
                ->with('error', 'Login dengan Google gagal. Silakan coba lagi.');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/auth')
            ->with('success', 'Berhasil logout.');
    }
}
