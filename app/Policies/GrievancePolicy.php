<?php

namespace App\Policies;

use App\Models\Grievance;
use App\Models\User;

class GrievancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('grm.view_all') || $user->hasPermission('grm.view_mda');
    }

    public function view(User $user, Grievance $grievance): bool
    {
        if ($grievance->is_sensitive && ! $user->hasPermission('grm.view_sensitive')) {
            return false;
        }

        if ($user->hasPermission('grm.view_all')) {
            return true;
        }

        if ($user->hasPermission('grm.view_mda') && $user->mda_id) {
            if ($grievance->lead_mda_id === $user->mda_id) {
                return true;
            }

            return $grievance->supportingMdas()->where('mdas.id', $user->mda_id)->exists();
        }

        return false;
    }

    public function triage(User $user, Grievance $grievance): bool
    {
        return $user->hasPermission('grm.triage');
    }

    public function handleMda(User $user, Grievance $grievance): bool
    {
        if ($grievance->is_sensitive && ! $user->hasPermission('grm.view_sensitive')) {
            return false;
        }

        if ($user->hasPermission('grm.triage')) {
            return true;
        }

        if (! $user->hasPermission('grm.handle_mda') || ! $user->mda_id) {
            return false;
        }

        return $grievance->lead_mda_id === $user->mda_id
            || $grievance->supportingMdas()->where('mdas.id', $user->mda_id)->exists();
    }

    public function close(User $user, Grievance $grievance): bool
    {
        return $user->hasPermission('grm.triage');
    }
}
