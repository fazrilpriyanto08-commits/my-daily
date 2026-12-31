<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $level = (string) $request->query('level', '');
        $status = (string) $request->query('status', '');

        $query = User::where('role', 'student')
            ->withCount([
                'tasks',
                'tasks as completed_tasks_count' => fn ($q) => $q->where('status', 'done'),
                'workspaceItems',
                'aiMessages as ai_prompts_count' => fn ($q) => $q->where('role', 'user'),
            ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('school_name', 'like', "%{$search}%");
            });
        }

        if (in_array($level, ['SMA', 'SMK'], true)) {
            $query->where('school_level', $level);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $students = $query->latest()->paginate(15)->withQueryString();

        $summary = [
            'total' => User::where('role', 'student')->count(),
            'active' => User::where('role', 'student')->where('is_active', true)->count(),
            'inactive' => User::where('role', 'student')->where('is_active', false)->count(),
            'sma' => User::where('role', 'student')->where('school_level', 'SMA')->count(),
            'smk' => User::where('role', 'student')->where('school_level', 'SMK')->count(),
        ];

        return view('admin.users.index', compact('students', 'summary', 'search', 'level', 'status'));
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        abort_if($user->id === $request->user()->id || $user->isAdmin(), 403, 'Tidak dapat menonaktifkan akun admin.');

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with(
            'success',
            $user->is_active
                ? "Akun {$user->name} berhasil diaktifkan kembali."
                : "Akun {$user->name} berhasil dinonaktifkan."
        );
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin() && $user->id !== $request->user()->id, 403);

        $validated = $request->validate([
            'password' => ['required', 'string', Password::min(6)],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
        ]);

        $user->update(['password' => $validated['password']]);

        return back()->with('success', "Password untuk {$user->name} berhasil direset.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->id === $request->user()->id || $user->isAdmin(), 403, 'Tidak dapat menghapus akun admin.');

        // Remove user's private uploaded files
        Storage::disk('local')->deleteDirectory('avatars/' . $user->id);
        Storage::disk('local')->deleteDirectory('workspace/' . $user->id);
        Storage::disk('local')->deleteDirectory('assistant/' . $user->id);

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Akun {$name} dan seluruh datanya berhasil dihapus.");
    }
}
