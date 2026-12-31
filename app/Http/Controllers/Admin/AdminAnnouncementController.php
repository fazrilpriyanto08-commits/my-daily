<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminAnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::with('creator')->latest()->get();

        return view('admin.announcements.index', compact('announcements'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:1500'],
            'level' => ['required', Rule::in(['info', 'penting', 'event'])],
            'target_level' => ['required', Rule::in(['all', 'SMA', 'SMK'])],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'body.required' => 'Isi pengumuman wajib diisi.',
        ]);

        Announcement::create([
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'body' => $validated['body'],
            'level' => $validated['level'],
            'target_level' => $validated['target_level'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:1500'],
            'level' => ['required', Rule::in(['info', 'penting', 'event'])],
            'target_level' => ['required', Rule::in(['all', 'SMA', 'SMK'])],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'body.required' => 'Isi pengumuman wajib diisi.',
        ]);

        $announcement->update([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'level' => $validated['level'],
            'target_level' => $validated['target_level'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function toggle(Announcement $announcement): RedirectResponse
    {
        $announcement->update(['is_active' => ! $announcement->is_active]);

        return back()->with('success', 'Status pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}
