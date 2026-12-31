<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function ($view) {
            if (! Auth::check()) {
                $view->with([
                    'deadlineNotifications' => collect(),
                    'deadlineBadgeCount' => 0,
                ]);

                return;
            }

            $user = Auth::user();
            $today = today();
            $tomorrow = today()->addDay();

            $urgentTasks = $user->tasks()
                ->where('status', '!=', 'done')
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<=', $tomorrow)
                ->orderBy('due_date')
                ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
                ->get();

            $deadlineNotifications = $urgentTasks->take(8)->map(function ($task) use ($today, $tomorrow) {
                if ($task->due_date->isBefore($today)) {
                    $urgency = 'overdue';
                    $label = 'Lewat Deadline';
                } elseif ($task->due_date->isSameDay($today)) {
                    $urgency = 'today';
                    $label = 'Hari Ini';
                } else {
                    $urgency = 'tomorrow';
                    $label = 'Besok';
                }

                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'subject' => $task->subject,
                    'due_date' => $task->due_date->format('d M'),
                    'due_time' => $task->due_time,
                    'urgency' => $urgency,
                    'label' => $label,
                    'priority' => $task->priority,
                ];
            });

            $view->with([
                'deadlineNotifications' => $deadlineNotifications,
                'deadlineBadgeCount' => $urgentTasks->count(),
            ]);
        });
    }
}
