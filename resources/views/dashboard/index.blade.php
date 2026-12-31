@extends('layouts.app')

@section('title', 'My Dashboard')
@section('page_title', 'My Dashboard')
@section('page_subtitle', 'Ringkasan tugas, target harian, jadwal, dan perkembangan belajarmu')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endpush

@section('content')
@php
    $user = auth()->user();
    $dayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
    $monthNames = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
    $formattedDate = ($dayNames[$now->dayOfWeekIso] ?? '') . ', ' . $now->day . ' ' . ($monthNames[$now->month] ?? '') . ' ' . $now->year;
@endphp

<div class="space-y-6">
    <!-- Hero Sapaan & Motivasi Harian -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-950 via-brand-800 to-brand-600 p-6 sm:p-8 text-white shadow-xl shadow-brand-900/15">
        <div class="absolute -top-20 -right-16 w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 right-24 w-56 h-56 rounded-full bg-brand-400/25 blur-3xl"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-3 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                    <span class="rounded-full bg-white/15 px-3 py-1 backdrop-blur">{{ $formattedDate }}</span>
                    <span class="rounded-full bg-brand-400/25 px-3 py-1 text-brand-100">{{ $user->school_level }} • {{ $user->school_name }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    {{ $greeting }}, {{ $user->first_name }}!
                </h1>
                <div class="rounded-2xl bg-white/10 border border-white/15 px-4 py-3 backdrop-blur">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-brand-200 mb-0.5">Motivasi Hari Ini</p>
                    <p class="text-sm text-white/95 leading-relaxed">"{{ $dailyQuote['text'] }}"</p>
                    @if (!empty($dailyQuote['author']) && $dailyQuote['author'] !== 'My Daily')
                        <p class="text-[11px] text-brand-200/90 mt-1">— {{ $dailyQuote['author'] }}</p>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap lg:flex-col gap-2.5 shrink-0">
                <a href="{{ route('tasks.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-white text-brand-800 px-4 py-2.5 text-sm font-bold shadow-sm hover:bg-brand-50 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Tugas</span>
                </a>
                <a href="{{ route('assistant.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/15 border border-white/25 text-white px-4 py-2.5 text-sm font-bold backdrop-blur hover:bg-white/25 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                    </svg>
                    <span>Tanya AI Assistant</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Admin Announcements (if any) -->
    @if ($announcements->isNotEmpty())
        <section class="space-y-2.5">
            @foreach ($announcements as $ann)
                <div class="rounded-2xl border p-4 flex items-start gap-3
                    {{ $ann->level === 'penting'
                        ? 'border-rose-200 dark:border-rose-800/70 bg-rose-50/80 dark:bg-rose-950/35'
                        : ($ann->level === 'event'
                            ? 'border-amber-200 dark:border-amber-800/70 bg-amber-50/80 dark:bg-amber-950/35'
                            : 'border-brand-200 dark:border-brand-800/70 bg-brand-50/80 dark:bg-brand-950/35') }}">
                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase mt-0.5
                        {{ $ann->level === 'penting'
                            ? 'bg-rose-600 text-white'
                            : ($ann->level === 'event' ? 'bg-amber-500 text-white' : 'bg-brand-600 text-white') }}">
                        {{ $ann->level_label }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-extrabold text-[#1E1B2E] dark:text-white">{{ $ann->title }}</p>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-0.5 whitespace-pre-line">{{ $ann->body }}</p>
                    </div>
                </div>
            @endforeach
        </section>
    @endif

    <!-- Summary Cards -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-4 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">Tugas Aktif</p>
                <span class="w-9 h-9 rounded-xl bg-brand-100 dark:bg-brand-900/50 text-brand-600 dark:text-brand-300 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl sm:text-3xl font-extrabold text-[#1E1B2E] dark:text-white">{{ $activeTasks }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">dari {{ $totalTasks }} total tugas</p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-4 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">Selesai</p>
                <span class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl sm:text-3xl font-extrabold text-[#1E1B2E] dark:text-white">{{ $completedTasks }}</p>
            <p class="mt-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400">{{ $progressPercent }}% terselesaikan</p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-4 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">Deadline Dekat</p>
                <span class="w-9 h-9 rounded-xl bg-amber-100 dark:bg-amber-950/70 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl sm:text-3xl font-extrabold text-[#1E1B2E] dark:text-white">{{ $dueSoonCount }}</p>
            <p class="mt-1 text-xs {{ $overdueCount > 0 ? 'font-semibold text-rose-600 dark:text-rose-400' : 'text-slate-500 dark:text-slate-400' }}">
                {{ $overdueCount > 0 ? $overdueCount . ' lewat deadline' : 'dalam 3 hari ke depan' }}
            </p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-4 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">Target Harian</p>
                <span class="w-9 h-9 rounded-xl bg-indigo-100 dark:bg-indigo-950/70 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl sm:text-3xl font-extrabold text-[#1E1B2E] dark:text-white">{{ $targetsCompleted }}/{{ $targetsTotal }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $workspaceCount }} item di Workspace</p>
        </div>
    </section>

    <!-- Chart + Daily Targets -->
    <section class="grid lg:grid-cols-12 gap-5">
        <!-- Perkembangan Belajar Chart -->
        <div class="lg:col-span-7 rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 sm:p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                <div>
                    <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">Perkembangan Belajar (7 Hari Terakhir)</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Perbandingan tugas selesai dan target harian yang tercapai</p>
                </div>
                <span class="rounded-full bg-brand-100 dark:bg-brand-900/50 px-3 py-1 text-xs font-bold text-brand-700 dark:text-brand-300">
                    Progres {{ $progressPercent }}%
                </span>
            </div>

            <div class="h-64 relative">
                <canvas id="learningProgressChart"></canvas>
            </div>
        </div>

        <!-- Target Harian -->
        <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 sm:p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">Target Harian</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Fokus kecil yang ingin dicapai hari ini</p>
                </div>
                @if ($targetsTotal > 0)
                    <span class="text-xs font-bold text-brand-600 dark:text-brand-300">
                        {{ (int) round(($targetsCompleted / $targetsTotal) * 100) }}%
                    </span>
                @endif
            </div>

            @if ($targetsTotal > 0)
                <div class="h-2 rounded-full bg-brand-100 dark:bg-night-800 overflow-hidden mb-4">
                    <div class="h-full rounded-full bg-gradient-to-r from-brand-600 to-brand-400 transition-all duration-300"
                         style="width: {{ (int) round(($targetsCompleted / $targetsTotal) * 100) }}%"></div>
                </div>
            @endif

            <form method="POST" action="{{ route('targets.store') }}" class="flex gap-2 mb-4">
                @csrf
                <input type="text"
                       name="title"
                       required
                       placeholder="Contoh: Baca 1 bab Matematika..."
                       class="flex-1 min-w-0 rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none">
                <button type="submit"
                        class="rounded-xl bg-brand-600 hover:bg-brand-700 text-white px-3.5 py-2 text-sm font-bold shrink-0 transition">
                    Tambah
                </button>
            </form>

            <div class="flex-1 space-y-2 max-h-56 overflow-y-auto pr-1">
                @forelse ($dailyTargets as $target)
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-[#EFECF7] dark:border-night-700/80 bg-[#FAF9FE] dark:bg-night-800/70 px-3 py-2.5">
                        <form method="POST" action="{{ route('targets.toggle', $target) }}" class="flex items-center gap-2.5 min-w-0 flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-5 h-5 rounded-md border flex items-center justify-center shrink-0 transition
                                    {{ $target->is_completed
                                        ? 'bg-emerald-500 border-emerald-500 text-white'
                                        : 'border-slate-300 dark:border-slate-600 hover:border-brand-500' }}"
                                    aria-label="Tandai target">
                                @if ($target->is_completed)
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @endif
                            </button>
                            <span class="text-sm truncate {{ $target->is_completed ? 'line-through text-slate-400 dark:text-slate-500' : 'text-[#1E1B2E] dark:text-slate-100' }}">
                                {{ $target->title }}
                            </span>
                        </form>
                        <form method="POST" action="{{ route('targets.destroy', $target) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1 text-slate-400 hover:text-rose-500 transition" aria-label="Hapus target">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-[#D8D2EC] dark:border-night-700 p-5 text-center">
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Belum ada target hari ini. Tambahkan satu target kecil biar makin semangat!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Bottom Grid: Upcoming Tasks + Today's Schedule + Recent Workspace -->
    <section class="grid lg:grid-cols-12 gap-5">
        <!-- Upcoming Tasks -->
        <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">Tugas Mendatang</h3>
                <a href="{{ route('tasks.index') }}" class="text-xs font-bold text-brand-600 dark:text-brand-400 hover:underline">Lihat semua</a>
            </div>

            <div class="space-y-2.5">
                @forelse ($upcomingTasks as $task)
                    <div class="flex items-start gap-3 rounded-xl border border-[#EFECF7] dark:border-night-700/80 p-3 hover:border-brand-300 dark:hover:border-brand-700 transition">
                        <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="mt-0.5">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-5 h-5 rounded-md border border-slate-300 dark:border-slate-600 hover:border-brand-500 flex items-center justify-center transition"
                                    aria-label="Selesaikan tugas"></button>
                        </form>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-[#1E1B2E] dark:text-white truncate">{{ $task->title }}</p>
                            <div class="mt-1 flex flex-wrap items-center gap-1.5 text-[11px]">
                                @if ($task->subject)
                                    <span class="rounded-full bg-brand-100 dark:bg-brand-900/50 text-brand-700 dark:text-brand-300 px-2 py-0.5 font-semibold">{{ $task->subject }}</span>
                                @endif
                                <span class="rounded-full px-2 py-0.5 font-semibold
                                    {{ $task->priority === 'high' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300' : ($task->priority === 'low' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300') }}">
                                    {{ $task->priority_label }}
                                </span>
                                @if ($task->due_date)
                                    <span class="{{ $task->is_overdue ? 'text-rose-600 dark:text-rose-400 font-bold' : 'text-slate-500 dark:text-slate-400' }}">
                                        {{ $task->due_date->format('d M') }}{{ $task->due_time ? ' • ' . $task->due_time : '' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-[#D8D2EC] dark:border-night-700 p-6 text-center">
                        <p class="text-sm font-semibold text-slate-600 dark:text-slate-300">Belum ada tugas aktif</p>
                        <p class="text-xs text-slate-400 mt-1">Tambahkan tugas atau agenda di menu Task & Planner.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Jadwal Hari Ini -->
        <div class="lg:col-span-4 rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">Jadwal {{ $todayDayName }}</h3>
                <a href="{{ route('schedules.index') }}" class="text-xs font-bold text-brand-600 dark:text-brand-400 hover:underline">Kelola</a>
            </div>

            <div class="space-y-2.5">
                @forelse ($todaySchedules as $sched)
                    <div class="flex items-center gap-3 rounded-xl bg-[#FAF9FE] dark:bg-night-800/80 border border-[#EFECF7] dark:border-night-700/80 p-3">
                        <span class="w-1.5 self-stretch rounded-full shrink-0" style="background-color: {{ $sched->color }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-[#1E1B2E] dark:text-white truncate">{{ $sched->subject }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                                {{ $sched->start_time }} – {{ $sched->end_time }}
                                @if ($sched->room) • {{ $sched->room }} @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-[#D8D2EC] dark:border-night-700 p-6 text-center">
                        <p class="text-sm font-semibold text-slate-600 dark:text-slate-300">
                            {{ $todayDayName === 'Minggu' ? 'Hari Minggu — waktunya istirahat!' : 'Belum ada jadwal hari ' . $todayDayName }}
                        </p>
                        <p class="text-xs text-slate-400 mt-1">Atur jadwal pelajaranmu di menu Jadwal Pelajaran.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Workspace Terbaru -->
        <div class="lg:col-span-3 rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">Workspace</h3>
                <a href="{{ route('workspace.index') }}" class="text-xs font-bold text-brand-600 dark:text-brand-400 hover:underline">Buka</a>
            </div>

            <div class="space-y-2.5">
                @forelse ($recentWorkspace as $item)
                    <a href="{{ route('workspace.index') }}"
                       class="block rounded-xl border border-[#EFECF7] dark:border-night-700/80 p-3 hover:border-brand-300 dark:hover:border-brand-700 transition">
                        <span class="inline-block rounded-full bg-brand-100 dark:bg-brand-900/50 text-brand-700 dark:text-brand-300 px-2 py-0.5 text-[10px] font-bold uppercase">
                            {{ $item->category_label }}
                        </span>
                        <p class="mt-1.5 text-sm font-bold text-[#1E1B2E] dark:text-white truncate">{{ $item->title }}</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                            {{ $item->subject ?: ($item->file_name ?: $item->updated_at->diffForHumans()) }}
                        </p>
                    </a>
                @empty
                    <div class="rounded-xl border border-dashed border-[#D8D2EC] dark:border-night-700 p-6 text-center">
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Simpan catatan, materi, ide, atau dokumen di My Workspace.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const ctx = document.getElementById('learningProgressChart');
        if (!ctx || typeof Chart === 'undefined') return;

        const labels = @json($chartLabels);
        const completedData = @json($chartCompleted);
        const targetData = @json($chartTargets);

        function themeColors() {
            const isDark = document.documentElement.classList.contains('dark');
            return {
                text: isDark ? '#C4B5FD' : '#5B5478',
                grid: isDark ? 'rgba(167, 139, 250, 0.12)' : 'rgba(124, 58, 237, 0.08)',
            };
        }

        const colors = themeColors();
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Tugas Selesai',
                        data: completedData,
                        backgroundColor: '#7C3AED',
                        borderRadius: 8,
                        maxBarThickness: 28,
                    },
                    {
                        label: 'Target Tercapai',
                        data: targetData,
                        backgroundColor: '#A78BFA',
                        borderRadius: 8,
                        maxBarThickness: 28,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: colors.text,
                            usePointStyle: true,
                            boxWidth: 8,
                            font: { family: '"Plus Jakarta Sans", sans-serif', size: 12, weight: '600' }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: colors.text, font: { family: '"Plus Jakarta Sans", sans-serif', size: 11 } },
                        grid: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0,
                            color: colors.text,
                            font: { family: '"Plus Jakarta Sans", sans-serif', size: 11 }
                        },
                        grid: { color: colors.grid }
                    }
                }
            }
        });

        window.addEventListener('mydaily-theme-changed', function () {
            const c = themeColors();
            chart.options.plugins.legend.labels.color = c.text;
            chart.options.scales.x.ticks.color = c.text;
            chart.options.scales.y.ticks.color = c.text;
            chart.options.scales.y.grid.color = c.grid;
            chart.update();
        });
    })();
</script>
@endpush
