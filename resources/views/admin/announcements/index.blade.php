@extends('layouts.admin')

@section('title', 'Pengumuman')
@section('page_title', 'Pengumuman')
@section('page_subtitle', 'Kirim informasi atau pengingat yang langsung muncul di Dashboard siswa')

@section('content')
<div class="space-y-6" x-data="{ editModal: false, editAction: '', editForm: { title: '', body: '', level: 'info', target_level: 'all', is_active: true } }">
    <!-- Add Announcement Form -->
    <section class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-sm">
        <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white mb-4">Buat Pengumuman Baru</h3>
        <form method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-3">
            @csrf
            <div class="grid sm:grid-cols-3 gap-3">
                <input name="title" required placeholder="Judul pengumuman..."
                       class="sm:col-span-1 rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm outline-none focus:border-brand-500">
                <select name="level" class="rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm outline-none">
                    <option value="info">Info</option>
                    <option value="penting">Penting</option>
                    <option value="event">Event</option>
                </select>
                <select name="target_level" class="rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm outline-none">
                    <option value="all">Target: Semua Siswa</option>
                    <option value="SMA">Target: Khusus SMA</option>
                    <option value="SMK">Target: Khusus SMK</option>
                </select>
            </div>
            <textarea name="body" rows="2" required placeholder="Tulis isi pengumuman singkat dan jelas..."
                      class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm outline-none focus:border-brand-500"></textarea>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-brand-600">
                    <span>Tampilkan sekarang</span>
                </label>
                <button type="submit" class="rounded-xl bg-brand-600 hover:bg-brand-700 text-white px-5 py-2 text-sm font-bold transition">+ Publikasikan</button>
            </div>
        </form>
    </section>

    <!-- Announcements List -->
    <div class="space-y-3">
        @forelse ($announcements as $item)
            @php
                $payload = [
                    'title' => $item->title,
                    'body' => $item->body,
                    'level' => $item->level,
                    'target_level' => $item->target_level,
                    'is_active' => $item->is_active,
                ];
            @endphp
            <article class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="space-y-1.5 flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-1.5 text-[10px] font-bold uppercase">
                            <span class="rounded-full px-2.5 py-0.5 {{ $item->level === 'penting' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300' : ($item->level === 'event' ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' : 'bg-brand-100 text-brand-700 dark:bg-brand-900/50 dark:text-brand-300') }}">
                                {{ $item->level_label }}
                            </span>
                            <span class="rounded-full bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-300 px-2.5 py-0.5">
                                {{ $item->target_label }}
                            </span>
                            <span class="rounded-full px-2.5 py-0.5 {{ $item->is_active ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-slate-100 text-slate-400 dark:bg-night-800' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <h4 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">{{ $item->title }}</h4>
                        <p class="text-sm text-slate-600 dark:text-slate-300 whitespace-pre-line">{{ $item->body }}</p>
                        <p class="text-[11px] text-slate-400">{{ $item->created_at->format('d M Y, H:i') }} WIB</p>
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <form method="POST" action="{{ route('admin.announcements.toggle', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg border border-[#DDD7EC] dark:border-night-700 px-2.5 py-1 text-[11px] font-bold">
                                {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                        <button type="button"
                                @click='editAction = "{{ route('admin.announcements.update', $item) }}"; editForm = @json($payload); editModal = true'
                                class="rounded-lg border border-brand-200 dark:border-brand-800 px-2.5 py-1 text-[11px] font-bold text-brand-700 dark:text-brand-300">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-200 dark:border-rose-800 px-2.5 py-1 text-[11px] font-bold text-rose-600 dark:text-rose-400">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-[#D8D2EC] p-8 text-center text-sm text-slate-500">Belum ada pengumuman.</div>
        @endforelse
    </div>

    <!-- Edit Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-night-950/60 backdrop-blur-xs">
        <div @click.outside="editModal = false" class="w-full max-w-lg rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-2xl">
            <h3 class="text-lg font-extrabold mb-4">Edit Pengumuman</h3>
            <form method="POST" :action="editAction" class="space-y-3">
                @csrf
                @method('PUT')
                <input name="title" x-model="editForm.title" required
                       class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm outline-none">
                <div class="grid grid-cols-2 gap-3">
                    <select name="level" x-model="editForm.level" class="rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm outline-none">
                        <option value="info">Info</option>
                        <option value="penting">Penting</option>
                        <option value="event">Event</option>
                    </select>
                    <select name="target_level" x-model="editForm.target_level" class="rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm outline-none">
                        <option value="all">Semua Siswa</option>
                        <option value="SMA">Khusus SMA</option>
                        <option value="SMK">Khusus SMK</option>
                    </select>
                </div>
                <textarea name="body" x-model="editForm.body" rows="3" required
                          class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm outline-none"></textarea>
                <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" x-model="editForm.is_active" class="rounded text-brand-600">
                    <span>Aktif</span>
                </label>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editModal = false" class="rounded-xl border px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="rounded-xl bg-brand-600 hover:bg-brand-700 text-white px-5 py-2 text-sm font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
