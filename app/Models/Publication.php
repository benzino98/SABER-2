<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'service_category_id',
        'document_type',
        'mda_id',
        'related_service_id',
        'dli_tag',
        'publication_date',
        'effective_date',
        'review_date',
        'status',
        'superseded_by_id',
        'owner_user_id',
        'approved_by',
        'is_demo_record',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'publication_date' => 'date',
            'effective_date' => 'date',
            'review_date' => 'date',
            'is_demo_record' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function mda(): BelongsTo
    {
        return $this->belongsTo(Mda::class);
    }

    public function relatedService(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'related_service_id');
    }

    public function supersededBy(): BelongsTo
    {
        return $this->belongsTo(Publication::class, 'superseded_by_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(PublicationVersion::class)->orderByDesc('id');
    }

    public function currentVersion(): HasOne
    {
        return $this->hasOne(PublicationVersion::class)->where('is_current', true)->latestOfMany();
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopePublishedOrSuperseded($query)
    {
        return $query->whereIn('status', [
            ContentStatus::Published->value,
            ContentStatus::Superseded->value,
        ]);
    }
}
