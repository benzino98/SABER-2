<?php

namespace App\Enums;

enum DocumentStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Published = 'published';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::PendingReview => 'Awaiting Publication',
            self::Published => 'Published',
            self::Archived => 'Archived',
        };
    }

    public function badgeTone(): string
    {
        return match ($this) {
            self::Published => 'success',
            self::PendingReview => 'warning',
            self::Archived => 'neutral',
            self::Draft => 'info',
        };
    }
}
