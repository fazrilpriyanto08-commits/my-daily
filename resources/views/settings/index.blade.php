@extends('layouts.app')

@section('title', 'Pengaturan')
@section('page_title', 'Pengaturan')
@section('page_subtitle', 'Atur foto profil, tema tampilan Light/Dark, dan ganti password')

@section('content')
<div class="max-w-4xl space-y-6">
    <!-- Read-only Student Info -->
    <section class="rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            @if ($user->avatar_url)
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                     class="w-20 h-20 rounded-2xl object-cover ring-4 ring-brand-100 dark:ring-brand-900/60 shrink-0">
            @else
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-brand-700 to-brand-400 text-white text-2xl font-extrabold flex items-center justify-center ring-4 ring-brand-100 dark:ring-brand-900/60 shrink-0">
                    {{ $user->initials }}
                </div>
            @endif

            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="text-xl font-extrabold text-[#1E1B2E] dark:text-white truncate">{{ $user->name }}</h3>
                    <span class="rounded-full bg-brand-100 dark:bg-brand-900/50 text-brand-700 dark:text-brand-300 px-2.5 py-0.5 text-xs font-bold">
                        {{ $user->school_level }}
                    </span>
                </div>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-300 mt-0.5">{{ $user->school_name }}</p>
                <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                    <span>Email: <strong class="text-slate-700 dark:text-slate-200">{{ $user->email }}</strong></span>
                    <span>Telepon: <strong class="text-slate-700 dark:text-slate-200">{{ $user->phone }}</strong></span>
                </div>
            </div>
        </div>
        <p class="mt-4 pt-3 border-t border-[#EFECF7] dark:border-night-700/80 text-[11px] text-slate-400">
            Informasi akun di atas bersifat hanya lihat. Di halaman ini kamu dapat mengganti <strong>foto profil</strong>, <strong>tema Light/Dark</strong>, dan <strong>password</strong>.
        </p>
    </section>

    <div class="grid md:grid-cols-2 gap-6">
        <!-- 1. Foto Profil -->
        <section class="rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-sm space-y-4">
            <div>
                <h4 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">Foto Profil</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB)</p>
            </div>

            <form method="POST" action="{{ route('settings.avatar.update') }}" enctype="multipart/form-data"
                  x-data="{ preview: null }" class="space-y-4">
                @csrf

                <div class="flex items-center gap-4">
                    <template x-if="preview">
                        <img :src="preview" alt="Preview foto profil" class="w-16 h-16 rounded-2xl object-cover ring-2 ring-brand-500">
                    </template>
                    <template x-if="!preview">
                        @if ($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-2xl object-cover ring-2 ring-[#E8E5F3] dark:ring-night-700">
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-brand-100 dark:bg-brand-900/50 text-brand-700 dark:text-brand-300 text-lg font-extrabold flex items-center justify-center">
                                {{ $user->initials }}
                            </div>
                        @endif
                    </template>

                    <div class="flex-1 min-w-0">
                        <input type="file"
                               name="avatar"
                               required
                               accept=".jpg,.jpeg,.png,.webp"
                               @change="if ($event.target.files[0]) { preview = URL.createObjectURL($event.target.files[0]) }"
                               class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:rounded-xl file:border-0 file:bg-brand-600 file:px-3.5 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-brand-700 cursor-pointer">
                    </div>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-brand-600 hover:bg-brand-700 px-4 py-2.5 text-sm font-bold text-white transition">
                    Simpan Foto Profil
                </button>
            </form>

            @if ($user->avatar_path)
                <form method="POST" action="{{ route('settings.avatar.remove') }}" onsubmit="return confirm('Hapus foto profil saat ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full rounded-xl border border-rose-200 dark:border-rose-800/60 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 px-4 py-2 text-xs font-bold transition">
                        Hapus Foto Profil
                    </button>
                </form>
            @endif
        </section>

        <!-- 2. Tema Tampilan (Light / Dark) -->
        <section class="rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-sm space-y-4">
            <div>
                <h4 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">Tema Tampilan</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Pilih tampilan yang paling nyaman buat matamu</p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button type="button"
                        @click="setTheme('light')"
                        :class="!dark ? 'border-brand-600 ring-2 ring-brand-500/25 bg-brand-50/70' : 'border-[#E8E5F3] dark:border-night-700 hover:border-brand-400'"
                        class="rounded-2xl border p-4 text-left transition">
                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-amber-500 flex items-center justify-center mb-3 shadow-xs">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m8.66-9H21M3 12H2m15.07-6.07l-.7.7M6.63 17.37l-.7.7m11.14 0l-.7-.7M6.63 6.63l-.7-.7M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-extrabold text-[#1E1B2E] dark:text-white">Light Mode</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Cerah & bersih</p>
                </button>

                <button type="button"
                        @click="setTheme('dark')"
                        :class="dark ? 'border-brand-500 ring-2 ring-brand-500/30 bg-brand-900/30' : 'border-[#E8E5F3] dark:border-night-700 hover:border-brand-400'"
                        class="rounded-2xl border p-4 text-left transition">
                    <div class="w-10 h-10 rounded-xl bg-night-950 border border-night-700 text-brand-300 flex items-center justify-center mb-3 shadow-xs">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-extrabold text-[#1E1B2E] dark:text-white">Dark Mode</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Nyaman di malam hari</p>
                </button>
            </div>
        </section>
    </div>

    <!-- 3. Ganti Password -->
    <section class="rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-sm">
        <div class="mb-5">
            <h4 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">Ganti Password</h4>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Gunakan password yang kuat minimal 6 karakter</p>
        </div>

        <form method="POST" action="{{ route('settings.password') }}" class="grid sm:grid-cols-3 gap-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1.5">Password Saat Ini</label>
                <input type="password"
                       name="current_password"
                       required
                       placeholder="Password lama"
                       class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1.5">Password Baru</label>
                <input type="password"
                       name="password"
                       required
                       placeholder="Minimal 6 karakter"
                       class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1.5">Konfirmasi Password Baru</label>
                <input type="password"
                       name="password_confirmation"
                       required
                       placeholder="Ulangi password baru"
                       class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
            </div>

            <div class="sm:col-span-3 flex justify-end pt-1">
                <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-brand-700 to-brand-500 px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-brand-600/20 hover:brightness-105 transition">
                    Simpan Password Baru
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
