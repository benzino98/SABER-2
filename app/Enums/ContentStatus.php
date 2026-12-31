<?php

namespace App\Enums;

enum ContentStatus: string
{
    case Draft = 'draft';
    case SubmittedForReview = 'submitted_for_review';
    case Reviewed = 'reviewed';
    case Approved = 'approved';
    case Published = 'published';
    case DueForReview = 'due_for_review';
    case Superseded = 'superseded';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::SubmittedForReview => 'Submitted for Review',
            self::Reviewed => 'Reviewed',
            self::Approved => 'Approved',
            self::Published => 'Published',
            self::DueForReview => 'Due for Review',
            self::Superseded => 'Superseded',
            self::Archived => 'Archived',
        };
    }

    public function badgeTone(): string
    {
        return match ($this) {
            self::Published => 'success',
            self::Approved, self::Reviewed => 'info',
            self::SubmittedForReview, self::DueForReview => 'warning',
            self::Superseded, self::Archived => 'neutral',
            self::Draft => 'neutral',
        };
    }
}
