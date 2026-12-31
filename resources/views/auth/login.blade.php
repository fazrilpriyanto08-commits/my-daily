@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<div>
    <div class="mb-7">
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#1E1B2E] dark:text-white">
            Selamat datang kembali!
        </h2>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
            Masuk ke akun <span class="font-semibold text-brand-600 dark:text-brand-400">My Daily</span> untuk melanjutkan aktivitas belajarmu.
        </p>
    </div>

    <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                Email
            </label>
            <input id="email"
                   name="email"
                   type="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   placeholder="contoh: fazri@sekolah.sch.id"
                   class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-4 py-3 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 outline-none transition">
            @error('email')
                <p class="mt-1.5 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                Password
            </label>
            <div class="relative">
                <input id="password"
                       name="password"
                       :type="show ? 'text' : 'password'"
                       required
                       placeholder="Masukkan password"
                       class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-4 py-3 pr-11 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 outline-none transition">
                <button type="button"
                        @click="show = !show"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-brand-600 p-1"
                        aria-label="Lihat password">
                    <svg x-show="!show" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="show" x-cloak class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88L3 3m18 18l-6.88-6.88"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between gap-2 text-xs sm:text-sm">
            <label class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-300 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                <span>Ingat saya di perangkat ini</span>
            </label>
            <a href="{{ route('password.request') }}" class="font-bold text-brand-600 dark:text-brand-400 hover:underline shrink-0">
                Lupa password?
            </a>
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-gradient-to-r from-brand-700 via-brand-600 to-brand-500 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand-600/25 hover:brightness-105 active:scale-[0.99] transition">
            Masuk ke Dashboard
        </button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-500 dark:text-slate-400">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-bold text-brand-600 dark:text-brand-400 hover:underline">
            Daftar akun baru
        </a>
    </p>
</div>
@endsection
