<?php

namespace App\Policies;

use App\Models\User;
use App\Support\PermissionName;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo(PermissionName::UsersManage);
    }

    public function create(User $user): bool
    {
        return $user->checkPermissionTo(PermissionName::UsersManage);
    }

    public function update(User $user, User $model): bool
    {
        return $user->checkPermissionTo(PermissionName::UsersManage);
    }

    public function delete(User $user, User $model): bool
    {
        return $user->checkPermissionTo(PermissionName::UsersManage);
    }
}
