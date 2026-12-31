<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiMessage;
use App\Models\WorkspaceItem;
use App\Services\StudyAssistantService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminSystemController extends Controller
{
    public function index(StudyAssistantService $assistant): View
    {
        $geminiActive = $assistant->isGeminiConfigured();
        $geminiModel = (string) config('services.gemini.model');

        $totalPrompts = AiMessage::where('role', 'user')->count();
        $promptsToday = AiMessage::where('role', 'user')->whereDate('created_at', today())->count();
        $totalImages = AiMessage::where('role', 'user')->whereNotNull('image_path')->count();
        $totalReplies = AiMessage::where('role', 'assistant')->count();

        $chartLabels = [];
        $chartPrompts = [];
        $dayShort = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $dayShort[$date->dayOfWeekIso] . ' ' . $date->format('d');
            $chartPrompts[] = AiMessage::where('role', 'user')->whereDate('created_at', $date)->count();
        }

        // Calculate private upload sizes safely
        $storageBytes = 0;
        foreach (['avatars', 'workspace', 'assistant'] as $dir) {
            foreach (Storage::disk('local')->allFiles($dir) as $file) {
                $storageBytes += Storage::disk('local')->size($file);
            }
        }
        $formattedStorage = $storageBytes >= 1048576
            ? number_format($storageBytes / 1048576, 2) . ' MB'
            : number_format($storageBytes / 1024, 1) . ' KB';

        $systemInfo = [
            'php' => PHP_VERSION,
            'laravel' => app()->version(),
            'env' => app()->environment(),
            'db' => config('database.default'),
            'mail' => config('mail.default'),
            'timezone' => config('app.timezone'),
            'workspace_files' => WorkspaceItem::whereNotNull('file_path')->count(),
            'storage_used' => $formattedStorage,
        ];

        return view('admin.system.index', compact(
            'geminiActive',
            'geminiModel',
            'totalPrompts',
            'promptsToday',
            'totalImages',
            'totalReplies',
            'chartLabels',
            'chartPrompts',
            'systemInfo',
        ));
    }
}
