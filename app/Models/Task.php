<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'title',
    'description',
    'subject',
    'type',
    'priority',
    'status',
    'due_date',
    'due_time',
    'completed_at',
])]
class Task extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getPriorityLabelAttribute(): string
    {
        return match ($this->priority) {
            'high' => 'Tinggi',
            'low' => 'Rendah',
            default => 'Sedang',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'in_progress' => 'Dikerjakan',
            'done' => 'Selesai',
            default => 'Belum Mulai',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'agenda' ? 'Agenda' : 'Tugas';
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status !== 'done'
            && $this->due_date !== null
            && $this->due_date->isBefore(today());
    }
}
