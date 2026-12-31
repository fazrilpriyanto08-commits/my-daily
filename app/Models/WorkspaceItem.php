<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'title',
    'category',
    'subject',
    'content',
    'file_path',
    'file_name',
    'file_mime',
    'file_size',
    'is_pinned',
])]
class WorkspaceItem extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'catatan' => 'Catatan',
        'materi' => 'Materi',
        'ide' => 'Ide',
        'dokumen' => 'Dokumen',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'file_size' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Catatan';
    }

    public function getFormattedFileSizeAttribute(): ?string
    {
        if (! $this->file_size) {
            return null;
        }

        if ($this->file_size >= 1048576) {
            return number_format($this->file_size / 1048576, 1) . ' MB';
        }

        return max(1, (int) round($this->file_size / 1024)) . ' KB';
    }
}
