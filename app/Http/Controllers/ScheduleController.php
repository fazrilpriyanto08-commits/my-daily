<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $days = Schedule::DAYS;
        $colors = Schedule::COLORS;
        $todayDayNumber = now()->dayOfWeekIso;

        $grouped = $user->schedules()
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
            ->groupBy('day_of_week');

        $totalClasses = $user->schedules()->count();
        $todayCount = isset($grouped[$todayDayNumber]) ? $grouped[$todayDayNumber]->count() : 0;

        return view('schedules.index', compact(
            'days',
            'colors',
            'grouped',
            'todayDayNumber',
            'totalClasses',
            'todayCount',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'day_of_week' => ['required', 'integer', 'between:1,6'],
            'subject' => ['required', 'string', 'max:120'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'teacher' => ['nullable', 'string', 'max:120'],
            'room' => ['nullable', 'string', 'max:80'],
            'color' => ['required', Rule::in(array_keys(Schedule::COLORS))],
        ], [
            'subject.required' => 'Nama mata pelajaran wajib diisi.',
            'end_time.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
        ]);

        $request->user()->schedules()->create($validated);

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        abort_unless($schedule->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'day_of_week' => ['required', 'integer', 'between:1,6'],
            'subject' => ['required', 'string', 'max:120'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'teacher' => ['nullable', 'string', 'max:120'],
            'room' => ['nullable', 'string', 'max:80'],
            'color' => ['required', Rule::in(array_keys(Schedule::COLORS))],
        ], [
            'subject.required' => 'Nama mata pelajaran wajib diisi.',
            'end_time.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
        ]);

        $schedule->update($validated);

        return back()->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    public function destroy(Request $request, Schedule $schedule): RedirectResponse
    {
        abort_unless($schedule->user_id === $request->user()->id, 403);

        $schedule->delete();

        return back()->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }
}
