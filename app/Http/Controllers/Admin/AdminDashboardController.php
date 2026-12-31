<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiMessage;
use App\Models\Announcement;
use App\Models\Quote;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkspaceItem;
use App\Services\StudyAssistantService;
use Carbon\Carbon;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(StudyAssistantService $assistant): View
    {
        $totalStudents = User::where('role', 'student')->count();
        $activeStudents = User::where('role', 'student')->where('is_active', true)->count();
        $suspendedStudents = $totalStudents - $activeStudents;
        $smaCount = User::where('role', 'student')->where('school_level', 'SMA')->count();
        $smkCount = User::where('role', 'student')->where('school_level', 'SMK')->count();

        $totalTasks = Task::count();
        $completedTasks = Task::where('status', 'done')->count();
        $totalWorkspace = WorkspaceItem::count();
        $totalAiPrompts = AiMessage::where('role', 'user')->count();
        $totalAiImages = AiMessage::where('role', 'user')->whereNotNull('image_path')->count();
        $activeQuotes = Quote::where('is_active', true)->count();
        $activeAnnouncements = Announcement::where('is_active', true)->count();

        // 7-day student registration trend
        $chartLabels = [];
        $chartSignups = [];
        $dayShort = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $dayShort[$date->dayOfWeekIso] . ' ' . $date->format('d');
            $chartSignups[] = User::where('role', 'student')->whereDate('created_at', $date)->count();
        }

        $recentStudents = User::where('role', 'student')
            ->withCount(['tasks', 'workspaceItems'])
            ->latest()
            ->take(6)
            ->get();

        $geminiActive = $assistant->isGeminiConfigured();
        $geminiModel = (string) config('services.gemini.model');

        return view('admin.dashboard', compact(
            'totalStudents',
            'activeStudents',
            'suspendedStudents',
            'smaCount',
            'smkCount',
            'totalTasks',
            'completedTasks',
            'totalWorkspace',
            'totalAiPrompts',
            'totalAiImages',
            'activeQuotes',
            'activeAnnouncements',
            'chartLabels',
            'chartSignups',
            'recentStudents',
            'geminiActive',
            'geminiModel',
        ));
    }
}
