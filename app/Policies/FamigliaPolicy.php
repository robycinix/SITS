<?php

namespace App\Policies;

use App\Models\Famiglia;
use App\Models\User;

class FamigliaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view famiglie');
    }

    public function view(User $user, Famiglia $famiglia): bool
    {
        return $user->comune_id === $famiglia->rione->comune_id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create famiglie');
    }

    public function update(User $user, Famiglia $famiglia): bool
    {
        return $user->hasPermissionTo('edit famiglie') && $user->comune_id === $famiglia->rione->comune_id;
    }
}
