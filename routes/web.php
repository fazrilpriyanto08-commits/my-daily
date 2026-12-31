<?php

use App\Http\Controllers\Admin\AdminAnnouncementController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminQuoteController;
use App\Http\Controllers\Admin\AdminSystemController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\WorkspaceController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return Auth::user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    // Lupa & Reset Password
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 1. My Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/daily-targets', [DashboardController::class, 'storeTarget'])->name('targets.store');
    Route::patch('/daily-targets/{target}/toggle', [DashboardController::class, 'toggleTarget'])->name('targets.toggle');
    Route::delete('/daily-targets/{target}', [DashboardController::class, 'destroyTarget'])->name('targets.destroy');

    // 2. Task & Planner
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // 3. Jadwal Pelajaran
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::put('/schedules/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

    // 4. My Workspace
    Route::get('/workspace', [WorkspaceController::class, 'index'])->name('workspace.index');
    Route::post('/workspace', [WorkspaceController::class, 'store'])->name('workspace.store');
    Route::put('/workspace/{workspaceItem}', [WorkspaceController::class, 'update'])->name('workspace.update');
    Route::patch('/workspace/{workspaceItem}/pin', [WorkspaceController::class, 'togglePin'])->name('workspace.pin');
    Route::get('/workspace/{workspaceItem}/download', [WorkspaceController::class, 'download'])->name('workspace.download');
    Route::delete('/workspace/{workspaceItem}', [WorkspaceController::class, 'destroy'])->name('workspace.destroy');

    // 5. AI Study Assistant
    Route::get('/assistant', [AiAssistantController::class, 'index'])->name('assistant.index');
    Route::post('/assistant/send', [AiAssistantController::class, 'send'])->name('assistant.send');
    Route::get('/assistant/{aiMessage}/image', [AiAssistantController::class, 'image'])->name('assistant.image');
    Route::post('/assistant/{aiMessage}/save', [AiAssistantController::class, 'saveToWorkspace'])->name('assistant.save');
    Route::delete('/assistant/clear', [AiAssistantController::class, 'clear'])->name('assistant.clear');

    // Pengaturan (Password, Foto Profil, Light/Dark)
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::post('/settings/avatar', [SettingsController::class, 'updateAvatar'])->name('settings.avatar.update');
    Route::delete('/settings/avatar', [SettingsController::class, 'removeAvatar'])->name('settings.avatar.remove');
    Route::get('/settings/avatar', [SettingsController::class, 'avatar'])->name('settings.avatar');
    Route::post('/settings/theme', [SettingsController::class, 'updateTheme'])->name('settings.theme');

    // Panel Admin (khusus role admin)
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Kelola Akun Siswa
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');
        Route::put('/users/{user}/password', [AdminUserController::class, 'resetPassword'])->name('users.password');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        // Kelola Motivasi Harian
        Route::get('/quotes', [AdminQuoteController::class, 'index'])->name('quotes.index');
        Route::post('/quotes', [AdminQuoteController::class, 'store'])->name('quotes.store');
        Route::put('/quotes/{quote}', [AdminQuoteController::class, 'update'])->name('quotes.update');
        Route::patch('/quotes/{quote}/toggle', [AdminQuoteController::class, 'toggle'])->name('quotes.toggle');
        Route::delete('/quotes/{quote}', [AdminQuoteController::class, 'destroy'])->name('quotes.destroy');

        // Kelola Pengumuman
        Route::get('/announcements', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('/announcements', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
        Route::put('/announcements/{announcement}', [AdminAnnouncementController::class, 'update'])->name('announcements.update');
        Route::patch('/announcements/{announcement}/toggle', [AdminAnnouncementController::class, 'toggle'])->name('announcements.toggle');
        Route::delete('/announcements/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');

        // Monitor AI & Sistem
        Route::get('/system', [AdminSystemController::class, 'index'])->name('system.index');
    });
});
