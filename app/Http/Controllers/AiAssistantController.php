<?php

namespace App\Http\Controllers;

use App\Models\AiMessage;
use App\Services\StudyAssistantService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AiAssistantController extends Controller
{
    public function index(Request $request, StudyAssistantService $assistant): View
    {
        $messages = $request->user()
            ->aiMessages()
            ->oldest()
            ->get();

        $isGeminiActive = $assistant->isGeminiConfigured();

        return view('assistant.index', compact('messages', 'isGeminiActive'));
    }

    public function send(Request $request, StudyAssistantService $assistant): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:4000', 'required_without:image'],
            'mode' => ['nullable', Rule::in(['general', 'explain', 'summary', 'quiz'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'message.required_without' => 'Tulis pertanyaan atau lampirkan foto soal terlebih dahulu.',
            'image.image' => 'File lampiran harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $user = $request->user();
        $mode = $validated['mode'] ?? 'general';
        $messageText = trim((string) ($validated['message'] ?? ''));

        $imagePath = null;
        $imageName = null;
        $imageMime = null;
        $imageData = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = $file->getClientOriginalName();
            $imageMime = $file->getClientMimeType() ?: 'image/jpeg';

            // Read bytes directly from uploaded temp file (works reliably on serverless/Vercel too)
            $rawBytes = @file_get_contents($file->getRealPath());
            if ($rawBytes !== false) {
                $imageData = [
                    'mime_type' => $imageMime,
                    'data' => base64_encode($rawBytes),
                ];
            }

            try {
                $imagePath = $file->store('assistant/' . $user->id, 'local');
            } catch (\Throwable) {
                $imagePath = null;
            }

            if ($messageText === '') {
                $messageText = match ($mode) {
                    'summary' => 'Tolong rangkum materi atau catatan yang ada pada gambar ini.',
                    'quiz' => 'Tolong buatkan latihan soal beserta pembahasan berdasarkan materi pada gambar ini.',
                    default => 'Tolong baca dan bahas soal atau materi pada gambar ini secara lengkap langkah demi langkah.',
                };
            }
        }

        $history = $user->aiMessages()->latest()->take(10)->get()->reverse()->values();

        $user->aiMessages()->create([
            'role' => 'user',
            'mode' => $mode,
            'content' => $messageText,
            'image_path' => $imagePath,
            'image_name' => $imageName,
            'image_mime' => $imageMime,
        ]);

        $result = $assistant->generateReply($user, $messageText, $mode, $history, $imageData);

        $user->aiMessages()->create([
            'role' => 'assistant',
            'mode' => $mode,
            'content' => $result['reply'],
        ]);

        return redirect()->route('assistant.index');
    }

    public function image(Request $request, AiMessage $aiMessage): StreamedResponse
    {
        abort_unless($aiMessage->user_id === $request->user()->id, 403);
        abort_unless($aiMessage->image_path && Storage::disk('local')->exists($aiMessage->image_path), 404);

        return Storage::disk('local')->response($aiMessage->image_path);
    }

    public function saveToWorkspace(Request $request, AiMessage $aiMessage): RedirectResponse
    {
        abort_unless(
            $aiMessage->user_id === $request->user()->id && $aiMessage->role === 'assistant',
            403
        );

        $cleanContent = preg_replace('/\n*_Catatan:\s*Saat ini berjalan di.*?_\s*$/isu', '', $aiMessage->content) ?? $aiMessage->content;
        $cleanContent = trim($cleanContent);

        $firstLine = collect(preg_split('/\R+/', $cleanContent) ?: [])
            ->map(fn (string $line) => trim(preg_replace('/[*_`#]+/', '', $line) ?? $line))
            ->first(fn (string $line) => $line !== '');

        $title = $firstLine
            ? Str::limit($firstLine, 100)
            : 'Catatan AI Study Assistant';

        $category = in_array($aiMessage->mode, ['explain', 'summary'], true) ? 'materi' : 'catatan';

        $request->user()->workspaceItems()->create([
            'title' => $title,
            'category' => $category,
            'subject' => 'AI Study Assistant',
            'content' => $cleanContent,
            'is_pinned' => false,
        ]);

        return redirect()->route('assistant.index')
            ->with('success', 'Jawaban AI berhasil disimpan ke My Workspace!');
    }

    public function clear(Request $request): RedirectResponse
    {
        $user = $request->user();
        $paths = $user->aiMessages()->whereNotNull('image_path')->pluck('image_path');
        foreach ($paths as $path) {
            Storage::disk('local')->delete($path);
        }

        $user->aiMessages()->delete();

        return redirect()->route('assistant.index')
            ->with('success', 'Riwayat percakapan berhasil dibersihkan.');
    }
}
