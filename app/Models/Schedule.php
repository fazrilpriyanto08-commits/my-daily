<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'day_of_week',
    'subject',
    'start_time',
    'end_time',
    'teacher',
    'room',
    'color',
])]
class Schedule extends Model
{
    use HasFactory;

    public const DAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    public const COLORS = [
        '#7C3AED' => 'Ungu',
        '#4F46E5' => 'Indigo',
        '#2563EB' => 'Biru',
        '#0891B2' => 'Cyan',
        '#059669' => 'Emerald',
        '#D97706' => 'Amber',
        '#E11D48' => 'Rose',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getDayNameAttribute(): string
    {
        return self::DAYS[$this->day_of_week] ?? 'Lainnya';
    }
}
