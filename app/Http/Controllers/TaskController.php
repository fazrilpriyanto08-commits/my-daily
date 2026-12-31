<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    private const MONTHS = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function index(Request $request): View
    {
        $user = $request->user();
        $query = $user->tasks();

        $viewMode = $request->query('view') === 'calendar' ? 'calendar' : 'list';
        $monthParam = (string) $request->query('month', now()->format('Y-m'));

        try {
            $calendarMonth = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
        } catch (\Throwable) {
            $calendarMonth = now()->startOfMonth();
        }

        $search = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $priority = (string) $request->query('priority', '');
        $status = (string) $request->query('status', '');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (in_array($type, ['task', 'agenda'], true)) {
            $query->where('type', $type);
        }

        if (in_array($priority, ['high', 'medium', 'low'], true)) {
            $query->where('priority', $priority);
        }

        if (in_array($status, ['todo', 'in_progress', 'done'], true)) {
            $query->where('status', $status);
        }

        $tasks = $query
            ->orderByRaw("CASE status WHEN 'done' THEN 1 ELSE 0 END")
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('due_date')
            ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->latest()
            ->get();

        // Build monthly calendar grid (Monday -> Sunday)
        $gridStart = $calendarMonth->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $calendarMonth->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $calendarTasks = $user->tasks()
            ->whereNotNull('due_date')
            ->whereDate('due_date', '>=', $gridStart)
            ->whereDate('due_date', '<=', $gridEnd)
            ->orderBy('due_time')
            ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->get()
            ->groupBy(fn (Task $task) => $task->due_date->format('Y-m-d'));

        $calendarDays = [];
        $cursor = $gridStart->copy();
        while ($cursor->lte($gridEnd)) {
            $key = $cursor->format('Y-m-d');
            $calendarDays[] = [
                'date' => $cursor->copy(),
                'key' => $key,
                'in_month' => $cursor->month === $calendarMonth->month,
                'is_today' => $cursor->isToday(),
                'tasks' => $calendarTasks->get($key, collect()),
            ];
            $cursor->addDay();
        }

        $calendarMonthLabel = (self::MONTHS[$calendarMonth->month] ?? '') . ' ' . $calendarMonth->year;
        $prevMonth = $calendarMonth->copy()->subMonth()->format('Y-m');
        $nextMonth = $calendarMonth->copy()->addMonth()->format('Y-m');

        $stats = [
            'all' => $user->tasks()->count(),
            'todo' => $user->tasks()->where('status', 'todo')->count(),
            'in_progress' => $user->tasks()->where('status', 'in_progress')->count(),
            'done' => $user->tasks()->where('status', 'done')->count(),
            'high' => $user->tasks()->where('status', '!=', 'done')->where('priority', 'high')->count(),
        ];

        return view('tasks.index', compact(
            'tasks',
            'stats',
            'search',
            'type',
            'priority',
            'status',
            'viewMode',
            'calendarMonth',
            'calendarMonthLabel',
            'prevMonth',
            'nextMonth',
            'calendarDays',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'subject' => ['nullable', 'string', 'max:100'],
            'type' => ['required', Rule::in(['task', 'agenda'])],
            'priority' => ['required', Rule::in(['high', 'medium', 'low'])],
            'status' => ['required', Rule::in(['todo', 'in_progress', 'done'])],
            'due_date' => ['nullable', 'date'],
            'due_time' => ['nullable', 'date_format:H:i'],
        ], [
            'title.required' => 'Judul tugas atau agenda wajib diisi.',
        ]);

        $validated['completed_at'] = $validated['status'] === 'done' ? now() : null;

        $request->user()->tasks()->create($validated);

        return back()->with('success', 'Tugas / agenda berhasil ditambahkan.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'subject' => ['nullable', 'string', 'max:100'],
            'type' => ['required', Rule::in(['task', 'agenda'])],
            'priority' => ['required', Rule::in(['high', 'medium', 'low'])],
            'status' => ['required', Rule::in(['todo', 'in_progress', 'done'])],
            'due_date' => ['nullable', 'date'],
            'due_time' => ['nullable', 'date_format:H:i'],
        ], [
            'title.required' => 'Judul tugas atau agenda wajib diisi.',
        ]);

        if ($validated['status'] === 'done' && ! $task->completed_at) {
            $validated['completed_at'] = now();
        } elseif ($validated['status'] !== 'done') {
            $validated['completed_at'] = null;
        }

        $task->update($validated);

        return back()->with('success', 'Tugas / agenda berhasil diperbarui.');
    }

    public function toggle(Request $request, Task $task): RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        if ($task->status === 'done') {
            $task->update([
                'status' => 'todo',
                'completed_at' => null,
            ]);
            $message = 'Status tugas dikembalikan ke Belum Mulai.';
        } else {
            $task->update([
                'status' => 'done',
                'completed_at' => now(),
            ]);
            $message = 'Mantap! Tugas ditandai selesai.';
        }

        return back()->with('success', $message);
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        $task->delete();

        return back()->with('success', 'Tugas / agenda berhasil dihapus.');
    }
}
