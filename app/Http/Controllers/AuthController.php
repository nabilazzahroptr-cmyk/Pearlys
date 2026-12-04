<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};
use Illuminate\Support\Str;
use App\Models\{User, Store, AppNotification};

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login', ['initialTab' => 'login']);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $role = Auth::user()->role;

            return match ($role) {
                'superadmin' => redirect()->route('superadmin.dashboard')->with('success', 'Selamat datang, Super Admin Pearlys!'),
                'reseller'   => redirect()->route('reseller.dashboard')->with('success', 'Selamat datang di Dashboard Reseller Pearlys!'),
                default      => redirect()->route('home')->with('success', 'Berhasil login. Selamat berbelanja di Pearlys!'),
            };
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput($request->only('email', 'auth_mode'));
    }

    public function showRegister()
    {
        return view('auth.login', ['initialTab' => 'register']);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'nullable|string|max:120',
            'phone'    => 'required|string|max:20',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $autoName = Str::title(str_replace(['.', '_'], ' ', Str::before($data['email'], '@')));

        $user = User::create([
            'name'     => !empty($data['name']) ? $data['name'] : $autoName,
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => Hash::make($data['password']),
            'role'     => 'customer',
        ]);

        Auth::login($user);
        return redirect()->route('home')->with('success', 'Registrasi berhasil! Selamat datang di Pearlys.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah keluar dari akun.');
    }

    public function showResellerRegister()
    {
        $existingStore = Auth::check()
            ? Store::where('user_id', Auth::id())->first()
            : null;
        $categories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();

        return view('auth.register-reseller', compact('existingStore', 'categories'));
    }

    public function submitResellerRegister(Request $request)
    {
        $isLogged = Auth::check();

        $rules = [
            'business_name' => 'required|string|max:150',
            'store_name'    => 'required|string|max:150',
            'category_name' => 'required|string|max:100',
            'store_phone'   => 'required|string|max:20',
            'province'      => 'required|string|max:100',
            'city'          => 'required|string|max:100',
            'description'   => 'required|string',
            'address'       => 'required|string',
            'ktp_photo'     => 'nullable|image|max:4096',
            'store_photo'   => 'nullable|image|max:4096',
            'business_doc'  => 'nullable|file|max:4096',
            'other_doc'     => 'nullable|file|max:4096',
            'agree_docs'    => 'accepted',
        ];

        if (!$isLogged) {
            $rules['name']     = 'required|string|max:120';
            $rules['email']    = 'required|email|unique:users,email';
            $rules['phone']    = 'required|string|max:20';
            $rules['password'] = 'required|min:6|confirmed';
        }

        $data = $request->validate($rules);

        if (!$isLogged) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'phone'    => $data['phone'],
                'password' => Hash::make($data['password']),
                'role'     => 'customer',
            ]);
            Auth::login($user);
        } else {
            $user = User::findOrFail(Auth::id());
        }

        $storeData = [
            'business_name' => $data['business_name'],
            'store_name'    => $data['store_name'],
            'category_name' => $data['category_name'],
            'phone'         => $data['store_phone'],
            'province'      => $data['province'],
            'city'          => $data['city'],
            'description'   => $data['description'],
            'address'       => $data['address'],
            'status'        => 'pending',
            'status_reason' => null,
        ];

        foreach (['ktp_photo', 'store_photo', 'business_doc', 'other_doc'] as $fileField) {
            if ($request->hasFile($fileField)) {
                $storeData[$fileField] = $request->file($fileField)->store('umkm_docs', 'public');
            }
        }

        Store::updateOrCreate(['user_id' => $user->id], $storeData);

        foreach (User::where('role', 'superadmin')->get() as $admin) {
            AppNotification::send(
                $admin->id,
                'Pendaftaran / Pembaruan UMKM',
                "Toko {$data['store_name']} ({$data['business_name']}) menunggu verifikasi.",
                'umkm',
                route('superadmin.umkm')
            );
        }

        return redirect()->route('reseller.register')
            ->with('success', 'Pendaftaran reseller berhasil dikirim! Toko Anda sedang ditinjau oleh Super Admin.');
    }
}