<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        // Jika sudah login → ke home
        if (Auth::check()) {
            return redirect()->route('app.home');
        }

        return view('pages.auth.login');
    }

    public function register()
    {
        // Jika sudah login → ke home
        if (Auth::check()) {
            return redirect()->route('app.home');
        }

        return view('pages.auth.register');
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        // Redirect ke login dengan pesan sukses
        return redirect()->route('auth.login')->with('success', 'Anda berhasil logout!');
    }
}
