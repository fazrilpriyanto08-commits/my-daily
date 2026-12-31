@extends('layouts.app')

@section('title', 'My Workspace')
@section('page_title', 'My Workspace')
@section('page_subtitle', 'Tempat menyimpan catatan, materi, ide, dan dokumen pembelajaran pribadimu')

@section('content')
<div class="space-y-6"
     x-data="{
         createModal: false,
         editModal: false,
         viewModal: false,
         editAction: '',
         viewItem: { title: '', category_label: '', subject: '', content: '', file_name: '', download_url: '', file_size: '' },
         editForm: {
             title: '',
             category: 'catatan',
             subject: '',
             content: '',
             is_pinned: false,
             file_name: '',
             remove_file: false
         },
         openView(item) {
             this.viewItem = item;
             this.viewModal = true;
         },
         openEdit(item, url) {
             this.editAction = url;
             this.editForm = {
                 title: item.title || '',
                 category: item.category || 'catatan',
                 subject: item.subject || '',
                 content: item.content || '',
                 is_pinned: !!item.is_pinned,
                 file_name: item.file_name || '',
                 remove_file: false
             };
             this.editModal = true;
         }
     }">

    <!-- Category Tabs + Add Button -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('workspace.index', ['q' => $search]) }}"
               class="rounded-full px-3.5 py-1.5 text-xs font-bold transition border
               {{ $category === ''
                    ? 'bg-brand-600 text-white border-brand-600 shadow-sm'
                    : 'bg-white dark:bg-night-900 border-[#E8E5F3] dark:border-night-700 text-slate-600 dark:text-slate-300 hover:border-brand-400' }}">
                Semua ({{ $counts['all'] }})
            </a>
            @foreach ($categories as $key => $label)
                <a href="{{ route('workspace.index', ['category' => $key, 'q' => $search]) }}"
                   class="rounded-full px-3.5 py-1.5 text-xs font-bold transition border
                   {{ $category === $key
                        ? 'bg-brand-600 text-white border-brand-600 shadow-sm'
                        : 'bg-white dark:bg-night-900 border-[#E8E5F3] dark:border-night-700 text-slate-600 dark:text-slate-300 hover:border-brand-400' }}">
                    {{ $label }} ({{ $counts[$key] ?? 0 }})
                </a>
            @endforeach
        </div>

        <button @click="createModal = true"
                type="button"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-700 to-brand-500 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-600/25 hover:brightness-105 transition shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Catatan / File</span>
        </button>
    </div>

    <!-- Search Bar -->
    <form method="GET" action="{{ route('workspace.index') }}" class="flex gap-2">
        @if ($category !== '')
            <input type="hidden" name="category" value="{{ $category }}">
        @endif
        <input type="text"
               name="q"
               value="{{ $search }}"
               placeholder="Cari catatan, materi, ide, mapel, atau nama dokumen..."
               class="flex-1 min-w-0 rounded-2xl border border-[#E8E5F3] dark:border-night-700 bg-white dark:bg-night-900 px-4 py-2.5 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 outline-none shadow-sm">
        <button type="submit"
                class="rounded-2xl bg-brand-600 hover:bg-brand-700 text-white px-5 py-2.5 text-sm font-bold transition shadow-sm">
            Cari
        </button>
    </form>

    <!-- Workspace Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse ($items as $item)
            @php
                $badgeClass = match ($item->category) {
                    'materi' => 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300',
                    'ide' => 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300',
                    'dokumen' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300',
                    default => 'bg-brand-100 text-brand-700 dark:bg-brand-900/50 dark:text-brand-300',
                };
                $payload = [
                    'title' => $item->title,
                    'category' => $item->category,
                    'category_label' => $item->category_label,
                    'subject' => $item->subject,
                    'content' => $item->content,
                    'is_pinned' => $item->is_pinned,
                    'file_name' => $item->file_name,
                    'file_size' => $item->formatted_file_size,
                    'download_url' => $item->file_path ? route('workspace.download', $item) : '',
                ];
            @endphp
            <article class="rounded-2xl bg-white dark:bg-night-900 border {{ $item->is_pinned ? 'border-brand-400 dark:border-brand-600' : 'border-[#E8E5F3] dark:border-night-700' }} p-5 shadow-sm flex flex-col justify-between gap-4 hover:border-brand-300 dark:hover:border-brand-700 transition">
                <div>
                    <div class="flex items-start justify-between gap-2 mb-3">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $badgeClass }}">
                                {{ $item->category_label }}
                            </span>
                            @if ($item->subject)
                                <span class="rounded-full bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-300 px-2.5 py-0.5 text-[11px] font-semibold">
                                    {{ $item->subject }}
                                </span>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('workspace.pin', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    title="{{ $item->is_pinned ? 'Lepas sematan' : 'Sematkan' }}"
                                    class="p-1.5 rounded-lg transition {{ $item->is_pinned ? 'text-brand-600 dark:text-brand-300 bg-brand-50 dark:bg-brand-900/40' : 'text-slate-400 hover:text-brand-600 hover:bg-brand-50 dark:hover:bg-night-800' }}">
                                <svg class="w-4 h-4" fill="{{ $item->is_pinned ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <button type="button" @click='openView(@json($payload))' class="text-left w-full group">
                        <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-300 transition line-clamp-2">
                            {{ $item->title }}
                        </h3>
                        @if ($item->content)
                            <p class="mt-2 text-xs sm:text-sm text-slate-500 dark:text-slate-400 leading-relaxed line-clamp-4 whitespace-pre-line">{{ $item->content }}</p>
                        @endif
                    </button>

                    @if ($item->file_path)
                        <a href="{{ route('workspace.download', $item) }}"
                           class="mt-3 flex items-center justify-between gap-2 rounded-xl bg-[#FAF9FE] dark:bg-night-800 border border-[#E8E5F3] dark:border-night-700 px-3 py-2 text-xs hover:border-brand-400 transition">
                            <span class="flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 text-brand-600 dark:text-brand-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                </svg>
                                <span class="font-semibold text-[#1E1B2E] dark:text-slate-200 truncate">{{ $item->file_name }}</span>
                            </span>
                            <span class="text-[10px] font-bold text-slate-400 shrink-0">{{ $item->formatted_file_size }}</span>
                        </a>
                    @endif
                </div>

                <div class="pt-3 border-t border-[#EFECF7] dark:border-night-700/80 flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">{{ $item->updated_at->diffForHumans() }}</span>

                    <div class="flex items-center gap-1">
                        <button type="button"
                                @click='openView(@json($payload))'
                                class="px-2.5 py-1 rounded-lg text-xs font-bold text-brand-600 dark:text-brand-300 hover:bg-brand-50 dark:hover:bg-night-800 transition">
                            Baca
                        </button>
                        <button type="button"
                                @click='openEdit(@json($payload), "{{ route('workspace.update', $item) }}")'
                                class="p-1.5 rounded-lg text-slate-400 hover:text-brand-600 hover:bg-brand-50 dark:hover:bg-night-800 transition"
                                title="Edit">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        <form method="POST" action="{{ route('workspace.destroy', $item) }}" onsubmit="return confirm('Hapus item ini dari My Workspace?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition"
                                    title="Hapus">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="md:col-span-2 xl:col-span-3 rounded-3xl bg-white dark:bg-night-900 border border-dashed border-[#D8D2EC] dark:border-night-700 p-10 text-center">
                <div class="mx-auto w-14 h-14 rounded-2xl bg-brand-100 dark:bg-brand-900/50 text-brand-600 dark:text-brand-300 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-base font-extrabold text-[#1E1B2E] dark:text-white">My Workspace masih kosong</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 mb-5">Simpan ringkasan pelajaran, ide proyek, atau upload PDF/PPT/gambar materi belajarmu.</p>
                <button @click="createModal = true"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white px-5 py-2.5 text-sm font-bold transition">
                    + Tambah Item Pertama
                </button>
            </div>
        @endforelse
    </div>

    <!-- View Modal -->
    <div x-show="viewModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-night-950/60 backdrop-blur-xs">
        <div @click.outside="viewModal = false"
             class="w-full max-w-2xl max-h-[85vh] overflow-y-auto rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="rounded-full bg-brand-100 dark:bg-brand-900/50 text-brand-700 dark:text-brand-300 px-2.5 py-0.5 text-[11px] font-bold" x-text="viewItem.category_label"></span>
                        <span x-show="viewItem.subject" class="rounded-full bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-300 px-2.5 py-0.5 text-[11px] font-semibold" x-text="viewItem.subject"></span>
                    </div>
                    <h3 class="text-xl font-extrabold text-[#1E1B2E] dark:text-white" x-text="viewItem.title"></h3>
                </div>
                <button @click="viewModal = false" class="p-1.5 rounded-lg text-slate-400 hover:bg-brand-50 dark:hover:bg-night-800">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="rounded-2xl bg-[#FAF9FE] dark:bg-night-800/80 border border-[#EFECF7] dark:border-night-700 p-4 text-sm text-[#1E1B2E] dark:text-slate-200 leading-relaxed whitespace-pre-line"
                 x-text="viewItem.content || 'Tidak ada isi catatan teks.'"></div>

            <template x-if="viewItem.download_url">
                <a :href="viewItem.download_url"
                   class="mt-4 inline-flex items-center gap-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white px-4 py-2.5 text-sm font-bold transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Download <span x-text="viewItem.file_name"></span> (<span x-text="viewItem.file_size"></span>)</span>
                </a>
            </template>
        </div>
    </div>

    <!-- Create Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-night-950/60 backdrop-blur-xs">
        <div @click.outside="createModal = false"
             class="w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-extrabold text-[#1E1B2E] dark:text-white">Tambah ke My Workspace</h3>
                <button @click="createModal = false" class="p-1.5 rounded-lg text-slate-400 hover:bg-brand-50 dark:hover:bg-night-800">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('workspace.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Judul *</label>
                    <input name="title" required placeholder="Contoh: Rangkuman Bab 4 — Basis Data"
                           class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Kategori</label>
                        <select name="category" class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Mata Pelajaran</label>
                        <input name="subject" placeholder="Contoh: Informatika / Fisika"
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Isi Catatan / Materi / Ide</label>
                    <textarea name="content" rows="5" placeholder="Tulis catatan lengkap, poin penting, atau ide proyekmu di sini..."
                              class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Lampiran Dokumen (Opsional, maks. 10 MB)</label>
                    <input type="file" name="file"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.webp,.zip"
                           class="w-full rounded-xl border border-dashed border-[#C7BFE3] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-600 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-brand-700">
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-300 cursor-pointer">
                    <input type="checkbox" name="is_pinned" value="1" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    <span>Sematkan di bagian paling atas</span>
                </label>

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
             class="w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-extrabold text-[#1E1B2E] dark:text-white">Edit Item Workspace</h3>
                <button @click="editModal = false" class="p-1.5 rounded-lg text-slate-400 hover:bg-brand-50 dark:hover:bg-night-800">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" :action="editAction" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Judul *</label>
                    <input name="title" x-model="editForm.title" required
                           class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Kategori</label>
                        <select name="category" x-model="editForm.category" class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Mata Pelajaran</label>
                        <input name="subject" x-model="editForm.subject"
                               class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Isi Catatan / Materi / Ide</label>
                    <textarea name="content" x-model="editForm.content" rows="5"
                              class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm text-[#1E1B2E] dark:text-white outline-none focus:border-brand-500"></textarea>
                </div>

                <template x-if="editForm.file_name">
                    <div class="flex items-center justify-between rounded-xl bg-[#FAF9FE] dark:bg-night-800 border border-[#E8E5F3] dark:border-night-700 px-3 py-2 text-xs">
                        <span class="truncate font-semibold text-slate-700 dark:text-slate-200">File saat ini: <span x-text="editForm.file_name"></span></span>
                        <label class="inline-flex items-center gap-1.5 text-rose-600 dark:text-rose-400 font-bold shrink-0 cursor-pointer ml-2">
                            <input type="checkbox" name="remove_file" value="1" x-model="editForm.remove_file" class="rounded border-rose-300 text-rose-600">
                            <span>Hapus file</span>
                        </label>
                    </div>
                </template>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-1">Ganti / Upload File Baru (Opsional)</label>
                    <input type="file" name="file"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.webp,.zip"
                           class="w-full rounded-xl border border-dashed border-[#C7BFE3] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-600 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-brand-700">
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-300 cursor-pointer">
                    <input type="checkbox" name="is_pinned" value="1" x-model="editForm.is_pinned" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    <span>Sematkan di bagian paling atas</span>
                </label>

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
