<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun — Pearlys</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#6D0F1B] min-h-screen flex flex-col items-center justify-center p-4">

    <div class="bg-white w-full max-w-[400px] rounded-[28px] shadow-2xl p-8" x-data="{ showPass: false }">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-[#6D0F1B]">Masuk Akun</h1>
            <p class="text-xs text-stone-400 mt-1">Masukkan email dan password akun Pearlys Anda.</p>
        </div>

        {{-- Pill Switcher Masuk / Daftar Akun --}}
        <div class="bg-[#F4EAE1] p-1 rounded-full grid grid-cols-2 mb-6 text-xs font-semibold">
            <a href="{{ route('login') }}" class="text-center py-2.5 rounded-full bg-[#6D0F1B] text-white shadow-sm">Masuk</a>
            <a href="{{ route('register') }}" class="text-center py-2.5 rounded-full text-[#6D0F1B] hover:bg-white/50 transition">Daftar Akun</a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl p-3 mb-4">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3 mb-4">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#6D0F1B] mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                       class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-3 text-sm text-stone-700 placeholder:text-stone-400 focus:outline-none focus:border-[#6D0F1B]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#6D0F1B] mb-1.5">Password</label>
                <div class="relative">
                    <input :type="showPass ? 'text' : 'password'" name="password" required placeholder="Masukkan password"
                           class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-xl px-4 py-3 pr-10 text-sm text-stone-700 placeholder:text-stone-400 focus:outline-none focus:border-[#6D0F1B]">
                    <button type="button" @click="showPass = !showPass" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-[#6D0F1B]">
                        <i class="fa-regular" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>
                <div class="text-right mt-1.5">
                    <a href="{{ route('home') }}" class="text-[11px] font-medium text-[#6D0F1B] hover:underline">Kembali ke Beranda?</a>
                </div>
            </div>

            <button class="w-full bg-[#6D0F1B] hover:bg-[#520914] text-white py-3 rounded-full font-semibold text-sm shadow-md transition mt-2">
                Masuk
            </button>
        </form>

        {{-- Info Akun Demo --}}
        <div class="mt-6 pt-4 border-t border-[#F4EAE1] text-[11px] text-stone-500 space-y-1">
            <div class="font-bold text-[#6D0F1B]">Akun Demo (password: <code>password</code>):</div>
            <div class="flex justify-between"><span>SuperAdmin:</span><code>admin@pearlys.com</code></div>
            <div class="flex justify-between"><span>Reseller:</span><code>reseller@pearlys.com</code></div>
            <div class="flex justify-between"><span>Customer:</span><code>customer@pearlys.com</code></div>
        </div>
    </div>

</body>
</html>
