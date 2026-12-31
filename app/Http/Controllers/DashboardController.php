<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\DailyTarget;
use App\Models\Quote;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const QUOTES = [
        ['text' => 'Langkah kecil setiap hari akan membawa hasil besar saat waktunya tiba.', 'author' => 'My Daily'],
        ['text' => 'Belajar bukan tentang seberapa cepat kamu selesai, tetapi seberapa konsisten kamu berjalan.', 'author' => 'My Daily'],
        ['text' => 'Disiplin hari ini adalah hadiah terbaik untuk dirimu di masa depan.', 'author' => 'My Daily'],
        ['text' => 'Jangan menunggu motivasi datang — mulai dulu 5 menit, fokus akan mengikuti.', 'author' => 'My Daily'],
        ['text' => 'Setiap soal sulit yang kamu taklukkan hari ini membuatmu selangkah lebih siap besok.', 'author' => 'My Daily'],
        ['text' => 'Rencana yang rapi membuat pikiran lebih tenang dan waktu belajar lebih efektif.', 'author' => 'My Daily'],
        ['text' => 'Istirahat yang cukup juga bagian penting dari belajar yang cerdas.', 'author' => 'My Daily'],
    ];

    public function index(Request $request): View
    {
        $user = $request->user();
        $now = now();
        $today = today();

        // Time-based greeting (WIB)
        $hour = $now->hour;
        if ($hour >= 4 && $hour < 11) {
            $greeting = 'Selamat pagi';
        } elseif ($hour >= 11 && $hour < 15) {
            $greeting = 'Selamat siang';
        } elseif ($hour >= 15 && $hour < 18) {
            $greeting = 'Selamat sore';
        } else {
            $greeting = 'Selamat malam';
        }

        // Daily quote from DB (managed by Admin), with fallback to built-in defaults
        $activeQuotes = Quote::where('is_active', true)->orderBy('id')->get();
        if ($activeQuotes->isNotEmpty()) {
            $picked = $activeQuotes[$now->dayOfYear % $activeQuotes->count()];
            $dailyQuote = ['text' => $picked->text, 'author' => $picked->author ?: 'My Daily'];
        } else {
            $quoteIndex = $now->dayOfYear % count(self::QUOTES);
            $dailyQuote = self::QUOTES[$quoteIndex];
        }

        // Active announcements targeted to this student's level
        $announcements = Announcement::where('is_active', true)
            ->where(function ($q) use ($user) {
                $q->where('target_level', 'all')
                    ->orWhere('target_level', $user->school_level);
            })
            ->latest()
            ->take(3)
            ->get();

        // Task summary stats
        $totalTasks = $user->tasks()->count();
        $completedTasks = $user->tasks()->where('status', 'done')->count();
        $activeTasks = $totalTasks - $completedTasks;
        $dueSoonCount = $user->tasks()
            ->where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '>=', $today)
            ->whereDate('due_date', '<=', $today->copy()->addDays(3))
            ->count();
        $overdueCount = $user->tasks()
            ->where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $today)
            ->count();
        $progressPercent = $totalTasks > 0 ? (int) round(($completedTasks / $totalTasks) * 100) : 0;

        // Upcoming tasks (max 5)
        $upcomingTasks = $user->tasks()
            ->where('status', '!=', 'done')
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('due_date')
            ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->take(5)
            ->get();

        // Daily targets for today
        $dailyTargets = $user->dailyTargets()
            ->whereDate('target_date', $today)
            ->orderBy('is_completed')
            ->latest()
            ->get();
        $targetsCompleted = $dailyTargets->where('is_completed', true)->count();
        $targetsTotal = $dailyTargets->count();

        // Today's schedule (Carbon isoWeekday: 1=Mon..7=Sun)
        $todayDayNumber = $now->dayOfWeekIso;
        $todayDayName = Schedule::DAYS[$todayDayNumber] ?? 'Minggu';
        $todaySchedules = $todayDayNumber <= 6
            ? $user->schedules()->where('day_of_week', $todayDayNumber)->orderBy('start_time')->get()
            : collect();

        // Weekly learning progress chart (last 7 days)
        $chartLabels = [];
        $chartCompleted = [];
        $chartTargets = [];
        $dayShort = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $dayShort[$date->dayOfWeekIso] . ' ' . $date->format('d');
            $chartCompleted[] = $user->tasks()
                ->where('status', 'done')
                ->whereDate('completed_at', $date)
                ->count();
            $chartTargets[] = $user->dailyTargets()
                ->where('is_completed', true)
                ->whereDate('target_date', $date)
                ->count();
        }

        // Workspace count & recent notes
        $workspaceCount = $user->workspaceItems()->count();
        $recentWorkspace = $user->workspaceItems()
            ->orderByDesc('is_pinned')
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard.index', compact(
            'greeting',
            'dailyQuote',
            'totalTasks',
            'completedTasks',
            'activeTasks',
            'dueSoonCount',
            'overdueCount',
            'progressPercent',
            'upcomingTasks',
            'dailyTargets',
            'targetsCompleted',
            'targetsTotal',
            'todayDayName',
            'todaySchedules',
            'chartLabels',
            'chartCompleted',
            'chartTargets',
            'workspaceCount',
            'recentWorkspace',
            'announcements',
            'now',
        ));
    }

    public function storeTarget(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
        ], [
            'title.required' => 'Target harian tidak boleh kosong.',
        ]);

        $request->user()->dailyTargets()->create([
            'title' => $validated['title'],
            'target_date' => today(),
            'is_completed' => false,
        ]);

        return back()->with('success', 'Target harian berhasil ditambahkan.');
    }

    public function toggleTarget(Request $request, DailyTarget $target): RedirectResponse
    {
        abort_unless($target->user_id === $request->user()->id, 403);

        $target->update([
            'is_completed' => ! $target->is_completed,
        ]);

        return back();
    }

    public function destroyTarget(Request $request, DailyTarget $target): RedirectResponse
    {
        abort_unless($target->user_id === $request->user()->id, 403);

        $target->delete();

        return back()->with('success', 'Target harian dihapus.');
    }
}
