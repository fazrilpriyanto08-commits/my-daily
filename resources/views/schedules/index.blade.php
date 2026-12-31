@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')
@section('page_title', 'Jadwal Pelajaran')
@section('page_subtitle', 'Susun jadwal mingguan Senin–Sabtu, otomatis tampil di My Dashboard')

@section('content')
<div class="space-y-6"
     x-data="{
         createModal: false,
         createDay: '{{ $todayDayNumber <= 6 ? $todayDayNumber : 1 }}',
         editModal: false,
         editAction: '',
         editForm: {
             day_of_week: 1,
             subject: '',
             start_time: '07:00',
             end_time: '08:30',
             teacher: '',
             room: '',
             color: '#7C3AED'
         },
         openCreate(day) {
             this.createDay = String(day);
             this.createModal = true;
         },
         openEdit(item, url) {
             this.editAction = url;
             this.editForm = {
                 day_of_week: item.day_of_week,
                 subject: item.subject,
                 start_time: item.start_time,
                 end_time: item.end_time,
                 teacher: item.teacher || '',
                 room: item.room || '',
                 color: item.color || '#7C3AED'
             };
             this.editModal = true;
         }
     }">

    <!-- Print Header (only visible when printing / saving PDF) -->
    <div class="hidden print:flex items-center justify-between pb-4 mb-4 border-b-2 border-brand-600">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="My Daily" class="h-10 w-auto object-contain">
            <div>
                <h1 class="text-xl font-extrabold text-[#1E1B2E]">Jadwal Pelajaran</h1>
                <p class="text-xs text-slate-600">{{ auth()->user()->name }} • {{ auth()->user()->school_level }} {{ auth()->user()->school_name }}</p>
            </div>
        </div>
        <p class="text-xs text-slate-500">Dicetak: {{ now()->format('d/m/Y H:i') }} WIB</p>
    </div>

    <!-- Header Summary -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 print:hidden">
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 px-3.5 py-1.5 text-xs font-bold text-[#1E1B2E] dark:text-white">
                Total: {{ $totalClasses }} mata pelajaran
            </span>
            <span class="rounded-full bg-brand-100 dark:bg-brand-900/50 px-3.5 py-1.5 text-xs font-bold text-brand-700 dark:text-brand-300">
                Hari ini: {{ $todayCount }} mapel
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <button onclick="window.print()"
                    type="button"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-white dark:bg-night-900 hover:border-brand-400 px-4 py-2.5 text-sm font-bold text-[#3B3359] dark:text-brand-200 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak / PDF</span>
            </button>

            <button @click="openCreate({{ $todayDayNumber <= 6 ? $todayDayNumber : 1 }})"
                    type="button"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-700 to-brand-500 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-600/25 hover:brightness-105 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Jadwal</span>
            </button>
        </div>
    </div>

    <!-- Weekly Timetable Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 print:grid-cols-3 gap-5 print:gap-3">
        @foreach ($days as $dayNum => $dayName)
            @php
                $isToday = $dayNum === $todayDayNumber;
                $items = $grouped->get($dayNum, collect());
            @endphp
            <section class="rounded-2xl bg-white dark:bg-night-900 print:bg-white border {{ $isToday ? 'border-brand-500 ring-2 ring-brand-500/20 print:ring-0 print:border-slate-300' : 'border-[#E8E5F3] dark:border-night-700 print:border-slate-300' }} p-5 print:p-3 shadow-sm print:shadow-none flex flex-col break-inside-avoid">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#EFECF7] dark:border-night-700/80 print:border-slate-300">
                    <div class="flex items-center gap-2">
                        <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white print:text-black">{{ $dayName }}</h3>
                        @if ($isToday)
                            <span class="rounded-full bg-brand-600 text-white px-2 py-0.5 text-[10px] font-bold uppercase print:hidden">Hari Ini</span>
                        @endif
                    </div>
                    <button @click="openCreate({{ $dayNum }})"
                            type="button"
                            class="p-1.5 rounded-lg text-brand-600 dark:text-brand-300 hover:bg-brand-50 dark:hover:bg-night-800 transition print:hidden"
                            title="Tambah mapel hari {{ $dayName }}">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                    </button>
                </div>

                <div class="space-y-2.5 flex-1">
                    @forelse ($items as $sched)
                        @php
                            $payload = [
                                'day_of_week' => $sched->day_of_week,
                                'subject' => $sched->subject,
                                'start_time' => $sched->start_time,
                                'end_time' => $sched->end_time,
                                'teacher' => $sched->teacher,
                                'room' => $sched->room,
                                'color' => $sched->color,
                            ];
                        @endphp
                        <div class="group relative rounded-xl bg-[#FAF9FE] dark:bg-night-800/80 print:bg-slate-50 border border-[#EFECF7] dark:border-night-700/80 print:border-slate-200 p-3 print:p-2 flex items-start gap-3">
                            <span class="w-1.5 self-stretch rounded-full shrink-0" style="background-color: {{ $sched->color }}; -webkit-print-color-adjust: exact; print-color-adjust: exact;"></span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-extrabold text-[#1E1B2E] dark:text-white print:text-black truncate">{{ $sched->subject }}</p>
                                <p class="text-xs font-semibold text-brand-600 dark:text-brand-300 print:text-slate-700 mt-0.5">
                                    {{ $sched->start_time }} – {{ $sched->end_time }}
                                </p>
                                @if ($sched->teacher || $sched->room)
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 print:text-slate-600 mt-1 truncate">
                                        {{ $sched->teacher }}{{ $sched->teacher && $sched->room ? ' • ' : '' }}{{ $sched->room }}
                                    </p>
                                @endif
                            </div>
                            <div class="flex items-center gap-0.5 shrink-0 print:hidden">
                                <button type="button"
                                        @click='openEdit(@json($payload), "{{ route('schedules.update', $sched) }}")'
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-brand-600 hover:bg-brand-50 dark:hover:bg-night-700 transition"
                                        title="Edit">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <form method="POST" action="{{ route('schedules.destroy', $sched) }}" onsubmit="return confirm('Hapus jadwal pelajaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition"
                                            title="Hapus">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-[#D8D2EC] dark:border-night-700 p-5 text-center">
                            <p class="text-xs text-slate-400 dark:text-slate-500">Belum ada jadwal</p>
                        </div>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>

    <!-- Create Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-night-950/60 backdrop-blur-xs">
        <div @click.outside="createModal = false"
             class="w-full max-w-md max-h-[90vh] overflow-y-auto rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-extrabold text-[#1E1B2E] dark:text-white">Tambah Jadwal Pelajaran</h3>
                <button @click="createModal = false" class="p-1.5 rounded-lg text-slate-400 hover:bg-brand-50 dark:hover:bg-night-800">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('schedules.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Hari *</label>
                    <select name="day_of_week" x-model="createDay" required
                            class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                        @foreach ($days as $num => $name)
                            <option value="{{ $num }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Mata Pelajaran *</label>
                    <input name="subject" required placeholder="Contoh: Pemrograman Web"
                           class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Jam Mulai *</label>
                        <input type="time" name="start_time" value="07:00" required
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Jam Selesai *</label>
                        <input type="time" name="end_time" value="08:30" required
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Guru (Opsional)</label>
                        <input name="teacher" placeholder="Nama guru"
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Ruangan (Opsional)</label>
                        <input name="room" placeholder="Lab 1 / XII-A"
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-2">Warna Label</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($colors as $hex => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="color" value="{{ $hex }}" class="sr-only peer" {{ $loop->first ? 'checked' : '' }}>
                                <span class="block w-8 h-8 rounded-full ring-2 ring-transparent peer-checked:ring-offset-2 peer-checked:ring-brand-600 dark:peer-checked:ring-offset-night-900 transition"
                                      style="background-color: {{ $hex }}" title="{{ $label }}"></span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="createModal = false"
                            class="rounded-xl border border-[#DDD7EC] dark:border-night-700 px-4 py-2.5 text-sm font-bold text-slate-600 dark:text-slate-300">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-xl bg-brand-600 hover:bg-brand-700 px-5 py-2.5 text-sm font-bold text-white">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-night-950/60 backdrop-blur-xs">
        <div @click.outside="editModal = false"
             class="w-full max-w-md max-h-[90vh] overflow-y-auto rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-extrabold text-[#1E1B2E] dark:text-white">Edit Jadwal Pelajaran</h3>
                <button @click="editModal = false" class="p-1.5 rounded-lg text-slate-400 hover:bg-brand-50 dark:hover:bg-night-800">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Hari *</label>
                    <select name="day_of_week" x-model="editForm.day_of_week" required
                            class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                        @foreach ($days as $num => $name)
                            <option value="{{ $num }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Mata Pelajaran *</label>
                    <input name="subject" x-model="editForm.subject" required
                           class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Jam Mulai *</label>
                        <input type="time" name="start_time" x-model="editForm.start_time" required
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Jam Selesai *</label>
                        <input type="time" name="end_time" x-model="editForm.end_time" required
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Guru (Opsional)</label>
                        <input name="teacher" x-model="editForm.teacher"
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Ruangan (Opsional)</label>
                        <input name="room" x-model="editForm.room"
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-2">Warna Label</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($colors as $hex => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="color" value="{{ $hex }}" x-model="editForm.color" class="sr-only peer">
                                <span class="block w-8 h-8 rounded-full ring-2 ring-transparent peer-checked:ring-offset-2 peer-checked:ring-brand-600 dark:peer-checked:ring-offset-night-900 transition"
                                      style="background-color: {{ $hex }}" title="{{ $label }}"></span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editModal = false"
                            class="rounded-xl border border-[#DDD7EC] dark:border-night-700 px-4 py-2.5 text-sm font-bold text-slate-600 dark:text-slate-300">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-xl bg-brand-600 hover:bg-brand-700 px-5 py-2.5 text-sm font-bold text-white">
                        Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
