@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')
@section('page_subtitle', 'Ringkasan siswa, aktivitas belajar, konten, dan status Gemini AI')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="space-y-6">
    <!-- KPI Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase text-slate-500 dark:text-slate-400">Total Siswa</p>
            <p class="mt-2 text-3xl font-extrabold text-[#1E1B2E] dark:text-white">{{ $totalStudents }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $activeStudents }} aktif • {{ $suspendedStudents }} nonaktif</p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase text-slate-500 dark:text-slate-400">Total Tugas</p>
            <p class="mt-2 text-3xl font-extrabold text-[#1E1B2E] dark:text-white">{{ $totalTasks }}</p>
            <p class="mt-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400">{{ $completedTasks }} diselesaikan</p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase text-slate-500 dark:text-slate-400">Item Workspace</p>
            <p class="mt-2 text-3xl font-extrabold text-[#1E1B2E] dark:text-white">{{ $totalWorkspace }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $activeQuotes }} motivasi aktif</p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase text-slate-500 dark:text-slate-400">Tanya AI</p>
            <p class="mt-2 text-3xl font-extrabold text-[#1E1B2E] dark:text-white">{{ $totalAiPrompts }}</p>
            <p class="mt-1 text-xs text-brand-600 dark:text-brand-300">{{ $totalAiImages }} lampiran foto soal</p>
        </div>
    </div>

    <!-- Chart + Breakdown -->
    <div class="grid lg:grid-cols-12 gap-5">
        <div class="lg:col-span-8 rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">Pendaftaran Siswa (7 Hari Terakhir)</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Tren siswa baru mendaftar ke My Daily</p>
                </div>
            </div>
            <div class="h-60 relative">
                <canvas id="adminSignupChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
            <!-- SMA vs SMK -->
            <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 shadow-sm space-y-4">
                <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">Sebaran Jenjang</h3>
                @php
                    $smaPct = $totalStudents > 0 ? (int) round(($smaCount / $totalStudents) * 100) : 0;
                    $smkPct = $totalStudents > 0 ? (int) round(($smkCount / $totalStudents) * 100) : 0;
                @endphp
                <div>
                    <div class="flex justify-between text-xs font-bold mb-1">
                        <span>SMA</span><span>{{ $smaCount }} ({{ $smaPct }}%)</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-brand-100 dark:bg-night-800 overflow-hidden">
                        <div class="h-full rounded-full bg-brand-600" style="width: {{ $smaPct }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-bold mb-1">
                        <span>SMK</span><span>{{ $smkCount }} ({{ $smkPct }}%)</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-indigo-100 dark:bg-night-800 overflow-hidden">
                        <div class="h-full rounded-full bg-indigo-500" style="width: {{ $smkPct }}%"></div>
                    </div>
                </div>
            </div>

            <!-- AI Status -->
            <div class="rounded-2xl bg-gradient-to-br from-brand-950 to-brand-700 text-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wide text-brand-200">Status Gemini AI</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-2.5 py-0.5 text-[11px] font-bold">
                        <span class="w-2 h-2 rounded-full {{ $geminiActive ? 'bg-emerald-400' : 'bg-amber-400' }}"></span>
                        {{ $geminiActive ? 'Aktif' : 'Mode Lokal' }}
                    </span>
                </div>
                <p class="mt-2 text-sm font-extrabold truncate">{{ $geminiModel }}</p>
                <p class="mt-1 text-xs text-brand-100/80">{{ $activeAnnouncements }} pengumuman aktif</p>
                <a href="{{ route('admin.system.index') }}" class="inline-block mt-3 text-xs font-bold underline text-brand-100">Lihat monitor lengkap →</a>
            </div>
        </div>
    </div>

    <!-- Recent Students -->
    <section class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-[#EFECF7] dark:border-night-700 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">Siswa Terbaru</h3>
            <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-brand-600 dark:text-brand-300 hover:underline">Kelola semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#FAF9FE] dark:bg-night-800/70 text-[11px] font-extrabold uppercase text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="px-6 py-3">Siswa</th>
                        <th class="px-6 py-3">Sekolah</th>
                        <th class="px-6 py-3">Tugas</th>
                        <th class="px-6 py-3">Workspace</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Daftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECF7] dark:divide-night-700/60">
                    @forelse ($recentStudents as $s)
                        <tr>
                            <td class="px-6 py-3.5">
                                <p class="font-bold text-[#1E1B2E] dark:text-white">{{ $s->name }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $s->email }}</p>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="rounded-full bg-brand-100 dark:bg-brand-900/50 text-brand-700 dark:text-brand-300 px-2 py-0.5 text-[10px] font-bold">{{ $s->school_level }}</span>
                                <span class="ml-1 text-xs text-slate-600 dark:text-slate-300">{{ $s->school_name }}</span>
                            </td>
                            <td class="px-6 py-3.5 font-semibold">{{ $s->tasks_count }}</td>
                            <td class="px-6 py-3.5 font-semibold">{{ $s->workspace_items_count }}</td>
                            <td class="px-6 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $s->is_active ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300' }}">
                                    {{ $s->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-xs text-slate-500">{{ $s->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">Belum ada siswa yang mendaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const ctx = document.getElementById('adminSignupChart');
        if (!ctx || typeof Chart === 'undefined') return;
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Siswa Baru',
                    data: @json($chartSignups),
                    borderColor: '#7C3AED',
                    backgroundColor: 'rgba(124, 58, 237, 0.14)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2.5,
                    pointRadius: 4,
                    pointBackgroundColor: '#7C3AED',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });
    })();
</script>
@endpush
