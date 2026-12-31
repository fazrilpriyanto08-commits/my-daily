<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('subject', 100)->nullable();
            $table->string('type', 20)->default('task'); // task | agenda
            $table->string('priority', 20)->default('medium'); // high | medium | low
            $table->string('status', 20)->default('todo'); // todo | in_progress | done
            $table->date('due_date')->nullable();
            $table->string('due_time', 10)->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'due_date']);
        });

        Schema::create('daily_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->date('target_date');
            $table->boolean('is_completed')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'target_date']);
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 1=Senin .. 6=Sabtu
            $table->string('subject', 120);
            $table->string('start_time', 10);
            $table->string('end_time', 10);
            $table->string('teacher', 120)->nullable();
            $table->string('room', 80)->nullable();
            $table->string('color', 20)->default('#7C3AED');
            $table->timestamps();

            $table->index(['user_id', 'day_of_week']);
        });

        Schema::create('workspace_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('category', 30)->default('catatan'); // catatan | materi | ide | dokumen
            $table->string('subject', 100)->nullable();
            $table->longText('content')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_mime', 120)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'category']);
        });

        Schema::create('ai_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20); // user | assistant
            $table->string('mode', 30)->default('general'); // explain | summary | quiz | general
            $table->longText('content');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_messages');
        Schema::dropIfExists('workspace_items');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('daily_targets');
        Schema::dropIfExists('tasks');
    }
};
