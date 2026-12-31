@extends('layouts.app')

@section('title', 'AI Study Assistant')
@section('page_title', 'AI Study Assistant')
@section('page_subtitle', 'Asisten belajar untuk menjelaskan materi, membuat rangkuman, dan latihan soal')

@push('head')
<style>
    .ai-prose { font-size: 0.9rem; line-height: 1.7; }
    .ai-prose > * + * { margin-top: 0.65rem; }
    .ai-prose h1, .ai-prose h2, .ai-prose h3, .ai-prose h4 {
        font-weight: 800;
        color: #2E1065;
        line-height: 1.35;
        margin-top: 1rem;
        margin-bottom: 0.35rem;
    }
    .dark .ai-prose h1, .dark .ai-prose h2, .dark .ai-prose h3, .dark .ai-prose h4 {
        color: #EDE9FE;
    }
    .ai-prose h1 { font-size: 1.15rem; }
    .ai-prose h2 { font-size: 1.05rem; }
    .ai-prose h3 { font-size: 0.96rem; }
    .ai-prose h4 { font-size: 0.9rem; }
    .ai-prose > :first-child { margin-top: 0; }
    .ai-prose strong { font-weight: 700; color: #1E1B2E; }
    .dark .ai-prose strong { color: #FFFFFF; }
    .ai-prose em { font-style: italic; opacity: 0.92; }
    .ai-prose ul { list-style-type: disc; padding-left: 1.35rem; margin-top: 0.35rem; }
    .ai-prose ol { list-style-type: decimal; padding-left: 1.35rem; margin-top: 0.35rem; }
    .ai-prose li { margin-top: 0.25rem; }
    .ai-prose li > ul, .ai-prose li > ol { margin-top: 0.2rem; }
    .ai-prose li::marker { color: #7C3AED; font-weight: 700; }
    .dark .ai-prose li::marker { color: #A78BFA; }
    .ai-prose code {
        background: #EDE9FE;
        color: #5B21B6;
        padding: 0.12rem 0.4rem;
        border-radius: 0.4rem;
        font-size: 0.82em;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }
    .dark .ai-prose code {
        background: #2D264D;
        color: #DDD6FE;
    }
    .ai-prose pre {
        background: #1E1B2E;
        color: #F3F1FC;
        padding: 0.85rem 1rem;
        border-radius: 0.85rem;
        overflow-x: auto;
        font-size: 0.82rem;
        line-height: 1.55;
        margin-top: 0.6rem;
    }
    .dark .ai-prose pre {
        background: #0E0B1A;
        border: 1px solid #2D264D;
    }
    .ai-prose pre code {
        background: transparent;
        color: inherit;
        padding: 0;
        font-size: inherit;
    }
    .ai-prose blockquote {
        border-left: 3px solid #7C3AED;
        padding: 0.35rem 0.85rem;
        background: rgba(124, 58, 237, 0.06);
        border-radius: 0 0.65rem 0.65rem 0;
        color: #4A4366;
    }
    .dark .ai-prose blockquote {
        background: rgba(167, 139, 250, 0.08);
        color: #DDD6FE;
    }
    .ai-prose hr {
        border: 0;
        border-top: 1px solid #E8E5F3;
        margin: 0.9rem 0;
    }
    .dark .ai-prose hr { border-top-color: #2D264D; }
    .ai-prose table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.82rem;
        display: block;
        overflow-x: auto;
        margin-top: 0.6rem;
    }
    .ai-prose th, .ai-prose td {
        border: 1px solid #E8E5F3;
        padding: 0.45rem 0.65rem;
        text-align: left;
    }
    .dark .ai-prose th, .dark .ai-prose td { border-color: #2D264D; }
    .ai-prose th {
        background: #EDE9FE;
        color: #2E1065;
        font-weight: 700;
    }
    .dark .ai-prose th {
        background: #211B3A;
        color: #EDE9FE;
    }
    .ai-prose a { color: #7C3AED; text-decoration: underline; }
    .dark .ai-prose a { color: #A78BFA; }
</style>
@endpush

@section('content')

<div class="max-w-4xl mx-auto flex flex-col h-[calc(100vh-11.5rem)] lg:h-[calc(100vh-9.5rem)] rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 shadow-sm overflow-hidden"
     x-data="{
         mode: 'general',
         prompt: '',
         sending: false,
         imagePreview: null,
         imageName: '',
         imageSize: '',
         zoomUrl: null,
         usePreset(mode, text) {
             this.mode = mode;
             this.prompt = text;
             this.$nextTick(() => this.$refs.chatInput.focus());
         },
         onFileChange(file) {
             if (!file) {
                 this.clearImage();
                 return;
             }
             if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                 alert('Format foto harus JPG, PNG, atau WEBP.');
                 this.clearImage();
                 return;
             }
             if (file.size > 5 * 1024 * 1024) {
                 alert('Ukuran foto maksimal 5 MB.');
                 this.clearImage();
                 return;
             }
             this.imageName = file.name || 'gambar.png';
             this.imageSize = file.size >= 1048576
                 ? (file.size / 1048576).toFixed(1) + ' MB'
                 : Math.max(1, Math.round(file.size / 1024)) + ' KB';
             if (this.imagePreview) URL.revokeObjectURL(this.imagePreview);
             this.imagePreview = URL.createObjectURL(file);
         },
         clearImage() {
             if (this.imagePreview) URL.revokeObjectURL(this.imagePreview);
             this.imagePreview = null;
             this.imageName = '';
             this.imageSize = '';
             if (this.$refs.imageInput) this.$refs.imageInput.value = '';
         },
         handlePaste(e) {
             const items = (e.clipboardData || window.clipboardData)?.items || [];
             for (const item of items) {
                 if (item.type && item.type.startsWith('image/')) {
                     const file = item.getAsFile();
                     if (file && this.$refs.imageInput) {
                         const dt = new DataTransfer();
                         dt.items.add(file);
                         this.$refs.imageInput.files = dt.files;
                         this.onFileChange(file);
                         e.preventDefault();
                     }
                     break;
                 }
             }
         },
         handleEnter(e) {
             if (e.key === 'Enter' && !e.shiftKey) {
                 e.preventDefault();
                 if ((this.prompt.trim().length > 0 || this.imagePreview) && !this.sending) {
                     this.sending = true;
                     e.target.closest('form').submit();
                 }
             }
         }
     }">

    <!-- Header Bar -->
    <div class="px-5 py-4 border-b border-[#EFECF7] dark:border-night-700/80 flex flex-wrap items-center justify-between gap-3 bg-[#FAF9FE] dark:bg-night-800/50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-brand-700 to-brand-500 text-white flex items-center justify-center shadow-md shadow-brand-600/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-extrabold text-[#1E1B2E] dark:text-white">AI Study Assistant</h3>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <span class="w-2 h-2 rounded-full {{ $isGeminiActive ? 'bg-emerald-500' : 'bg-brand-500' }}"></span>
                    <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                        {{ $isGeminiActive ? 'Gemini AI Aktif' : 'Mode Cerdas Lokal (siap API Gemini)' }}
                    </span>
                </div>
            </div>
        </div>

        @if ($messages->isNotEmpty())
            <form method="POST" action="{{ route('assistant.clear') }}" onsubmit="return confirm('Bersihkan semua riwayat percakapan?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-white dark:bg-night-900 px-3 py-1.5 text-xs font-bold text-slate-600 dark:text-slate-300 hover:border-rose-400 hover:text-rose-600 transition">
                    Bersihkan Chat
                </button>
            </form>
        @endif
    </div>

    <!-- Messages Container -->
    <div id="chatScroll" class="flex-1 overflow-y-auto px-4 sm:px-6 py-5 space-y-4">
        @if ($messages->isEmpty())
            <div class="h-full flex flex-col items-center justify-center text-center py-6 px-4">
                <div class="w-16 h-16 rounded-3xl bg-brand-100 dark:bg-brand-900/50 text-brand-600 dark:text-brand-300 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h4 class="text-lg font-extrabold text-[#1E1B2E] dark:text-white">
                    Halo, {{ auth()->user()->first_name }}! Mau belajar apa hari ini?
                </h4>
                <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400 max-w-md">
                    Tanyakan konsep yang sulit, tempel materi untuk dirangkum, atau minta latihan soal untuk persiapan ulangan.
                </p>

                <div class="grid sm:grid-cols-2 gap-2.5 mt-6 w-full max-w-xl text-left">
                    <button type="button"
                            @click="usePreset('explain', 'Jelaskan konsep Teorema Pythagoras dengan contoh sederhana')"
                            class="rounded-2xl border border-[#E8E5F3] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800/70 p-3.5 hover:border-brand-400 transition">
                        <p class="text-xs font-extrabold text-brand-700 dark:text-brand-300">Jelaskan Materi</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Konsep Teorema Pythagoras + contoh</p>
                    </button>
                    <button type="button"
                            @click="$refs.imageInput.click()"
                            class="rounded-2xl border border-[#E8E5F3] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800/70 p-3.5 hover:border-brand-400 transition">
                        <p class="text-xs font-extrabold text-brand-700 dark:text-brand-300">Foto / Upload Soal</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Kirim gambar soal untuk dibahas AI</p>
                    </button>
                    <button type="button"
                            @click="usePreset('summary', 'Rangkum materi Hukum Newton I, II, dan III')"
                            class="rounded-2xl border border-[#E8E5F3] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800/70 p-3.5 hover:border-brand-400 transition">
                        <p class="text-xs font-extrabold text-brand-700 dark:text-brand-300">Buat Rangkuman</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Poin penting Hukum Newton</p>
                    </button>
                    <button type="button"
                            @click="usePreset('quiz', 'Buatkan latihan soal Matematika aljabar dasar')"
                            class="rounded-2xl border border-[#E8E5F3] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800/70 p-3.5 hover:border-brand-400 transition">
                        <p class="text-xs font-extrabold text-brand-700 dark:text-brand-300">Latihan Soal</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Kuis Matematika + pembahasan</p>
                    </button>
                </div>
            </div>
        @else
            @foreach ($messages as $msg)
                @if ($msg->role === 'user')
                    <div class="flex justify-end">
                        <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl rounded-tr-sm bg-gradient-to-r from-brand-700 to-brand-500 text-white px-4 py-3 shadow-sm">
                            @if ($msg->image_url)
                                <button type="button"
                                        @click="zoomUrl = '{{ $msg->image_url }}'"
                                        class="block mb-2 rounded-xl overflow-hidden border border-white/25 hover:opacity-95 transition">
                                    <img src="{{ $msg->image_url }}"
                                         alt="{{ $msg->image_name ?: 'Foto soal' }}"
                                         class="max-h-56 w-auto max-w-full object-contain bg-black/20">
                                </button>
                            @endif
                            <p class="text-sm leading-relaxed whitespace-pre-line">{{ $msg->content }}</p>
                            <p class="text-[10px] text-brand-100/80 mt-1 text-right">{{ $msg->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                @else
                    <div class="flex items-start gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-brand-100 dark:bg-brand-900/60 text-brand-600 dark:text-brand-300 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                            </svg>
                        </div>
                        <div class="max-w-[88%] sm:max-w-[82%] rounded-2xl rounded-tl-sm bg-[#FAF9FE] dark:bg-night-800 border border-[#E8E5F3] dark:border-night-700 px-4 sm:px-5 py-3.5 text-[#2D264D] dark:text-slate-200 shadow-2xs"
                             x-data="{ copied: false, copyText(text) { navigator.clipboard.writeText(text).then(() => { this.copied = true; setTimeout(() => this.copied = false, 2000); }); } }">
                            <div class="ai-prose">{!! \App\Support\AiMarkdown::toHtml($msg->content) !!}</div>
                            <div class="mt-3 pt-2.5 border-t border-[#E8E5F3]/80 dark:border-night-700/80 flex flex-wrap items-center justify-between gap-2">
                                <p class="text-[10px] font-medium text-slate-400">{{ $msg->created_at->format('H:i') }}</p>
                                <div class="flex items-center gap-1.5">
                                    <button type="button"
                                            @click='copyText(@json($msg->content))'
                                            class="inline-flex items-center gap-1 rounded-lg border border-[#DDD7EC] dark:border-night-700 bg-white dark:bg-night-900 hover:border-brand-400 px-2.5 py-1 text-[11px] font-bold text-slate-600 dark:text-slate-300 transition">
                                        <svg x-show="!copied" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                        <svg x-show="copied" x-cloak class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span x-text="copied ? 'Disalin!' : 'Salin'"></span>
                                    </button>
                                    <form method="POST" action="{{ route('assistant.save', $msg) }}">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 rounded-lg bg-brand-100/80 dark:bg-brand-900/50 hover:bg-brand-200 dark:hover:bg-brand-900/80 px-2.5 py-1 text-[11px] font-bold text-brand-700 dark:text-brand-300 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                            </svg>
                                            <span>Simpan ke Workspace</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        @endif
    </div>

    <!-- Input Area -->
    <div class="p-3 sm:p-4 border-t border-[#EFECF7] dark:border-night-700/80 bg-[#FAF9FE] dark:bg-night-800/40">
        <!-- Mode Pills -->
        <div class="flex flex-wrap gap-1.5 mb-2.5">
            @foreach ([
                'general' => 'Umum',
                'explain' => 'Jelaskan Materi',
                'summary' => 'Buat Rangkuman',
                'quiz' => 'Latihan Soal',
            ] as $key => $label)
                <button type="button"
                        @click="mode = '{{ $key }}'"
                        :class="mode === '{{ $key }}'
                            ? 'bg-brand-600 text-white border-brand-600'
                            : 'bg-white dark:bg-night-900 text-slate-600 dark:text-slate-300 border-[#DDD7EC] dark:border-night-700 hover:border-brand-400'"
                        class="rounded-full border px-3 py-1 text-[11px] font-bold transition">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <form method="POST" action="{{ route('assistant.send') }}" enctype="multipart/form-data" @submit="sending = true" class="space-y-2.5">
            @csrf
            <input type="hidden" name="mode" :value="mode">
            <input x-ref="imageInput"
                   type="file"
                   name="image"
                   accept="image/jpeg,image/png,image/webp"
                   @change="onFileChange($event.target.files[0])"
                   class="hidden">

            <!-- Selected Image Preview -->
            <div x-show="imagePreview" x-cloak
                 class="flex items-center gap-3 rounded-2xl border border-brand-200 dark:border-brand-800 bg-brand-50/70 dark:bg-brand-950/40 p-2">
                <img :src="imagePreview" alt="Preview foto soal" class="w-12 h-12 rounded-xl object-cover border border-brand-200 dark:border-brand-700 shrink-0">
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-[#1E1B2E] dark:text-white truncate" x-text="imageName"></p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Siap dikirim ke Gemini AI • <span x-text="imageSize"></span></p>
                </div>
                <button type="button"
                        @click="clearImage()"
                        class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition"
                        title="Hapus foto">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="flex items-end gap-2">
                <!-- Photo Upload / Camera Button -->
                <button type="button"
                        @click="$refs.imageInput.click()"
                        class="rounded-2xl border border-[#DDD7EC] dark:border-night-700 bg-white dark:bg-night-900 hover:border-brand-400 p-3 text-brand-600 dark:text-brand-300 transition shrink-0"
                        title="Upload atau foto soal (JPG, PNG, WEBP maks. 5 MB)"
                        aria-label="Upload atau foto soal">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>

                <textarea x-ref="chatInput"
                          name="message"
                          x-model="prompt"
                          @keydown="handleEnter($event)"
                          @paste="handlePaste($event)"
                          rows="1"
                          :required="!imagePreview"
                          placeholder="Tulis pertanyaan atau tempel/upload foto soal (Ctrl+V)..."
                          class="flex-1 min-w-0 max-h-32 resize-none rounded-2xl border border-[#DDD7EC] dark:border-night-700 bg-white dark:bg-night-900 px-4 py-3 text-sm text-[#1E1B2E] dark:text-white placeholder:text-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none"></textarea>

                <button type="submit"
                        :disabled="sending"
                        class="rounded-2xl bg-gradient-to-r from-brand-700 to-brand-500 px-4 sm:px-5 py-3 text-sm font-bold text-white shadow-md shadow-brand-600/25 hover:brightness-105 disabled:opacity-60 transition shrink-0 flex items-center gap-1.5">
                    <span x-text="sending ? 'Mengirim...' : 'Kirim'"></span>
                    <svg x-show="!sending" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <!-- Image Zoom Lightbox Modal -->
    <div x-show="zoomUrl"
         x-cloak
         x-transition.opacity
         @click="zoomUrl = null"
         @keydown.escape.window="zoomUrl = null"
         class="fixed inset-0 z-50 bg-night-950/85 backdrop-blur-xs flex items-center justify-center p-4">
        <button type="button"
                @click="zoomUrl = null"
                class="absolute top-4 right-4 p-2 rounded-full bg-white/15 hover:bg-white/25 text-white transition"
                aria-label="Tutup pratinjau">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <img :src="zoomUrl" alt="Foto soal diperbesar" @click.stop class="max-h-[90vh] max-w-[92vw] rounded-2xl shadow-2xl object-contain">
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const box = document.getElementById('chatScroll');
        if (box) {
            box.scrollTop = box.scrollHeight;
        }
    })();
</script>
@endpush
