<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Form Register & Login
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses Registrasi User
    public function register(Request $request)
    {
        $credentials = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users|alpha_dash',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'username.unique'     => 'Username sudah digunakan, cari yang lain.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan underscore.',
            'email.unique'        => 'Email sudah terdaftar.',
            'password.confirmed'  => 'Konfirmasi password tidak cocok.'
        ]);

        $user = User::create([
            'name'     => $credentials['name'],
            'username' => strtolower($credentials['username']),
            'email'    => strtolower($credentials['email']),
            'password' => Hash::make($credentials['password']),
        ]);

        // Otomatis login setelah registrasi
        Auth::login($user);

        return redirect()->route('warehouse.index');
    }

    // Proses Login (Username ATAU Email)
    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        // Cek apakah input 'login' berupa email atau username
        $fieldType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Siapkan kredensial untuk dicoba oleh Auth::attempt
        $credentials = [
            $fieldType => strtolower($request->login),
            'password'  => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regenerasi session untuk keamanan (mencegah session fixation attack)
            $request->session()->regenerate();

            return redirect()->intended(route('warehouse.index'));
        }

        return back()->withErrors([
            'login' => 'Username/Email atau password salah.',
        ])->onlyInput('login');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}