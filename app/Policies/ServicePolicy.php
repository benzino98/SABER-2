<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;

class ServicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('cms.view')
            || $user->hasPermission('cms.edit')
            || $user->hasPermission('cms.publish');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('cms.edit');
    }

    public function update(User $user, Service $service): bool
    {
        if (! $user->hasPermission('cms.edit')) {
            return false;
        }

        if ($user->hasAnyRole(['super_admin', 'secretariat_admin', 'content_publisher'])) {
            return true;
        }

        return $service->owner_user_id === $user->id || $user->belongsToMda($service->lead_mda_id);
    }

    public function review(User $user, Service $service): bool
    {
        return $user->hasPermission('cms.review') || $user->hasPermission('cms.publish');
    }

    public function publish(User $user, Service $service): bool
    {
        return $user->hasPermission('cms.publish');
    }
}
