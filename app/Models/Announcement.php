<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'created_by',
    'title',
    'body',
    'level',
    'target_level',
    'is_active',
])]
class Announcement extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getLevelLabelAttribute(): string
    {
        return match ($this->level) {
            'penting' => 'Penting',
            'event' => 'Event',
            default => 'Info',
        };
    }

    public function getTargetLabelAttribute(): string
    {
        return $this->target_level === 'all' ? 'Semua Siswa' : $this->target_level;
    }
}
