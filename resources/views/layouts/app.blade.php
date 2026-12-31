<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — My Daily</title>
    <meta name="theme-color" content="#7C3AED">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="My Daily">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            const dbTheme = @json(auth()->user()->theme_preference ?? 'light');
            const localTheme = localStorage.getItem('mydaily_theme');
            const active = dbTheme || localTheme || 'light';
            if (active === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            localStorage.setItem('mydaily_theme', active);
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
        /* Clean thin scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(124, 58, 237, 0.25); border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(124, 58, 237, 0.45); }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('head')
</head>
@php
    $currentUser = auth()->user();
    $navItems = [
        [
            'label' => 'My Dashboard',
            'short' => 'Dashboard',
            'route' => 'dashboard',
            'pattern' => 'dashboard',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
        ],
        [
            'label' => 'Task & Planner',
            'short' => 'Tugas',
            'route' => 'tasks.index',
            'pattern' => 'tasks.*',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
        ],
        [
            'label' => 'Jadwal Pelajaran',
            'short' => 'Jadwal',
            'route' => 'schedules.index',
            'pattern' => 'schedules.*',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
        ],
        [
            'label' => 'My Workspace',
            'short' => 'Workspace',
            'route' => 'workspace.index',
            'pattern' => 'workspace.*',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>',
        ],
        [
            'label' => 'AI Study Assistant',
            'short' => 'AI Belajar',
            'route' => 'assistant.index',
            'pattern' => 'assistant.*',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z"/>',
        ],
    ];
@endphp
<body class="font-sans antialiased bg-[#F7F6FC] text-[#1E1B2E] dark:bg-night-950 dark:text-[#F3F1FC] min-h-screen transition-colors duration-200"
      x-data="{
          sidebarOpen: false,
          dark: document.documentElement.classList.contains('dark'),
          setTheme(mode) {
              this.dark = mode === 'dark';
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
          },
          toggleTheme() {
              this.setTheme(this.dark ? 'light' : 'dark');
          }
      }">

    <!-- Mobile/Tablet Drawer Overlay -->
    <div x-show="sidebarOpen"
         x-cloak
         x-transition.opacity
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-night-950/60 backdrop-blur-xs lg:hidden print:hidden"></div>

    <!-- Sidebar (Fixed Desktop / Slide-over Tablet & Mobile) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col bg-white dark:bg-night-900 border-r border-[#E8E5F3] dark:border-night-700 transition-transform duration-200 ease-out print:hidden">

        <!-- Brand Logo -->
        <div class="flex items-center justify-between px-5 h-20 border-b border-[#EFECF7] dark:border-night-700/80">
            <a href="{{ route('dashboard') }}" class="flex items-center">
                <div class="inline-flex items-center dark:bg-white rounded-xl dark:px-2.5 dark:py-1.5 dark:shadow-sm transition">
                    <img src="{{ asset('images/logo.png') }}" alt="My Daily" class="h-9 w-auto object-contain">
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-brand-50 dark:hover:bg-night-800" aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Primary Navigation -->
        <nav class="flex-1 overflow-y-auto px-3.5 py-5 space-y-1.5">
            <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Menu Utama</p>

            @foreach ($navItems as $item)
                @php $isActive = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-150
                   {{ $isActive
                        ? 'bg-gradient-to-r from-brand-600 to-brand-500 text-white shadow-md shadow-brand-600/25'
                        : 'text-[#4A4366] dark:text-slate-300 hover:bg-brand-50 dark:hover:bg-night-800 hover:text-brand-700 dark:hover:text-brand-300' }}">
                    <svg class="w-5 h-5 shrink-0 {{ $isActive ? 'text-white' : 'text-brand-500/80 dark:text-brand-400/80 group-hover:text-brand-600 dark:group-hover:text-brand-300' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        {!! $item['icon'] !!}
                    </svg>
                    <span class="truncate">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <!-- Bottom Section: Admin (if admin), Settings, Theme, Logout -->
        <div class="p-3.5 border-t border-[#EFECF7] dark:border-night-700/80 space-y-1.5">
            @if ($currentUser->isAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold bg-brand-950 text-white hover:bg-brand-800 transition">
                    <svg class="w-5 h-5 shrink-0 text-brand-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>Panel Admin</span>
                </a>
            @endif

            <a href="{{ route('settings.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition
               {{ request()->routeIs('settings.*')
                    ? 'bg-brand-100 text-brand-800 dark:bg-brand-900/50 dark:text-brand-200'
                    : 'text-[#4A4366] dark:text-slate-300 hover:bg-brand-50 dark:hover:bg-night-800 hover:text-brand-700 dark:hover:text-brand-300' }}">
                <svg class="w-5 h-5 shrink-0 text-brand-500/80 dark:text-brand-400/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Pengaturan</span>
            </a>

            <button @click="toggleTheme()"
                    type="button"
                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold text-[#4A4366] dark:text-slate-300 hover:bg-brand-50 dark:hover:bg-night-800 transition">
                <span class="flex items-center gap-3">
                    <svg x-show="!dark" class="w-5 h-5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                    </svg>
                    <svg x-show="dark" x-cloak class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m8.66-9H21M3 12H2m15.07-6.07l-.7.7M6.63 17.37l-.7.7m11.14 0l-.7-.7M6.63 6.63l-.7-.7M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                    </svg>
                    <span x-text="dark ? 'Dark Mode' : 'Light Mode'"></span>
                </span>
                <span class="relative inline-flex h-5 w-9 items-center rounded-full transition"
                      :class="dark ? 'bg-brand-600' : 'bg-slate-200'">
                    <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow transition"
                          :class="dark ? 'translate-x-[18px]' : 'translate-x-1'"></span>
                </span>
            </button>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="lg:pl-64 print:pl-0 min-h-screen flex flex-col">
        <!-- Top Bar -->
        <header class="sticky top-0 z-30 h-16 sm:h-20 bg-[#F7F6FC]/85 dark:bg-night-950/85 backdrop-blur-md border-b border-[#E8E5F3]/80 dark:border-night-700/70 print:hidden">
            <div class="h-full px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = true"
                            class="lg:hidden p-2 rounded-xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 text-[#3B3359] dark:text-slate-200 hover:border-brand-400 transition"
                            aria-label="Buka menu">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <h2 class="text-base sm:text-xl font-extrabold tracking-tight text-[#1E1B2E] dark:text-white truncate">
                            @yield('page_title', 'My Dashboard')
                        </h2>
                        <p class="hidden sm:block text-xs text-slate-500 dark:text-slate-400 truncate">
                            @yield('page_subtitle', 'Ringkasan aktivitas belajar harianmu')
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <!-- Deadline Notification Bell -->
                    <div class="relative" x-data="{ notifOpen: false }">
                        <button @click="notifOpen = !notifOpen"
                                type="button"
                                class="relative p-2.5 rounded-xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 text-slate-600 dark:text-brand-300 hover:border-brand-400 transition"
                                title="Notifikasi Deadline"
                                aria-label="Notifikasi Deadline">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if (($deadlineBadgeCount ?? 0) > 0)
                                <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold flex items-center justify-center ring-2 ring-[#F7F6FC] dark:ring-night-950">
                                    {{ $deadlineBadgeCount > 9 ? '9+' : $deadlineBadgeCount }}
                                </span>
                            @endif
                        </button>

                        <div x-show="notifOpen"
                             x-cloak
                             x-transition.origin.top.right
                             @click.outside="notifOpen = false"
                             class="absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 shadow-2xl shadow-brand-900/15 dark:shadow-black/50 overflow-hidden z-50">
                            <div class="px-4 py-3 border-b border-[#EFECF7] dark:border-night-700/80 flex items-center justify-between bg-[#FAF9FE] dark:bg-night-800/60">
                                <span class="text-xs font-extrabold text-[#1E1B2E] dark:text-white">Pengingat Deadline</span>
                                <span class="rounded-full bg-brand-100 dark:bg-brand-900/50 text-brand-700 dark:text-brand-300 px-2 py-0.5 text-[10px] font-bold">
                                    {{ $deadlineBadgeCount ?? 0 }} tugas
                                </span>
                            </div>

                            <div class="max-h-72 overflow-y-auto divide-y divide-[#EFECF7] dark:divide-night-700/60">
                                @forelse ($deadlineNotifications ?? [] as $notif)
                                    <a href="{{ route('tasks.index') }}"
                                       class="block px-4 py-3 hover:bg-brand-50/70 dark:hover:bg-night-800/70 transition">
                                        <div class="flex items-start justify-between gap-2">
                                            <p class="text-xs font-bold text-[#1E1B2E] dark:text-white line-clamp-2">{{ $notif['title'] }}</p>
                                            <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold
                                                {{ $notif['urgency'] === 'overdue'
                                                    ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300'
                                                    : ($notif['urgency'] === 'today'
                                                        ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/70 dark:text-amber-300'
                                                        : 'bg-brand-100 text-brand-700 dark:bg-brand-900/60 dark:text-brand-300') }}">
                                                {{ $notif['label'] }}
                                            </span>
                                        </div>
                                        <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                                            {{ $notif['subject'] ? $notif['subject'] . ' • ' : '' }}{{ $notif['due_date'] }}{{ $notif['due_time'] ? ' ' . $notif['due_time'] : '' }}
                                        </p>
                                    </a>
                                @empty
                                    <div class="px-4 py-7 text-center">
                                        <p class="text-xs font-bold text-slate-600 dark:text-slate-300">Aman terkendali!</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">Tidak ada tugas mendesak untuk hari ini atau besok.</p>
                                    </div>
                                @endforelse
                            </div>

                            <a href="{{ route('tasks.index') }}"
                               class="block text-center py-2.5 text-xs font-bold text-brand-600 dark:text-brand-300 border-t border-[#EFECF7] dark:border-night-700/80 hover:bg-brand-50 dark:hover:bg-night-800 transition">
                                Buka Task & Planner →
                            </a>
                        </div>
                    </div>

                    <!-- Quick Theme Toggle -->
                    <button @click="toggleTheme()"
                            type="button"
                            class="p-2.5 rounded-xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 text-slate-600 dark:text-brand-300 hover:border-brand-400 transition"
                            title="Ganti Light / Dark Mode">
                        <svg x-show="!dark" class="w-4 h-4 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                        </svg>
                        <svg x-show="dark" x-cloak class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m8.66-9H21M3 12H2m15.07-6.07l-.7.7M6.63 17.37l-.7.7m11.14 0l-.7-.7M6.63 6.63l-.7-.7M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                        </svg>
                    </button>

                    <!-- Profile Chip -->
                    <a href="{{ route('settings.index') }}"
                       class="flex items-center gap-2.5 rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 py-1.5 pl-1.5 pr-3 hover:border-brand-400 transition">
                        @if ($currentUser->avatar_url)
                            <img src="{{ $currentUser->avatar_url }}" alt="{{ $currentUser->name }}" class="w-8 h-8 rounded-xl object-cover ring-2 ring-brand-200 dark:ring-brand-800">
                        @else
                            <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-brand-600 to-brand-400 text-white text-xs font-extrabold flex items-center justify-center">
                                {{ $currentUser->initials }}
                            </div>
                        @endif
                        <div class="hidden sm:block text-left leading-tight">
                            <p class="text-xs font-bold text-[#1E1B2E] dark:text-white max-w-[120px] truncate">{{ $currentUser->first_name }}</p>
                            <p class="text-[11px] font-medium text-brand-600 dark:text-brand-300">{{ $currentUser->school_level }}</p>
                        </div>
                    </a>
                </div>
            </div>
        </header>

        <!-- Page Body -->
        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-5 sm:py-7 pb-24 lg:pb-10 print:p-0">
            @if (session('success'))
                <div x-data="{ show: true }"
                     x-show="show"
                     x-init="setTimeout(() => show = false, 4500)"
                     x-transition
                     class="mb-5 flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 dark:border-emerald-800/60 bg-emerald-50 dark:bg-emerald-950/50 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300 shadow-sm print:hidden">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="p-1 opacity-70 hover:opacity-100" aria-label="Tutup">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-rose-200 dark:border-rose-800/60 bg-rose-50 dark:bg-rose-950/50 px-4 py-3 text-sm text-rose-700 dark:text-rose-300">
                    <p class="font-bold mb-1">Periksa kembali isian berikut:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-xs sm:text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Mobile Bottom Navigation -->
    <nav class="fixed bottom-0 inset-x-0 z-30 lg:hidden print:hidden bg-white/95 dark:bg-night-900/95 backdrop-blur-md border-t border-[#E8E5F3] dark:border-night-700">
        <div class="grid grid-cols-5 h-16 px-1">
            @foreach ($navItems as $item)
                @php $isActive = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex flex-col items-center justify-center gap-0.5 rounded-xl transition
                   {{ $isActive ? 'text-brand-600 dark:text-brand-300' : 'text-slate-500 dark:text-slate-400' }}">
                    <span class="p-1 rounded-xl {{ $isActive ? 'bg-brand-100 dark:bg-brand-900/60' : '' }}">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $isActive ? '2.2' : '1.8' }}">
                            {!! $item['icon'] !!}
                        </svg>
                    </span>
                    <span class="text-[10px] font-bold leading-none">{{ $item['short'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(function () {});
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
