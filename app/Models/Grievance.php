<?php

namespace App\Models;

use App\Enums\GrievanceStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grievance extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'complainant_name',
        'complainant_email',
        'complainant_phone',
        'preferred_channel',
        'source_channel',
        'grievance_category_id',
        'related_service_id',
        'selected_mda_id',
        'lead_mda_id',
        'assigned_officer_id',
        'sla_policy_id',
        'is_sensitive',
        'status',
        'priority',
        'issue_description',
        'received_at',
        'acknowledged_at',
        'assigned_at',
        'due_at',
        'paused_at',
        'total_paused_seconds',
        'addressed_at',
        'closed_at',
        'resolution_summary',
        'tracking_otp_hash',
        'tracking_otp_expires_at',
        'privacy_acknowledged',
        'is_demo_record',
    ];

    protected $hidden = [
        'tracking_otp_hash',
    ];

    protected function casts(): array
    {
        return [
            'complainant_name' => 'encrypted',
            'complainant_email' => 'encrypted',
            'complainant_phone' => 'encrypted',
            'status' => GrievanceStatus::class,
            'is_sensitive' => 'boolean',
            'received_at' => 'datetime',
            'acknowledged_at' => 'datetime',
            'assigned_at' => 'datetime',
            'due_at' => 'datetime',
            'paused_at' => 'datetime',
            'total_paused_seconds' => 'integer',
            'addressed_at' => 'datetime',
            'closed_at' => 'datetime',
            'tracking_otp_expires_at' => 'datetime',
            'privacy_acknowledged' => 'boolean',
            'is_demo_record' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(GrievanceCategory::class, 'grievance_category_id');
    }

    public function relatedService(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'related_service_id');
    }

    public function selectedMda(): BelongsTo
    {
        return $this->belongsTo(Mda::class, 'selected_mda_id');
    }

    public function leadMda(): BelongsTo
    {
        return $this->belongsTo(Mda::class, 'lead_mda_id');
    }

    public function supportingMdas(): BelongsToMany
    {
        return $this->belongsToMany(Mda::class, 'grievance_supporting_mda')
            ->withPivot('added_by', 'created_at');
    }

    public function assignedOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_officer_id');
    }

    public function slaPolicy(): BelongsTo
    {
        return $this->belongsTo(GrievanceSlaPolicy::class, 'sla_policy_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(GrievanceAssignment::class)->orderByDesc('assigned_at');
    }

    public function events(): HasMany
    {
        return $this->hasMany(GrievanceEvent::class)->orderBy('created_at')->orderBy('id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(GrievanceMessage::class)->orderBy('created_at')->orderBy('id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(GrievanceAttachment::class)->orderBy('created_at');
    }

    public function escalations(): HasMany
    {
        return $this->hasMany(GrievanceEscalation::class)->orderByDesc('created_at');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(GrievanceNotification::class)->orderByDesc('created_at');
    }

    /**
     * Enforce MDA & sensitive-case isolation at the query level.
     */
    public function scopeVisibleToUser(Builder $query, User $user): Builder
    {
        if (! $user->hasPermission('grm.view_sensitive')) {
            $query->where('is_sensitive', false);
        }

        if ($user->hasPermission('grm.view_all')) {
            return $query;
        }

        if ($user->hasPermission('grm.view_mda') && $user->mda_id) {
            return $query->where(function (Builder $q) use ($user) {
                $q->where('lead_mda_id', $user->mda_id)
                    ->orWhereHas('supportingMdas', fn (Builder $sub) => $sub->where('mdas.id', $user->mda_id));
            });
        }

        return $query->whereRaw('1 = 0');
    }

    public function isOverdue(): bool
    {
        if (! $this->due_at || $this->addressed_at || $this->status->isTerminal()) {
            return false;
        }

        return now()->greaterThan($this->due_at);
    }

    public function isWithinSla(): ?bool
    {
        if (! $this->due_at) {
            return null;
        }

        $comparisonPoint = $this->addressed_at ?? now();

        return $comparisonPoint->lessThanOrEqualTo($this->due_at);
    }
}
