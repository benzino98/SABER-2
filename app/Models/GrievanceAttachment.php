<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrievanceAttachment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'grievance_id',
        'uploaded_by',
        'disk',
        'file_path',
        'file_name',
        'mime_type',
        'file_size',
        'checksum',
        'is_public_to_complainant',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'is_public_to_complainant' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function grievance(): BelongsTo
    {
        return $this->belongsTo(Grievance::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
