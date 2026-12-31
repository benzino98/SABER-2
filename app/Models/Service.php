<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_category_id',
        'lead_mda_id',
        'owner_user_id',
        'approved_by',
        'title',
        'slug',
        'summary',
        'eligibility',
        'payment_method',
        'payment_location',
        'online_application_url',
        'office_address',
        'contact_phone',
        'contact_email',
        'opening_hours',
        'dli_tag',
        'status',
        'version',
        'effective_date',
        'review_date',
        'published_at',
        'is_demo_record',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'version' => 'integer',
            'effective_date' => 'date',
            'review_date' => 'date',
            'published_at' => 'datetime',
            'is_demo_record' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function leadMda(): BelongsTo
    {
        return $this->belongsTo(Mda::class, 'lead_mda_id');
    }

    public function supportingMdas(): BelongsToMany
    {
        return $this->belongsToMany(Mda::class, 'service_supporting_mda');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function steps(): HasMany
    {
        return $this->hasMany(ServiceStep::class)->orderBy('step_number');
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(ServiceRequirement::class)->orderBy('sort_order');
    }

    public function fees(): HasMany
    {
        return $this->hasMany(ServiceFee::class)->where('is_active', true);
    }

    public function sla(): HasOne
    {
        return $this->hasOne(ServiceSla::class)->latestOfMany();
    }

    public function legalReferences(): HasMany
    {
        return $this->hasMany(LegalReference::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class, 'related_service_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', ContentStatus::Published->value);
    }
}
