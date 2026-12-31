<?php

namespace App\Http\Controllers;

use App\Models\WorkspaceItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WorkspaceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $categories = WorkspaceItem::CATEGORIES;

        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');

        $query = $user->workspaceItems();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('file_name', 'like', "%{$search}%");
            });
        }

        if (array_key_exists($category, $categories)) {
            $query->where('category', $category);
        }

        $items = $query
            ->orderByDesc('is_pinned')
            ->latest()
            ->get();

        $counts = [
            'all' => $user->workspaceItems()->count(),
            'catatan' => $user->workspaceItems()->where('category', 'catatan')->count(),
            'materi' => $user->workspaceItems()->where('category', 'materi')->count(),
            'ide' => $user->workspaceItems()->where('category', 'ide')->count(),
            'dokumen' => $user->workspaceItems()->where('category', 'dokumen')->count(),
        ];

        return view('workspace.index', compact('items', 'categories', 'counts', 'search', 'category'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', Rule::in(array_keys(WorkspaceItem::CATEGORIES))],
            'subject' => ['nullable', 'string', 'max:100'],
            'content' => ['nullable', 'string', 'max:15000'],
            'file' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,webp,zip'],
        ], [
            'title.required' => 'Judul catatan atau dokumen wajib diisi.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
            'file.mimes' => 'Format file harus PDF, DOC/DOCX, PPT/PPTX, XLS/XLSX, TXT, ZIP, atau gambar.',
        ]);

        $data = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'subject' => $validated['subject'] ?? null,
            'content' => $validated['content'] ?? null,
            'is_pinned' => $request->boolean('is_pinned'),
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('workspace/' . $request->user()->id, 'local');
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_mime'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        $request->user()->workspaceItems()->create($data);

        return redirect()->route('workspace.index')
            ->with('success', 'Item berhasil disimpan ke My Workspace.');
    }

    public function update(Request $request, WorkspaceItem $workspaceItem): RedirectResponse
    {
        abort_unless($workspaceItem->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', Rule::in(array_keys(WorkspaceItem::CATEGORIES))],
            'subject' => ['nullable', 'string', 'max:100'],
            'content' => ['nullable', 'string', 'max:15000'],
            'file' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,webp,zip'],
            'remove_file' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul catatan atau dokumen wajib diisi.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
            'file.mimes' => 'Format file harus PDF, DOC/DOCX, PPT/PPTX, XLS/XLSX, TXT, ZIP, atau gambar.',
        ]);

        $data = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'subject' => $validated['subject'] ?? null,
            'content' => $validated['content'] ?? null,
            'is_pinned' => $request->boolean('is_pinned'),
        ];

        if ($request->boolean('remove_file') && $workspaceItem->file_path) {
            Storage::disk('local')->delete($workspaceItem->file_path);
            $data['file_path'] = null;
            $data['file_name'] = null;
            $data['file_mime'] = null;
            $data['file_size'] = null;
        }

        if ($request->hasFile('file')) {
            if ($workspaceItem->file_path) {
                Storage::disk('local')->delete($workspaceItem->file_path);
            }
            $file = $request->file('file');
            $data['file_path'] = $file->store('workspace/' . $request->user()->id, 'local');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_mime'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        $workspaceItem->update($data);

        return back()->with('success', 'Item Workspace berhasil diperbarui.');
    }

    public function togglePin(Request $request, WorkspaceItem $workspaceItem): RedirectResponse
    {
        abort_unless($workspaceItem->user_id === $request->user()->id, 403);

        $workspaceItem->update([
            'is_pinned' => ! $workspaceItem->is_pinned,
        ]);

        return back();
    }

    public function download(Request $request, WorkspaceItem $workspaceItem): StreamedResponse
    {
        abort_unless($workspaceItem->user_id === $request->user()->id, 403);
        abort_unless($workspaceItem->file_path && Storage::disk('local')->exists($workspaceItem->file_path), 404);

        return Storage::disk('local')->download(
            $workspaceItem->file_path,
            $workspaceItem->file_name ?: 'dokumen'
        );
    }

    public function destroy(Request $request, WorkspaceItem $workspaceItem): RedirectResponse
    {
        abort_unless($workspaceItem->user_id === $request->user()->id, 403);

        if ($workspaceItem->file_path) {
            Storage::disk('local')->delete($workspaceItem->file_path);
        }

        $workspaceItem->delete();

        return back()->with('success', 'Item berhasil dihapus dari My Workspace.');
    }
}
