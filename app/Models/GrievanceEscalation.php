<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrievanceEscalation extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'grievance_id',
        'escalation_level',
        'reason',
        'escalated_by',
        'escalated_to_user_id',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'escalation_level' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function grievance(): BelongsTo
    {
        return $this->belongsTo(Grievance::class);
    }
}
