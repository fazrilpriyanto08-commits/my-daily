<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use App\Models\WorkspaceItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MyDailyAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_protected_routes_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/tasks')->assertRedirect('/login');
        $this->get('/schedules')->assertRedirect('/login');
        $this->get('/workspace')->assertRedirect('/login');
        $this->get('/assistant')->assertRedirect('/login');
        $this->get('/settings')->assertRedirect('/login');

        $this->get('/login')->assertOk()->assertSee('My Daily');
        $this->get('/register')->assertOk()->assertSee('Buat Akun My Daily');
    }

    public function test_student_can_register_with_required_fields_and_access_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Fazri Ramadhan',
            'email' => 'fazri@smkn1.sch.id',
            'phone' => '081234567890',
            'school_level' => 'SMK',
            'school_name' => 'SMKN 1 Bandung',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'theme_preference' => 'dark',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'fazri@smkn1.sch.id',
            'phone' => '081234567890',
            'school_level' => 'SMK',
            'school_name' => 'SMKN 1 Bandung',
            'theme_preference' => 'dark',
        ]);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Fazri')
            ->assertSee('Motivasi Hari Ini');
    }

    public function test_login_and_logout_flow(): void
    {
        $user = User::factory()->create([
            'email' => 'siswa@sma.sch.id',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'siswa@sma.sch.id',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'siswa@sma.sch.id',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_dashboard_targets_and_tasks_and_schedules_crud(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Daily target
        $this->post('/daily-targets', ['title' => 'Review Matematika 30 menit'])
            ->assertRedirect();
        $target = $user->dailyTargets()->firstOrFail();
        $this->patch("/daily-targets/{$target->id}/toggle")->assertRedirect();
        $this->assertTrue($target->fresh()->is_completed);
        $this->delete("/daily-targets/{$target->id}")->assertRedirect();

        // Task & Planner
        $this->post('/tasks', [
            'title' => 'Kerjakan PR Fisika',
            'subject' => 'Fisika',
            'type' => 'task',
            'priority' => 'high',
            'status' => 'todo',
            'due_date' => now()->addDay()->format('Y-m-d'),
            'due_time' => '18:00',
            'description' => 'Soal nomor 1 sampai 10',
        ])->assertRedirect('/tasks');

        $task = $user->tasks()->firstOrFail();
        $this->get('/tasks')->assertOk()->assertSee('Kerjakan PR Fisika');
        $this->patch("/tasks/{$task->id}/toggle")->assertRedirect();
        $this->assertSame('done', $task->fresh()->status);

        // Schedule
        $this->post('/schedules', [
            'day_of_week' => 1,
            'subject' => 'Pemrograman Web',
            'start_time' => '07:00',
            'end_time' => '09:00',
            'teacher' => 'Pak Budi',
            'room' => 'Lab RPL',
            'color' => '#7C3AED',
        ])->assertRedirect('/schedules');

        $this->get('/schedules')->assertOk()->assertSee('Pemrograman Web');
    }

    public function test_workspace_upload_download_and_ai_assistant_and_settings(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['password' => 'lama123']);
        $this->actingAs($user);

        // Workspace item with document
        $file = UploadedFile::fake()->create('catatan.pdf', 120, 'application/pdf');
        $this->post('/workspace', [
            'title' => 'Materi Basis Data',
            'category' => 'materi',
            'subject' => 'Informatika',
            'content' => 'SQL dasar: SELECT, INSERT, UPDATE, DELETE.',
            'file' => $file,
            'is_pinned' => '1',
        ])->assertRedirect('/workspace');

        $item = WorkspaceItem::firstOrFail();
        $this->get('/workspace')->assertOk()->assertSee('Materi Basis Data');
        $this->get("/workspace/{$item->id}/download")->assertOk();

        // AI Study Assistant
        $this->post('/assistant/send', [
            'mode' => 'explain',
            'message' => 'Jelaskan Teorema Pythagoras',
        ])->assertRedirect('/assistant');

        $this->get('/assistant')
            ->assertOk()
            ->assertSee('Teorema Pythagoras')
            ->assertSee('a² + b² = c²');

        $this->delete('/assistant/clear')->assertRedirect('/assistant');
        $this->assertDatabaseCount('ai_messages', 0);

        // Settings: theme, avatar, password
        $this->postJson('/settings/theme', ['theme' => 'dark'])
            ->assertOk()
            ->assertJson(['ok' => true, 'theme' => 'dark']);
        $this->assertSame('dark', $user->fresh()->theme_preference);

        $avatar = UploadedFile::fake()->image('profil.png', 200, 200);
        $this->post('/settings/avatar', ['avatar' => $avatar])->assertRedirect();
        $this->assertNotNull($user->fresh()->avatar_path);
        $this->get('/settings/avatar')->assertOk();
        $this->delete('/settings/avatar')->assertRedirect();
        $this->assertNull($user->fresh()->avatar_path);

        $this->put('/settings/password', [
            'current_password' => 'lama123',
            'password' => 'baru456',
            'password_confirmation' => 'baru456',
        ])->assertRedirect();
        $this->assertTrue(Hash::check('baru456', $user->fresh()->password));
    }

    public function test_users_cannot_modify_other_users_data(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $task = Task::create([
            'user_id' => $owner->id,
            'title' => 'Tugas Rahasia',
            'type' => 'task',
            'priority' => 'high',
            'status' => 'todo',
        ]);

        $this->actingAs($other)
            ->delete("/tasks/{$task->id}")
            ->assertForbidden();
    }
}
