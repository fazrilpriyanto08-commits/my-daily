<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') — My Daily</title>
    <meta name="theme-color" content="#4C1D95">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            const dbTheme = @json(auth()->user()->theme_preference ?? 'light');
            const active = dbTheme || localStorage.getItem('mydaily_theme') || 'light';
            document.documentElement.classList.toggle('dark', active === 'dark');
            localStorage.setItem('mydaily_theme', active);
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#F5F3FF', 100: '#EDE9FE', 200: '#DDD6FE', 300: '#C4B5FD', 400: '#A78BFA',
                            500: '#8B5CF6', 600: '#7C3AED', 700: '#6D28D9', 800: '#5B21B6', 900: '#4C1D95', 950: '#2E1065',
                        },
                        night: { 950: '#0E0B1A', 900: '#17132A', 800: '#211B3A', 700: '#2D264D' },
                    },
                },
            },
        };
    </script>
    <style>[x-cloak] { display: none !important; }</style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('head')
</head>
@php
    $adminNav = [
        [
            'label' => 'Dashboard Admin',
            'route' => 'admin.dashboard',
            'pattern' => 'admin.dashboard',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
        ],
        [
            'label' => 'Kelola Siswa',
            'route' => 'admin.users.index',
            'pattern' => 'admin.users.*',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>',
        ],
        [
            'label' => 'Motivasi Harian',
            'route' => 'admin.quotes.index',
            'pattern' => 'admin.quotes.*',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>',
        ],
        [
            'label' => 'Pengumuman',
            'route' => 'admin.announcements.index',
            'pattern' => 'admin.announcements.*',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>',
        ],
        [
            'label' => 'Monitor AI & Sistem',
            'route' => 'admin.system.index',
            'pattern' => 'admin.system.*',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
        ],
    ];
@endphp
<body class="font-sans antialiased bg-[#F7F6FC] text-[#1E1B2E] dark:bg-night-950 dark:text-[#F3F1FC] min-h-screen transition-colors duration-200"
      x-data="{
          sidebarOpen: false,
          dark: document.documentElement.classList.contains('dark'),
          toggleTheme() {
              this.dark = !this.dark;
              const mode = this.dark ? 'dark' : 'light';
              document.documentElement.classList.toggle('dark', this.dark);
              localStorage.setItem('mydaily_theme', mode);
              window.dispatchEvent(new CustomEvent('mydaily-theme-changed', { detail: { theme: mode } }));
              fetch('{{ route('settings.theme') }}', {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                      'Accept': 'application/json'
                  },
                  body: JSON.stringify({ theme: mode })
              }).catch(() => {});
          }
      }">

    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-night-950/60 backdrop-blur-xs lg:hidden"></div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col bg-brand-950 text-white transition-transform duration-200">
        <div class="flex items-center justify-between px-5 h-20 border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <div class="bg-white rounded-xl px-2.5 py-1.5 shadow-sm">
                    <img src="{{ asset('images/logo.png') }}" alt="My Daily" class="h-8 w-auto object-contain">
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-brand-200 hover:bg-white/10">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3.5 py-5 space-y-1.5">
            <p class="px-3 mb-2 text-[10px] font-extrabold uppercase tracking-widest text-brand-300/80">Panel Admin</p>
            @foreach ($adminNav as $item)
                @php $isActive = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition
                   {{ $isActive ? 'bg-brand-600 text-white shadow-lg shadow-black/20' : 'text-brand-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">{!! $item['icon'] !!}</svg>
                    <span class="truncate">{{ $item['label'] }}</span>
                </a>
            @endforeach

            <div class="pt-4 mt-4 border-t border-white/10">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-brand-200 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Mode Siswa</span>
                </a>
            </div>
        </nav>

        <div class="p-3.5 border-t border-white/10 space-y-1.5">
            <button @click="toggleTheme()" type="button"
                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold text-brand-100 hover:bg-white/10 transition">
                <span x-text="dark ? 'Dark Mode' : 'Light Mode'"></span>
                <span class="relative inline-flex h-5 w-9 items-center rounded-full" :class="dark ? 'bg-brand-500' : 'bg-white/25'">
                    <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition" :class="dark ? 'translate-x-[18px]' : 'translate-x-1'"></span>
                </span>
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-rose-300 hover:bg-rose-500/15 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-64 min-h-screen flex flex-col">
        <header class="sticky top-0 z-30 h-16 sm:h-20 bg-[#F7F6FC]/90 dark:bg-night-950/90 backdrop-blur-md border-b border-[#E8E5F3] dark:border-night-700">
            <div class="h-full px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="min-w-0">
                        <h2 class="text-base sm:text-xl font-extrabold tracking-tight text-[#1E1B2E] dark:text-white truncate">@yield('page_title', 'Dashboard Admin')</h2>
                        <p class="hidden sm:block text-xs text-slate-500 dark:text-slate-400 truncate">@yield('page_subtitle', 'Kelola siswa, motivasi harian, pengumuman, dan sistem')</p>
                    </div>
                </div>
                <span class="rounded-full bg-brand-950 dark:bg-brand-600 text-white px-3.5 py-1.5 text-xs font-bold shrink-0">
                    Administrator
                </span>
            </div>
        </header>

        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6">
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4500)"
                     class="mb-5 flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 dark:border-emerald-800/60 bg-emerald-50 dark:bg-emerald-950/50 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false" class="opacity-70 hover:opacity-100">✕</button>
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-rose-200 dark:border-rose-800/60 bg-rose-50 dark:bg-rose-950/50 px-4 py-3 text-sm text-rose-700 dark:text-rose-300">
                    <ul class="list-disc list-inside space-y-0.5 text-xs sm:text-sm">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
