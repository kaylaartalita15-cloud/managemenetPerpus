<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Management Perpus</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #EFE6DD;
            color: #2C2621;
        }

        .heading-font {
            font-family: 'Outfit', sans-serif;
        }

        .shadow-clay-lg {
            box-shadow: 0 20px 40px -10px rgba(110, 95, 80, 0.12), 0 8px 20px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="antialiased min-h-screen p-4 flex items-center justify-center">

    <!-- Login Container Card -->
    <div class="w-full max-w-md bg-[#F5ECE3] rounded-[32px] p-8 shadow-clay-lg border border-[#E4D9CC] flex flex-col gap-6 relative overflow-hidden">
        
        <!-- Top Back Link -->
        <div class="flex items-center justify-between">
            <a href="/" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#7A6D5E] hover:text-[#2C2621] transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Kembali ke Perpustakaan</span>
            </a>
            
            <span class="text-[10px] font-extrabold tracking-wider uppercase bg-[#E75D6E] text-white px-3 py-1 rounded-full shadow-sm">
                Khusus Admin
            </span>
        </div>

        <!-- Header Title -->
        <div class="text-center mt-2">
            <div class="w-16 h-16 rounded-2xl bg-white border border-[#E0D5C7] flex items-center justify-center shadow-sm mx-auto mb-3 text-amber-500">
                <svg class="w-8 h-8 text-[#E75D6E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h1 class="heading-font text-2xl font-extrabold text-[#2C2621]">Admin Portal</h1>
            <p class="text-xs text-[#7A6D5E] mt-1">Masuk untuk mengelola data buku, siswa, & peminjaman perpustakaan</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-2 text-xs text-rose-600 font-semibold text-center" :status="session('status')" />

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-xs font-bold text-[#2C2621] mb-1">Email Administrator</label>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" 
                       placeholder="admin@perpus.com"
                       class="w-full bg-white rounded-2xl px-4 py-3 text-xs font-medium text-[#2C2621] border border-[#E0D5C7] focus:outline-none focus:border-[#E75D6E] shadow-sm">
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-600 font-semibold" />
            </div>

            <!-- Password -->
            <div>
                <div class="flex justify-between items-center mb-1">
                    <label for="password" class="block text-xs font-bold text-[#2C2621]">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-[#E75D6E] hover:underline">Lupa Password?</a>
                    @endif
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full bg-white rounded-2xl px-4 py-3 text-xs font-medium text-[#2C2621] border border-[#E0D5C7] focus:outline-none focus:border-[#E75D6E] shadow-sm">
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-600 font-semibold" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                    <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded text-[#E75D6E] border-[#E0D5C7] focus:ring-[#E75D6E]">
                    <span class="text-xs font-semibold text-[#7A6D5E]">Ingat Sesi Login Saya</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-[#2C2621] hover:bg-[#3D352E] text-white font-bold py-3.5 rounded-full text-xs transition-colors shadow-md mt-2">
                Masuk ke Admin Dashboard →
            </button>
        </form>

        <div class="text-center border-t border-[#E3D7C7] pt-4 mt-2">
            <p class="text-[11px] text-[#8C827A]">Management Perpustakaan Digital &copy; 2026</p>
        </div>

    </div>

</body>
</html>