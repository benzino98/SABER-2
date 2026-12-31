<?php

namespace App\Services\Grm;

use App\Models\Grievance;
use Illuminate\Support\Str;

class ReferenceGenerator
{
    public function generate(): string
    {
        $prefix = config('portal.grm.reference_prefix', 'GRM');
        $date = now()->format('Ymd');

        do {
            $suffix = strtoupper(Str::random(6));
            $reference = "{$prefix}-{$date}-{$suffix}";
        } while (Grievance::query()->where('reference_number', $reference)->exists());

        return $reference;
    }
}
