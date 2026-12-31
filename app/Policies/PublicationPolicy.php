<?php

namespace App\Policies;

use App\Models\Publication;
use App\Models\User;

class PublicationPolicy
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

    public function update(User $user, Publication $publication): bool
    {
        if (! $user->hasPermission('cms.edit')) {
            return false;
        }

        if ($user->hasAnyRole(['super_admin', 'secretariat_admin', 'content_publisher'])) {
            return true;
        }

        return $publication->owner_user_id === $user->id || $user->belongsToMda($publication->mda_id);
    }

    public function publish(User $user, Publication $publication): bool
    {
        return $user->hasPermission('cms.publish');
    }
}
