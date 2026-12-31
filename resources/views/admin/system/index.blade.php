@extends('layouts.admin')

@section('title', 'Monitor AI & Sistem')
@section('page_title', 'Monitor AI & Sistem')
@section('page_subtitle', 'Pantau koneksi Gemini AI, pemakaian chat siswa, dan informasi server')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="space-y-6">
    <!-- AI KPI -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase text-slate-500">Status Gemini AI</p>
            <p class="mt-2 inline-flex items-center gap-2 text-lg font-extrabold {{ $geminiActive ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                <span class="w-2.5 h-2.5 rounded-full {{ $geminiActive ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                {{ $geminiActive ? 'Aktif' : 'Mode Lokal' }}
            </p>
            <p class="mt-1 text-xs text-slate-500 truncate">{{ $geminiModel }}</p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase text-slate-500">Total Pertanyaan</p>
            <p class="mt-2 text-3xl font-extrabold text-[#1E1B2E] dark:text-white">{{ $totalPrompts }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $promptsToday }} hari ini</p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase text-slate-500">Foto Soal Dikirim</p>
            <p class="mt-2 text-3xl font-extrabold text-[#1E1B2E] dark:text-white">{{ $totalImages }}</p>
            <p class="mt-1 text-xs text-brand-600 dark:text-brand-300">{{ $totalReplies }} total balasan AI</p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase text-slate-500">Penyimpanan Upload</p>
            <p class="mt-2 text-2xl font-extrabold text-[#1E1B2E] dark:text-white">{{ $systemInfo['storage_used'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $systemInfo['workspace_files'] }} dokumen Workspace</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-12 gap-5">
        <!-- 7-day AI chart -->
        <div class="lg:col-span-7 rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-sm">
            <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white mb-1">Pemakaian AI Study Assistant (7 Hari)</h3>
            <p class="text-xs text-slate-500 mb-4">Jumlah pertanyaan yang dikirim siswa per hari</p>
            <div class="h-60 relative">
                <canvas id="adminAiChart"></canvas>
            </div>
        </div>

        <!-- System Specs -->
        <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-sm">
            <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white mb-4">Informasi Aplikasi</h3>
            <dl class="divide-y divide-[#EFECF7] dark:divide-night-700/60 text-sm">
                <div class="py-2.5 flex justify-between"><dt class="text-slate-500">Versi PHP</dt><dd class="font-bold">{{ $systemInfo['php'] }}</dd></div>
                <div class="py-2.5 flex justify-between"><dt class="text-slate-500">Versi Laravel</dt><dd class="font-bold">{{ $systemInfo['laravel'] }}</dd></div>
                <div class="py-2.5 flex justify-between"><dt class="text-slate-500">Environment</dt><dd class="font-bold uppercase">{{ $systemInfo['env'] }}</dd></div>
                <div class="py-2.5 flex justify-between"><dt class="text-slate-500">Database</dt><dd class="font-bold uppercase">{{ $systemInfo['db'] }}</dd></div>
                <div class="py-2.5 flex justify-between"><dt class="text-slate-500">Mail Driver</dt><dd class="font-bold uppercase">{{ $systemInfo['mail'] }}</dd></div>
                <div class="py-2.5 flex justify-between"><dt class="text-slate-500">Zona Waktu</dt><dd class="font-bold">{{ $systemInfo['timezone'] }}</dd></div>
                <div class="py-2.5 flex justify-between"><dt class="text-slate-500">Model Gemini</dt><dd class="font-bold text-brand-600 dark:text-brand-300">{{ $geminiModel }}</dd></div>
            </dl>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const ctx = document.getElementById('adminAiChart');
        if (!ctx || typeof Chart === 'undefined') return;
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Pertanyaan AI',
                    data: @json($chartPrompts),
                    backgroundColor: '#7C3AED',
                    borderRadius: 8,
                    maxBarThickness: 32,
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
