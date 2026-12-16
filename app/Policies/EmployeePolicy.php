<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;
use App\Support\PermissionName;

class EmployeePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo(PermissionName::ExtensionsView);
    }

    public function update(User $user, Employee $employee): bool
    {
        return $user->checkPermissionTo(PermissionName::ExtensionsOverride);
    }
}
