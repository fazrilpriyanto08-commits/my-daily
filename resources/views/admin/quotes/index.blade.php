@extends('layouts.admin')

@section('title', 'Motivasi Harian')
@section('page_title', 'Kelola Motivasi Harian')
@section('page_subtitle', 'Kutipan aktif di sini otomatis tampil bergantian di Dashboard siswa')

@section('content')
<div class="space-y-6" x-data="{ editModal: false, editAction: '', editForm: { text: '', author: '', is_active: true } }">
    <!-- Add Quote Form -->
    <section class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-sm">
        <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white mb-4">Tambah Motivasi Baru</h3>
        <form method="POST" action="{{ route('admin.quotes.store') }}" class="space-y-3">
            @csrf
            <textarea name="text" rows="2" required placeholder="Tulis kutipan motivasi belajar singkat untuk siswa SMA/SMK..."
                      class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-4 py-2.5 text-sm outline-none focus:border-brand-500"></textarea>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-4">
                    <input type="text" name="author" placeholder="Sumber / Penulis (default: My Daily)"
                           class="w-64 max-w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2 text-sm outline-none focus:border-brand-500">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded text-brand-600">
                        <span>Aktifkan langsung</span>
                    </label>
                </div>
                <button type="submit" class="rounded-xl bg-brand-600 hover:bg-brand-700 text-white px-5 py-2 text-sm font-bold transition">+ Tambah</button>
            </div>
        </form>
    </section>

    <!-- Quotes List -->
    <div class="grid md:grid-cols-2 gap-4">
        @forelse ($quotes as $quote)
            @php $payload = ['text' => $quote->text, 'author' => $quote->author, 'is_active' => $quote->is_active]; @endphp
            <article class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-5 shadow-sm flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $quote->is_active ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-slate-100 text-slate-500 dark:bg-night-800' }}">
                            {{ $quote->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <span class="text-[11px] font-semibold text-slate-400">{{ $quote->author }}</span>
                    </div>
                    <p class="text-sm font-medium text-[#1E1B2E] dark:text-slate-100 leading-relaxed">"{{ $quote->text }}"</p>
                </div>
                <div class="flex items-center justify-end gap-1.5 pt-3 border-t border-[#EFECF7] dark:border-night-700/80">
                    <form method="POST" action="{{ route('admin.quotes.toggle', $quote) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="rounded-lg border border-[#DDD7EC] dark:border-night-700 px-2.5 py-1 text-[11px] font-bold hover:border-brand-400">
                            {{ $quote->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    <button type="button"
                            @click='editAction = "{{ route('admin.quotes.update', $quote) }}"; editForm = @json($payload); editModal = true'
                            class="rounded-lg border border-brand-200 dark:border-brand-800 px-2.5 py-1 text-[11px] font-bold text-brand-700 dark:text-brand-300">
                        Edit
                    </button>
                    <form method="POST" action="{{ route('admin.quotes.destroy', $quote) }}" onsubmit="return confirm('Hapus motivasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-rose-200 dark:border-rose-800 px-2.5 py-1 text-[11px] font-bold text-rose-600 dark:text-rose-400">
                            Hapus
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="md:col-span-2 rounded-2xl border border-dashed border-[#D8D2EC] p-8 text-center text-sm text-slate-500">Belum ada motivasi.</div>
        @endforelse
    </div>

    <!-- Edit Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-night-950/60 backdrop-blur-xs">
        <div @click.outside="editModal = false" class="w-full max-w-lg rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-2xl">
            <h3 class="text-lg font-extrabold mb-4">Edit Motivasi Harian</h3>
            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <textarea name="text" x-model="editForm.text" rows="3" required
                          class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm outline-none focus:border-brand-500"></textarea>
                <input type="text" name="author" x-model="editForm.author"
                       class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm outline-none focus:border-brand-500">
                <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" x-model="editForm.is_active" class="rounded text-brand-600">
                    <span>Aktif</span>
                </label>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="editModal = false" class="rounded-xl border px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="rounded-xl bg-brand-600 hover:bg-brand-700 text-white px-5 py-2 text-sm font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
