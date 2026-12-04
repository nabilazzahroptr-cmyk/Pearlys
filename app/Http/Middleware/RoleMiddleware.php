<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!in_array(Auth::user()->role, $roles)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        // Pastikan reseller memiliki toko yang aktif/disetujui
        if (Auth::user()->role === 'reseller') {
            $store = Auth::user()->store;
            if (!$store || $store->status === 'inactive') {
                return redirect()->route('home')->with('error', 'Toko Anda sedang dinonaktifkan oleh Super Admin.');
            }
        }

        return $next($request);
    }
}