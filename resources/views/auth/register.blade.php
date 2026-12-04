@extends('layouts.customer')
@section('title', 'Daftar Customer — AuraGold')
@section('content')
<div class="max-w-md mx-auto my-10 bg-white p-8 rounded-2xl shadow-sm border border-stone-200">
    <h2 class="text-2xl font-bold text-center mb-6">Registrasi Customer</h2>
    <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nomor HP</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <button class="w-full btn-gold text-white py-2.5 rounded-lg font-semibold text-sm">Daftar Sekarang</button>
    </form>
</div>
@endsection
