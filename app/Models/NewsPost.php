<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'body',
        'type',
        'mda_id',
        'related_service_id',
        'status',
        'published_at',
        'effective_from',
        'consultation_closes_at',
        'owner_user_id',
        'approved_by',
        'is_demo_record',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
            'effective_from' => 'date',
            'consultation_closes_at' => 'date',
            'is_demo_record' => 'boolean',
        ];
    }

    public function mda(): BelongsTo
    {
        return $this->belongsTo(Mda::class);
    }

    public function relatedService(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'related_service_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', ContentStatus::Published->value)
            ->orderByDesc('published_at');
    }
}
