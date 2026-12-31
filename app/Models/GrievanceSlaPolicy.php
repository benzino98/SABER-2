<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrievanceSlaPolicy extends Model
{
    protected $fillable = [
        'name',
        'mda_id',
        'grievance_category_id',
        'service_id',
        'priority',
        'target_value',
        'target_unit',
        'working_hours_start',
        'working_hours_end',
        'working_days',
        'pause_on_awaiting_complainant',
        'escalation_after_percent',
        'is_signed',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'target_value' => 'integer',
            'working_days' => 'array',
            'pause_on_awaiting_complainant' => 'boolean',
            'escalation_after_percent' => 'integer',
            'is_signed' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function mda(): BelongsTo
    {
        return $this->belongsTo(Mda::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(GrievanceCategory::class, 'grievance_category_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
