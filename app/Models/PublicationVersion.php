<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicationVersion extends Model
{
    protected $fillable = [
        'publication_id',
        'version_number',
        'file_path',
        'file_name',
        'mime_type',
        'file_size',
        'checksum',
        'uploaded_by',
        'published_at',
        'notes',
        'is_current',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'published_at' => 'datetime',
            'is_current' => 'boolean',
        ];
    }

    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function humanFileSize(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return $bytes.' B';
    }
}
