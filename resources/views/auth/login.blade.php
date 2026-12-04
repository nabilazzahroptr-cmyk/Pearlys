@extends('layouts.customer')
@section('title', 'Login — AuraGold Marketplace')
@section('content')
<div class="max-w-md mx-auto my-12 bg-white p-8 rounded-2xl shadow-sm border border-stone-200">
    <div class="text-center mb-6">
        <div class="w-12 h-12 mx-auto rounded-full gold-gradient text-amber-400 flex items-center justify-center text-xl mb-3">
            <i class="fa-solid fa-gem"></i>
        </div>
        <h2 class="text-2xl font-bold">Masuk ke AuraGold</h2>
        <p class="text-xs text-stone-500 mt-1">Super Admin, Reseller, dan Customer login dari halaman ini</p>
    </div>

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <button class="w-full btn-gold text-white py-2.5 rounded-lg font-semibold text-sm">Masuk</button>
    </form>

    <div class="mt-6 p-3 bg-amber-50 border border-amber-200 rounded-lg text-xs text-stone-700 space-y-1">
        <div class="font-bold text-amber-900">Akun Demo (Password: <code>password</code>):</div>
        <div>SuperAdmin: <code>admin@auragold.com</code></div>
        <div>Reseller: <code>reseller@auragold.com</code></div>
        <div>Customer: <code>customer@auragold.com</code></div>
    </div>

    <p class="text-center text-sm text-stone-600 mt-5">Belum punya akun? <a href="{{ route('register') }}" class="text-amber-700 font-semibold">Daftar Customer</a></p>
</div>
@endsection