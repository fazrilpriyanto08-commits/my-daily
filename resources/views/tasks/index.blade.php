@extends('layouts.app')

@section('title', 'Task & Planner')
@section('page_title', 'Task & Planner')
@section('page_subtitle', 'Buat tugas, tentukan deadline, susun agenda, dan pantau di kalender bulanan')

@section('content')
<div class="space-y-6"
     x-data="{
         createModal: false,
         createDate: '',
         editModal: false,
         editAction: '',
         editForm: {
             title: '',
             description: '',
             subject: '',
             type: 'task',
             priority: 'medium',
             status: 'todo',
             due_date: '',
             due_time: ''
         },
         openCreate(dateStr = '') {
             this.createDate = dateStr;
             this.createModal = true;
         },
         openEdit(item, url) {
             this.editAction = url;
             this.editForm = {
                 title: item.title || '',
                 description: item.description || '',
                 subject: item.subject || '',
                 type: item.type || 'task',
                 priority: item.priority || 'medium',
                 status: item.status || 'todo',
                 due_date: item.due_date || '',
                 due_time: item.due_time || ''
             };
             this.editModal = true;
         }
     }">

    <!-- Top Bar: View Toggle + Summary + CTA -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <!-- View Mode Toggle -->
            <div class="inline-flex rounded-xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-1 shadow-xs">
                <a href="{{ route('tasks.index', ['view' => 'list', 'q' => $search, 'type' => $type, 'priority' => $priority, 'status' => $status]) }}"
                   class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-bold transition
                   {{ $viewMode === 'list' ? 'bg-brand-600 text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-brand-50 dark:hover:bg-night-800' }}">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <span>Daftar</span>
                </a>
                <a href="{{ route('tasks.index', ['view' => 'calendar', 'month' => $calendarMonth->format('Y-m')]) }}"
                   class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-bold transition
                   {{ $viewMode === 'calendar' ? 'bg-brand-600 text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-brand-50 dark:hover:bg-night-800' }}">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Kalender</span>
                </a>
            </div>

            <span class="rounded-full bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 px-3 py-1.5 text-xs font-bold text-[#1E1B2E] dark:text-white">
                Semua: {{ $stats['all'] }}
            </span>
            <span class="rounded-full bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800/50 px-3 py-1.5 text-xs font-bold text-emerald-700 dark:text-emerald-300">
                Selesai: {{ $stats['done'] }}
            </span>
            @if ($stats['high'] > 0)
                <span class="rounded-full bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800/50 px-3 py-1.5 text-xs font-bold text-rose-700 dark:text-rose-300">
                    Prioritas Tinggi: {{ $stats['high'] }}
                </span>
            @endif
        </div>

        <button @click="openCreate('')"
                type="button"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-700 to-brand-500 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-600/25 hover:brightness-105 transition shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Tugas / Agenda</span>
        </button>
    </div>

    @if ($viewMode === 'calendar')
        <!-- Monthly Calendar View -->
        <section class="rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-4 sm:p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-lg sm:text-xl font-extrabold text-[#1E1B2E] dark:text-white">{{ $calendarMonthLabel }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Klik tugas untuk mengedit, atau klik ikon + pada tanggal untuk menambah baru</p>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('tasks.index', ['view' => 'calendar', 'month' => $prevMonth]) }}"
                       class="p-2 rounded-xl border border-[#E8E5F3] dark:border-night-700 hover:border-brand-400 text-slate-600 dark:text-slate-300 transition"
                       title="Bulan sebelumnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    <a href="{{ route('tasks.index', ['view' => 'calendar', 'month' => now()->format('Y-m')]) }}"
                       class="rounded-xl border border-[#E8E5F3] dark:border-night-700 hover:border-brand-400 px-3 py-2 text-xs font-bold text-brand-700 dark:text-brand-300 transition">
                        Bulan Ini
                    </a>
                    <a href="{{ route('tasks.index', ['view' => 'calendar', 'month' => $nextMonth]) }}"
                       class="p-2 rounded-xl border border-[#E8E5F3] dark:border-night-700 hover:border-brand-400 text-slate-600 dark:text-slate-300 transition"
                       title="Bulan berikutnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto -mx-2 px-2">
                <div class="min-w-[680px]">
                    <!-- Weekday Header -->
                    <div class="grid grid-cols-7 gap-2 mb-2 text-center text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        <div>Sen</div>
                        <div>Sel</div>
                        <div>Rab</div>
                        <div>Kam</div>
                        <div>Jum</div>
                        <div class="text-brand-600 dark:text-brand-400">Sab</div>
                        <div class="text-rose-500 dark:text-rose-400">Min</div>
                    </div>

                    <!-- Days Grid -->
                    <div class="grid grid-cols-7 gap-2">
                        @foreach ($calendarDays as $cell)
                            <div class="group min-h-[104px] rounded-2xl border p-2 flex flex-col transition
                                {{ $cell['is_today']
                                    ? 'border-brand-500 ring-2 ring-brand-500/20 bg-brand-50/50 dark:bg-brand-900/20'
                                    : ($cell['in_month']
                                        ? 'border-[#EFECF7] dark:border-night-700/80 bg-[#FAF9FE] dark:bg-night-800/40'
                                        : 'border-transparent bg-slate-50/60 dark:bg-night-950/50 opacity-50') }}">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-xs font-extrabold {{ $cell['is_today'] ? 'w-6 h-6 rounded-full bg-brand-600 text-white flex items-center justify-center' : 'text-slate-700 dark:text-slate-300' }}">
                                        {{ $cell['date']->day }}
                                    </span>
                                    <button type="button"
                                            @click="openCreate('{{ $cell['key'] }}')"
                                            class="opacity-0 group-hover:opacity-100 focus:opacity-100 w-5 h-5 rounded-md bg-brand-100 dark:bg-brand-900/60 text-brand-700 dark:text-brand-300 flex items-center justify-center text-xs font-bold transition"
                                            title="Tambah tugas di {{ $cell['date']->format('d M Y') }}">
                                        +
                                    </button>
                                </div>

                                <div class="space-y-1 flex-1">
                                    @foreach ($cell['tasks']->take(3) as $t)
                                        @php
                                            $payload = [
                                                'title' => $t->title,
                                                'description' => $t->description,
                                                'subject' => $t->subject,
                                                'type' => $t->type,
                                                'priority' => $t->priority,
                                                'status' => $t->status,
                                                'due_date' => optional($t->due_date)->format('Y-m-d'),
                                                'due_time' => $t->due_time,
                                            ];
                                            $chipClass = $t->status === 'done'
                                                ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 line-through opacity-75'
                                                : ($t->priority === 'high'
                                                    ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300'
                                                    : ($t->priority === 'low'
                                                        ? 'bg-sky-100 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300'
                                                        : 'bg-brand-100 text-brand-700 dark:bg-brand-900/60 dark:text-brand-300'));
                                        @endphp
                                        <button type="button"
                                                @click='openEdit(@json($payload), "{{ route('tasks.update', $t) }}")'
                                                class="w-full text-left rounded-lg px-1.5 py-1 text-[10px] font-bold truncate transition hover:brightness-95 {{ $chipClass }}"
                                                title="{{ $t->title }}">
                                            {{ $t->due_time ? $t->due_time . ' ' : '' }}{{ $t->title }}
                                        </button>
                                    @endforeach
                                    @if ($cell['tasks']->count() > 3)
                                        <p class="text-[10px] font-bold text-slate-400 pl-1">+{{ $cell['tasks']->count() - 3 }} lagi</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Legend -->
            <div class="mt-4 pt-3 border-t border-[#EFECF7] dark:border-night-700/80 flex flex-wrap gap-3 text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span> Prioritas Tinggi</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-brand-500"></span> Prioritas Sedang</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span> Prioritas Rendah</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span> Selesai</span>
            </div>
        </section>
    @else
        <!-- Filter Form -->
        <form method="GET" action="{{ route('tasks.index') }}"
              class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 shadow-sm">
            <input type="hidden" name="view" value="list">
            <input type="text"
                   name="q"
                   value="{{ $search }}"
                   placeholder="Cari judul / mata pelajaran..."
                   class="sm:col-span-2 lg:col-span-2 rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 outline-none">

            <select name="type" class="rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3 py-2 text-sm text-[#1E1B2E] dark:text-white focus:border-brand-500 outline-none">
                <option value="">Semua Tipe</option>
                <option value="task" {{ $type === 'task' ? 'selected' : '' }}>Tugas</option>
                <option value="agenda" {{ $type === 'agenda' ? 'selected' : '' }}>Agenda</option>
            </select>

            <select name="priority" class="rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3 py-2 text-sm text-[#1E1B2E] dark:text-white focus:border-brand-500 outline-none">
                <option value="">Semua Prioritas</option>
                <option value="high" {{ $priority === 'high' ? 'selected' : '' }}>Tinggi</option>
                <option value="medium" {{ $priority === 'medium' ? 'selected' : '' }}>Sedang</option>
                <option value="low" {{ $priority === 'low' ? 'selected' : '' }}>Rendah</option>
            </select>

            <div class="flex gap-2">
                <select name="status" class="flex-1 min-w-0 rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3 py-2 text-sm text-[#1E1B2E] dark:text-white focus:border-brand-500 outline-none">
                    <option value="">Semua Status</option>
                    <option value="todo" {{ $status === 'todo' ? 'selected' : '' }}>Belum Mulai</option>
                    <option value="in_progress" {{ $status === 'in_progress' ? 'selected' : '' }}>Dikerjakan</option>
                    <option value="done" {{ $status === 'done' ? 'selected' : '' }}>Selesai</option>
                </select>
                <button type="submit" class="rounded-xl bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 text-sm font-bold transition">
                    Filter
                </button>
            </div>
        </form>

        <!-- Task List -->
        <div class="space-y-3">
            @forelse ($tasks as $task)
                @php
                    $taskPayload = [
                        'title' => $task->title,
                        'description' => $task->description,
                        'subject' => $task->subject,
                        'type' => $task->type,
                        'priority' => $task->priority,
                        'status' => $task->status,
                        'due_date' => optional($task->due_date)->format('Y-m-d'),
                        'due_time' => $task->due_time,
                    ];
                @endphp
                <article class="rounded-2xl bg-white dark:bg-night-900 border {{ $task->is_overdue ? 'border-rose-300 dark:border-rose-800/80' : 'border-[#E8E5F3] dark:border-night-700' }} p-4 sm:p-5 shadow-sm hover:border-brand-300 dark:hover:border-brand-700 transition">
                    <div class="flex items-start gap-3.5">
                        <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="mt-0.5 shrink-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-6 h-6 rounded-lg border-2 flex items-center justify-center transition
                                    {{ $task->status === 'done'
                                        ? 'bg-emerald-500 border-emerald-500 text-white'
                                        : 'border-slate-300 dark:border-slate-600 hover:border-brand-500' }}"
                                    aria-label="Tandai selesai">
                                @if ($task->status === 'done')
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @endif
                            </button>
                        </form>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <h3 class="text-sm sm:text-base font-extrabold {{ $task->status === 'done' ? 'line-through text-slate-400 dark:text-slate-500' : 'text-[#1E1B2E] dark:text-white' }}">
                                    {{ $task->title }}
                                </h3>

                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button"
                                            @click='openEdit(@json($taskPayload), "{{ route('tasks.update', $task) }}")'
                                            class="p-2 rounded-lg text-slate-500 hover:text-brand-600 hover:bg-brand-50 dark:hover:bg-night-800 transition"
                                            title="Edit">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Hapus tugas/agenda ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="p-2 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition"
                                                title="Hapus">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            @if ($task->description)
                                <p class="mt-1 text-xs sm:text-sm text-slate-500 dark:text-slate-400 leading-relaxed whitespace-pre-line">{{ $task->description }}</p>
                            @endif

                            <div class="mt-3 flex flex-wrap items-center gap-2 text-[11px] font-bold">
                                <span class="rounded-full px-2.5 py-0.5 {{ $task->type === 'agenda' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300' : 'bg-brand-100 text-brand-700 dark:bg-brand-900/50 dark:text-brand-300' }}">
                                    {{ $task->type_label }}
                                </span>

                                @if ($task->subject)
                                    <span class="rounded-full bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 px-2.5 py-0.5">
                                        {{ $task->subject }}
                                    </span>
                                @endif

                                <span class="rounded-full px-2.5 py-0.5
                                    {{ $task->priority === 'high' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300' : ($task->priority === 'low' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300') }}">
                                    Prioritas {{ $task->priority_label }}
                                </span>

                                <span class="rounded-full px-2.5 py-0.5
                                    {{ $task->status === 'done' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : ($task->status === 'in_progress' ? 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300' : 'bg-slate-100 text-slate-600 dark:bg-night-800 dark:text-slate-300') }}">
                                    {{ $task->status_label }}
                                </span>

                                @if ($task->due_date)
                                    <span class="inline-flex items-center gap-1 {{ $task->is_overdue ? 'text-rose-600 dark:text-rose-400' : 'text-slate-500 dark:text-slate-400' }}">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $task->due_date->format('d M Y') }}{{ $task->due_time ? ' • ' . $task->due_time : '' }}
                                        @if ($task->is_overdue) (Lewat Deadline) @endif
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-3xl bg-white dark:bg-night-900 border border-dashed border-[#D8D2EC] dark:border-night-700 p-10 text-center">
                    <div class="mx-auto w-14 h-14 rounded-2xl bg-brand-100 dark:bg-brand-900/50 text-brand-600 dark:text-brand-300 flex items-center justify-center mb-4">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">Belum ada tugas atau agenda</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 mb-5">Mulai catat PR, proyek, deadline ujian, atau agenda belajarmu.</p>
                    <button @click="openCreate('')"
                            type="button"
                            class="inline-flex items-center gap-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white px-5 py-2.5 text-sm font-bold transition">
                        + Buat Tugas Pertama
                    </button>
                </div>
            @endforelse
        </div>
    @endif

    <!-- Create Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-night-950/60 backdrop-blur-xs">
        <div @click.outside="createModal = false"
             class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-extrabold text-[#1E1B2E] dark:text-white">Tambah Tugas / Agenda</h3>
                <button @click="createModal = false" class="p-1.5 rounded-lg text-slate-400 hover:bg-brand-50 dark:hover:bg-night-800">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('tasks.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Judul *</label>
                    <input name="title" required placeholder="Contoh: Kerjakan LKS Matematika Bab 3"
                           class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Mata Pelajaran</label>
                        <input name="subject" placeholder="Contoh: Matematika"
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Tipe</label>
                        <select name="type" class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                            <option value="task">Tugas</option>
                            <option value="agenda">Agenda</option>
                        </select>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Prioritas</label>
                        <select name="priority" class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                            <option value="high">Tinggi</option>
                            <option value="medium" selected>Sedang</option>
                            <option value="low">Rendah</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Status</label>
                        <select name="status" class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                            <option value="todo">Belum Mulai</option>
                            <option value="in_progress">Dikerjakan</option>
                            <option value="done">Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Deadline (Tanggal)</label>
                        <input type="date" name="due_date" x-model="createDate"
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Jam (Opsional)</label>
                        <input type="time" name="due_time"
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Deskripsi / Catatan</label>
                    <textarea name="description" rows="3" placeholder="Detail tugas atau rencana pengerjaan..."
                              class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="createModal = false"
                            class="rounded-xl border border-[#DDD7EC] dark:border-night-700 px-4 py-2.5 text-sm font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-night-800">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-xl bg-brand-600 hover:bg-brand-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-night-950/60 backdrop-blur-xs">
        <div @click.outside="editModal = false"
             class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-extrabold text-[#1E1B2E] dark:text-white">Edit Tugas / Agenda</h3>
                <button @click="editModal = false" class="p-1.5 rounded-lg text-slate-400 hover:bg-brand-50 dark:hover:bg-night-800">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Judul *</label>
                    <input name="title" x-model="editForm.title" required
                           class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Mata Pelajaran</label>
                        <input name="subject" x-model="editForm.subject"
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Tipe</label>
                        <select name="type" x-model="editForm.type" class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                            <option value="task">Tugas</option>
                            <option value="agenda">Agenda</option>
                        </select>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Prioritas</label>
                        <select name="priority" x-model="editForm.priority" class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                            <option value="high">Tinggi</option>
                            <option value="medium">Sedang</option>
                            <option value="low">Rendah</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Status</label>
                        <select name="status" x-model="editForm.status" class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                            <option value="todo">Belum Mulai</option>
                            <option value="in_progress">Dikerjakan</option>
                            <option value="done">Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Deadline (Tanggal)</label>
                        <input type="date" name="due_date" x-model="editForm.due_date"
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Jam (Opsional)</label>
                        <input type="time" name="due_time" x-model="editForm.due_time"
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Deskripsi / Catatan</label>
                    <textarea name="description" x-model="editForm.description" rows="3"
                              class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editModal = false"
                            class="rounded-xl border border-[#DDD7EC] dark:border-night-700 px-4 py-2.5 text-sm font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-night-800">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-xl bg-brand-600 hover:bg-brand-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm">
                        Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
