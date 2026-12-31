@extends('layouts.admin')

@section('title', 'Kelola Siswa')
@section('page_title', 'Kelola Akun Siswa')
@section('page_subtitle', 'Lihat daftar siswa SMA/SMK, aktif/nonaktifkan akun, atau reset password')

@section('content')
<div class="space-y-6" x-data="{ resetModal: false, resetAction: '', resetName: '' }">
    <!-- Summary Pills -->
    <div class="flex flex-wrap gap-2">
        <span class="rounded-full bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 px-3.5 py-1.5 text-xs font-bold">Total: {{ $summary['total'] }}</span>
        <span class="rounded-full bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800/50 px-3.5 py-1.5 text-xs font-bold text-emerald-700 dark:text-emerald-300">Aktif: {{ $summary['active'] }}</span>
        <span class="rounded-full bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800/50 px-3.5 py-1.5 text-xs font-bold text-rose-700 dark:text-rose-300">Nonaktif: {{ $summary['inactive'] }}</span>
        <span class="rounded-full bg-brand-100 dark:bg-brand-900/50 px-3.5 py-1.5 text-xs font-bold text-brand-700 dark:text-brand-300">SMA: {{ $summary['sma'] }}</span>
        <span class="rounded-full bg-indigo-100 dark:bg-indigo-950/60 px-3.5 py-1.5 text-xs font-bold text-indigo-700 dark:text-indigo-300">SMK: {{ $summary['smk'] }}</span>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('admin.users.index') }}"
          class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 shadow-sm">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, telepon, sekolah..."
               class="sm:col-span-2 rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2 text-sm outline-none focus:border-brand-500">
        <select name="level" class="rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3 py-2 text-sm outline-none focus:border-brand-500">
            <option value="">Semua Jenjang</option>
            <option value="SMA" {{ $level === 'SMA' ? 'selected' : '' }}>SMA</option>
            <option value="SMK" {{ $level === 'SMK' ? 'selected' : '' }}>SMK</option>
        </select>
        <div class="flex gap-2">
            <select name="status" class="flex-1 min-w-0 rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3 py-2 text-sm outline-none focus:border-brand-500">
                <option value="">Semua Status</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit" class="rounded-xl bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 text-sm font-bold">Filter</button>
        </div>
    </form>

    <!-- Users Table -->
    <section class="rounded-2xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#FAF9FE] dark:bg-night-800/70 text-[11px] font-extrabold uppercase text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">Siswa</th>
                        <th class="px-5 py-3.5">Telepon</th>
                        <th class="px-5 py-3.5">Sekolah</th>
                        <th class="px-5 py-3.5">Aktivitas</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECF7] dark:divide-night-700/60">
                    @forelse ($students as $student)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-[#1E1B2E] dark:text-white">{{ $student->name }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $student->email }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-300 whitespace-nowrap">{{ $student->phone }}</td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full bg-brand-100 dark:bg-brand-900/50 text-brand-700 dark:text-brand-300 px-2 py-0.5 text-[10px] font-bold">{{ $student->school_level }}</span>
                                <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">{{ $student->school_name }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                {{ $student->completed_tasks_count }}/{{ $student->tasks_count }} tugas •
                                {{ $student->workspace_items_count }} catatan •
                                {{ $student->ai_prompts_count }} AI
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $student->is_active ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300' }}">
                                    {{ $student->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1.5 whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.users.toggle', $student) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-lg border px-2.5 py-1 text-[11px] font-bold transition {{ $student->is_active ? 'border-amber-200 text-amber-700 hover:bg-amber-50 dark:border-amber-800 dark:text-amber-300' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50 dark:border-emerald-800 dark:text-emerald-300' }}">
                                            {{ $student->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <button type="button"
                                            @click='resetAction = "{{ route('admin.users.password', $student) }}"; resetName = @json($student->name); resetModal = true'
                                            class="rounded-lg border border-brand-200 dark:border-brand-800 px-2.5 py-1 text-[11px] font-bold text-brand-700 dark:text-brand-300 hover:bg-brand-50 dark:hover:bg-brand-900/40">
                                        Reset PW
                                    </button>
                                    <form method="POST" action="{{ route('admin.users.destroy', $student) }}" onsubmit="return confirm('Hapus akun siswa ini beserta seluruh datanya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-rose-200 dark:border-rose-800 px-2.5 py-1 text-[11px] font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">Tidak ada siswa yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($students->hasPages())
            <div class="px-5 py-4 border-t border-[#EFECF7] dark:border-night-700">
                {{ $students->links() }}
            </div>
        @endif
    </section>

    <!-- Reset Password Modal -->
    <div x-show="resetModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-night-950/60 backdrop-blur-xs">
        <div @click.outside="resetModal = false" class="w-full max-w-md rounded-3xl bg-white dark:bg-night-900 border border-[#E8E5F3] dark:border-night-700 p-6 shadow-2xl">
            <h3 class="text-lg font-extrabold text-[#1E1B2E] dark:text-white">Reset Password Siswa</h3>
            <p class="text-xs text-slate-500 mt-1 mb-4">Atur password baru untuk <strong x-text="resetName"></strong></p>

            <form method="POST" :action="resetAction" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Password Baru (min. 6 karakter)</label>
                    <input type="text" name="password" required minlength="6" placeholder="Contoh: MyDaily2027"
                           class="w-full rounded-xl border border-[#DDD7EC] dark:border-night-700 bg-[#FAF9FE] dark:bg-night-800 px-3.5 py-2.5 text-sm outline-none focus:border-brand-500">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="resetModal = false" class="rounded-xl border border-[#DDD7EC] dark:border-night-700 px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="rounded-xl bg-brand-600 hover:bg-brand-700 text-white px-5 py-2 text-sm font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
