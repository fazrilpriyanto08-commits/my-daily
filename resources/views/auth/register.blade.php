@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
<div>
    <div class="mb-6">
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#1E1B2E] dark:text-white">
            Buat Akun My Daily
        </h2>
        <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400">
            Daftar dulu supaya tugas, jadwal, dan catatan belajarmu tersimpan aman.
        </p>
    </div>

    <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="theme_preference" :value="dark ? 'dark' : 'light'">

        <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                Nama Lengkap
            </label>
            <input id="name"
                   name="name"
                   type="text"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   placeholder="Contoh: Fazri Ramadhan"
                   class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-4 py-2.5 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 outline-none transition">
            @error('name')
                <p class="mt-1 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                    Email
                </label>
                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       required
                       placeholder="nama@email.com"
                       class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-4 py-2.5 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 outline-none transition">
                @error('email')
                    <p class="mt-1 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                    No. Telepon
                </label>
                <input id="phone"
                       name="phone"
                       type="tel"
                       value="{{ old('phone') }}"
                       required
                       placeholder="081234567890"
                       class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-4 py-2.5 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 outline-none transition">
                @error('phone')
                    <p class="mt-1 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div class="sm:col-span-1">
                <label for="school_level" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                    Jenjang
                </label>
                <select id="school_level"
                        name="school_level"
                        required
                        class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 outline-none transition">
                    <option value="SMA" {{ old('school_level') === 'SMA' ? 'selected' : '' }}>SMA</option>
                    <option value="SMK" {{ old('school_level') === 'SMK' ? 'selected' : '' }}>SMK</option>
                </select>
                @error('school_level')
                    <p class="mt-1 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="school_name" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                    Nama Sekolah (SMA / SMK)
                </label>
                <input id="school_name"
                       name="school_name"
                       type="text"
                       value="{{ old('school_name') }}"
                       required
                       placeholder="Contoh: SMKN 1 Bandung / SMAN 2 Jakarta"
                       class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-4 py-2.5 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 outline-none transition">
                @error('school_name')
                    <p class="mt-1 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                    Password
                </label>
                <input id="password"
                       name="password"
                       type="password"
                       required
                       placeholder="Minimal 6 karakter"
                       class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-4 py-2.5 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 outline-none transition">
                @error('password')
                    <p class="mt-1 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                    Konfirmasi Password
                </label>
                <input id="password_confirmation"
                       name="password_confirmation"
                       type="password"
                       required
                       placeholder="Ulangi password"
                       class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-4 py-2.5 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15 outline-none transition">
            </div>
        </div>

        <button type="submit"
                class="w-full mt-2 rounded-xl bg-gradient-to-r from-brand-700 via-brand-600 to-brand-500 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand-600/25 hover:brightness-105 active:scale-[0.99] transition">
            Daftar & Masuk ke Dashboard
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-bold text-brand-600 dark:text-brand-400 hover:underline">
            Masuk di sini
        </a>
    </p>
</div>
@endsection
