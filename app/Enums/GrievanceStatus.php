<?php

namespace App\Enums;

enum GrievanceStatus: string
{
    case Submitted = 'submitted';
    case Acknowledged = 'acknowledged';
    case UnderTriage = 'under_triage';
    case Assigned = 'assigned';
    case AcceptedByMda = 'accepted_by_mda';
    case InProgress = 'in_progress';
    case AwaitingComplainant = 'awaiting_complainant';
    case Escalated = 'escalated';
    case ResponseSubmitted = 'response_submitted';
    case Addressed = 'addressed';
    case Closed = 'closed';
    case Reopened = 'reopened';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Submitted => 'Submitted',
            self::Acknowledged => 'Acknowledged',
            self::UnderTriage => 'Under Triage',
            self::Assigned => 'Assigned to MDA',
            self::AcceptedByMda => 'Accepted by MDA',
            self::InProgress => 'In Progress',
            self::AwaitingComplainant => 'Awaiting Complainant',
            self::Escalated => 'Escalated',
            self::ResponseSubmitted => 'Response Submitted',
            self::Addressed => 'Addressed',
            self::Closed => 'Closed',
            self::Reopened => 'Reopened',
            self::Rejected => 'Rejected / Out of Scope',
        };
    }

    public function badgeTone(): string
    {
        return match ($this) {
            self::Addressed, self::Closed => 'success',
            self::Escalated, self::Rejected => 'error',
            self::AwaitingComplainant, self::UnderTriage, self::Reopened => 'warning',
            self::Assigned, self::AcceptedByMda, self::InProgress, self::ResponseSubmitted, self::Acknowledged => 'info',
            self::Submitted => 'neutral',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Closed, self::Rejected], true);
    }
}
