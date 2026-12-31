<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') — My Daily</title>
    <meta name="theme-color" content="#7C3AED">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="My Daily">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            const saved = localStorage.getItem('mydaily_theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#F5F3FF',
                            100: '#EDE9FE',
                            200: '#DDD6FE',
                            300: '#C4B5FD',
                            400: '#A78BFA',
                            500: '#8B5CF6',
                            600: '#7C3AED',
                            700: '#6D28D9',
                            800: '#5B21B6',
                            900: '#4C1D95',
                            950: '#2E1065',
                        },
                        night: {
                            950: '#0E0B1A',
                            900: '#17132A',
                            800: '#211B3A',
                            700: '#2D264D',
                        },
                    },
                },
            },
        };
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-[#F7F6FC] text-[#1E1B2E] dark:bg-night-950 dark:text-[#F3F1FC] min-h-screen transition-colors duration-200"
      x-data="{
          dark: document.documentElement.classList.contains('dark'),
          toggleTheme() {
              this.dark = !this.dark;
              document.documentElement.classList.toggle('dark', this.dark);
              localStorage.setItem('mydaily_theme', this.dark ? 'dark' : 'light');
          }
      }">

    <!-- Floating Theme Toggle -->
    <div class="fixed top-4 right-4 z-40">
        <button @click="toggleTheme()"
                type="button"
                class="inline-flex items-center gap-2 rounded-full bg-white/90 dark:bg-night-900/90 border border-[#E8E5F3] dark:border-night-700 px-3.5 py-2 text-xs font-semibold text-[#3B3359] dark:text-brand-200 shadow-sm backdrop-blur hover:border-brand-400 transition"
                aria-label="Ubah tema Light atau Dark">
            <svg x-show="!dark" class="w-4 h-4 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
            </svg>
            <svg x-show="dark" x-cloak class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m8.66-9H21M3 12H2m15.07-6.07l-.7.7M6.63 17.37l-.7.7m11.14 0l-.7-.7M6.63 6.63l-.7-.7M12 8a4 4 0 100 8 4 4 0 000-8z"/>
            </svg>
            <span x-text="dark ? 'Mode Terang' : 'Mode Gelap'"></span>
        </button>
    </div>

    <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-10">
        <div class="w-full max-w-5xl grid lg:grid-cols-12 rounded-3xl overflow-hidden bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 shadow-xl shadow-brand-900/5 dark:shadow-black/40">

            <!-- Left Brand Showcase -->
            <div class="hidden lg:flex lg:col-span-5 relative flex-col justify-between p-10 bg-gradient-to-br from-brand-950 via-brand-800 to-brand-600 text-white overflow-hidden">
                <div class="absolute -top-24 -right-24 w-64 h-64 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -bottom-24 -left-16 w-72 h-72 rounded-full bg-brand-400/20 blur-3xl"></div>

                <div class="relative z-10">
                    <div class="inline-flex items-center bg-white rounded-2xl px-4 py-2.5 shadow-lg shadow-black/20">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo My Daily" class="h-11 w-auto object-contain">
                    </div>
                </div>

                <div class="relative z-10 space-y-5 my-8">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-brand-100 backdrop-blur">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                        Khusus Siswa SMA & SMK
                    </span>
                    <h1 class="text-3xl font-extrabold leading-tight tracking-tight">
                        Atur jadwal, tugas, dan belajarmu di satu tempat.
                    </h1>
                    <p class="text-sm leading-relaxed text-brand-100/90">
                        Pantau progres harian, simpan catatan dan dokumen penting, susun jadwal pelajaran, sampai belajar bareng AI Study Assistant.
                    </p>

                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <div class="rounded-2xl bg-white/10 border border-white/15 p-3.5 backdrop-blur">
                            <p class="text-xs font-bold text-white">Task & Planner</p>
                            <p class="text-[11px] text-brand-100/80 mt-0.5">Prioritas & deadline rapi</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 border border-white/15 p-3.5 backdrop-blur">
                            <p class="text-xs font-bold text-white">Jadwal Pelajaran</p>
                            <p class="text-[11px] text-brand-100/80 mt-0.5">Otomatis tampil harian</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 border border-white/15 p-3.5 backdrop-blur">
                            <p class="text-xs font-bold text-white">My Workspace</p>
                            <p class="text-[11px] text-brand-100/80 mt-0.5">Catatan, ide & dokumen</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 border border-white/15 p-3.5 backdrop-blur">
                            <p class="text-xs font-bold text-white">AI Assistant</p>
                            <p class="text-[11px] text-brand-100/80 mt-0.5">Rangkum & latihan soal</p>
                        </div>
                    </div>
                </div>

                <p class="relative z-10 text-xs text-brand-200/80">
                    © {{ date('Y') }} My Daily • Teman belajar harianmu
                </p>
            </div>

            <!-- Right Form Column -->
            <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center">
                <!-- Mobile/Tablet Logo -->
                <div class="flex lg:hidden justify-center mb-6 pt-6">
                    <div class="inline-flex items-center dark:bg-white rounded-2xl dark:px-4 dark:py-2 dark:shadow-sm">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo My Daily" class="h-12 w-auto object-contain">
                    </div>
                </div>

                @if (session('success'))
                    <div class="mb-5 rounded-2xl border border-emerald-200 dark:border-emerald-800/60 bg-emerald-50 dark:bg-emerald-950/50 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(function () {});
            });
        }
    </script>
</body>
</html>
