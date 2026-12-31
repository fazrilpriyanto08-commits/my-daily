@extends('layouts.guest')

@section('title', 'Lupa Password')

@section('content')
<div>
    <div class="mb-7">
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#1E1B2E] dark:text-white">
            Lupa Password?
        </h2>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
            Masukkan email akun <span class="font-semibold text-brand-600 dark:text-brand-400">My Daily</span> milikmu, kami akan kirimkan tautan untuk membuat password baru.
        </p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-1.5">
                Email Terdaftar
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

        <button type="submit"
                class="w-full rounded-xl bg-gradient-to-r from-brand-700 via-brand-600 to-brand-500 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand-600/25 hover:brightness-105 active:scale-[0.99] transition">
            Kirim Tautan Reset Password
        </button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-500 dark:text-slate-400">
        Sudah ingat password?
        <a href="{{ route('login') }}" class="font-bold text-brand-600 dark:text-brand-400 hover:underline">
            Kembali ke halaman Masuk
        </a>
    </p>
</div>
@endsection
