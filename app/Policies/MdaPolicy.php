<?php

namespace App\Policies;

use App\Models\Mda;
use App\Models\User;

class MdaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('mdas.view') || $user->hasPermission('mdas.manage');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('mdas.manage');
    }

    public function update(User $user, Mda $mda): bool
    {
        return $user->hasPermission('mdas.manage');
    }
}
