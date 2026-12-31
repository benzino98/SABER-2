<?php

namespace App\Models;

use App\Enums\DocumentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'category_id',
        'mda_id',
        'document_type',
        'original_filename',
        'stored_filename',
        'file_path',
        'disk',
        'mime_type',
        'file_size',
        'checksum',
        'reference_number',
        'version_number',
        'language',
        'author_institution',
        'publication_date',
        'display_upload_date',
        'display_upload_time',
        'uploaded_at',
        'uploaded_by',
        'status',
        'download_count',
    ];

    protected function casts(): array
    {
        return [
            'status' => DocumentStatus::class,
            'file_size' => 'integer',
            'download_count' => 'integer',
            'publication_date' => 'date',
            'display_upload_date' => 'date',
            'uploaded_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id');
    }

    public function mda(): BelongsTo
    {
        return $this->belongsTo(Mda::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(DocumentTag::class, 'document_tag_assignments');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(DocumentVersion::class)->orderByDesc('id');
    }

    public function downloadLogs(): HasMany
    {
        return $this->hasMany(DocumentDownloadLog::class)->orderByDesc('downloaded_at');
    }

    public function scopePublished($query)
    {
        return $query->where('status', DocumentStatus::Published->value);
    }

    public function fileExtension(): string
    {
        return strtoupper(pathinfo($this->original_filename, PATHINFO_EXTENSION) ?: 'FILE');
    }

    public function isPdf(): bool
    {
        return strtolower(pathinfo($this->original_filename, PATHINFO_EXTENSION)) === 'pdf'
            || $this->mime_type === 'application/pdf';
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

    public function formattedUploadDate(): string
    {
        $tz = config('portal.display_timezone', 'Africa/Lagos');

        return $this->display_upload_date
            ? $this->display_upload_date->format('d M Y')
            : $this->uploaded_at->timezone($tz)->format('d M Y');
    }

    public function formattedUploadTime(): string
    {
        $tz = config('portal.display_timezone', 'Africa/Lagos');

        return $this->display_upload_time
            ?: $this->uploaded_at->timezone($tz)->format('H:i');
    }

    /**
     * Structured payload for the Alpine.js Document Details Sidebar.
     *
     * @return array<string, mixed>
     */
    public function toSidebarArray(): array
    {
        $tz = config('portal.display_timezone', 'Africa/Lagos');

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'category' => $this->category?->name ?? 'Uncategorised',
            'document_type' => $this->document_type,
            'mda' => $this->mda?->name ?? 'SABER Secretariat',
            'reference_number' => $this->reference_number ?: '—',
            'version_number' => $this->version_number ?: '1.0',
            'author_institution' => $this->author_institution ?: '—',
            'language' => $this->language ?: 'English',
            'publication_date' => $this->publication_date ? $this->publication_date->format('d M Y') : '—',
            'display_upload_date' => $this->formattedUploadDate(),
            'display_upload_time' => $this->formattedUploadTime(),
            'updated_at' => $this->updated_at?->timezone($tz)->format('d M Y'),
            'original_filename' => $this->original_filename,
            'file_format' => $this->fileExtension(),
            'file_size' => $this->humanFileSize(),
            'download_count' => $this->download_count,
            'is_pdf' => $this->isPdf(),
            'preview_url' => route('documents.preview', $this->slug),
            'download_url' => route('documents.download', $this->slug),
            'detail_url' => route('documents.show', $this->slug),
            'tags' => $this->tags->pluck('name')->values()->all(),
        ];
    }
}
