<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceSla extends Model
{
    protected $fillable = [
        'service_id',
        'turnaround_value',
        'turnaround_unit',
        'conditions',
        'approving_authority',
        'effective_date',
        'is_signed',
    ];

    protected function casts(): array
    {
        return [
            'turnaround_value' => 'integer',
            'effective_date' => 'date',
            'is_signed' => 'boolean',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
