<?php

namespace App\Policies;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('documents.view_unpublished')
            || $user->hasPermission('documents.upload')
            || $user->hasPermission('documents.edit');
    }

    public function view(?User $user, Document $document): bool
    {
        if ($document->status === DocumentStatus::Published) {
            return true;
        }

        return $user?->hasPermission('documents.view_unpublished') ?? false;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('documents.upload');
    }

    public function update(User $user, Document $document): bool
    {
        return $user->hasPermission('documents.edit');
    }

    public function replace(User $user, Document $document): bool
    {
        return $user->hasPermission('documents.replace');
    }

    public function publish(User $user, Document $document): bool
    {
        return $user->hasPermission('documents.publish');
    }

    public function archive(User $user, Document $document): bool
    {
        return $user->hasPermission('documents.archive');
    }

    public function delete(User $user, Document $document): bool
    {
        return $user->hasPermission('documents.delete');
    }
}
