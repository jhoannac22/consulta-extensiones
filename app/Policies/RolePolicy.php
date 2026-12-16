<?php

namespace App\Policies;

use App\Models\User;
use App\Support\PermissionName;
use Spatie\Permission\Models\Role;

class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo(PermissionName::RolesManage);
    }

    public function create(User $user): bool
    {
        return $user->checkPermissionTo(PermissionName::RolesManage);
    }

    public function update(User $user, Role $role): bool
    {
        return $user->checkPermissionTo(PermissionName::RolesManage);
    }

    public function delete(User $user, Role $role): bool
    {
        return $user->checkPermissionTo(PermissionName::RolesManage);
    }
}
