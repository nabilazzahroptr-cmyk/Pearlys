<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'superadmin') {
            return redirect()->route('superadmin.dashboard');
        }
        return view('superadmin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (Auth::user()->role !== 'superadmin') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors(['email' => 'Akses ditolak! Portal ini khusus untuk role Super Admin. Akun Seller/Customer tidak diizinkan masuk.'])
                    ->onlyInput('email');
            }

            $request->session()->regenerate();
            return redirect()->route('superadmin.dashboard')->with('success', 'Selamat datang di Pearlys Super Admin Console.');
        }

        return back()->withErrors(['email' => 'Email atau password Super Admin tidak valid.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('superadmin.login')->with('success', 'Anda telah keluar dari Konsol Super Admin.');
    }
}