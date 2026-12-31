@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
<div>
    <div class="mb-7">
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#1E1B2E] dark:text-white">
            Buat Password Baru
        </h2>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
            Masukkan password baru yang kuat untuk akun <span class="font-semibold text-brand-600 dark:text-brand-400">My Daily</span> milikmu.
        </p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                Email
            </label>
            <input id="email"
                   name="email"
                   type="email"
                   value="{{ old('email', $email) }}"
                   required
                   class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-4 py-3 text-sm text-[#1E1B2E] dark:text-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 outline-none transition">
            @error('email')
                <p class="mt-1.5 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                Password Baru
            </label>
            <input id="password"
                   name="password"
                   type="password"
                   required
                   autofocus
                   placeholder="Minimal 6 karakter"
                   class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-4 py-3 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 outline-none transition">
            @error('password')
                <p class="mt-1.5 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                Konfirmasi Password Baru
            </label>
            <input id="password_confirmation"
                   name="password_confirmation"
                   type="password"
                   required
                   placeholder="Ulangi password baru"
                   class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-4 py-3 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 outline-none transition">
        </div>

        <button type="submit"
                class="w-full mt-2 rounded-xl bg-gradient-to-r from-brand-700 via-brand-600 to-brand-500 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand-600/25 hover:brightness-105 active:scale-[0.99] transition">
            Simpan Password Baru
        </button>
    </form>
</div>
@endsection
