<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mda extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'acronym',
        'slug',
        'description',
        'parent_ministry',
        'address',
        'phone',
        'email',
        'website',
        'office_hours',
        'escalation_contact_name',
        'escalation_contact_email',
        'escalation_contact_phone',
        'is_active',
        'is_grm_operational',
        'is_demo_record',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_grm_operational' => 'boolean',
            'is_demo_record' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'lead_mda_id');
    }

    public function supportingServices(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'service_supporting_mda');
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeGrmOperational($query)
    {
        return $query->where('is_active', true)->where('is_grm_operational', true);
    }
}
