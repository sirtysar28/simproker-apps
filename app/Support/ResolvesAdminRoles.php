<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

trait ResolvesAdminRoles
{
    /**
     * Daftar nama role yang dianggap admin.
     */
    private function getAdminRoleNames(): array
    {
        $available = \Spatie\Permission\Models\Role::pluck('name')->toArray();

        // Prioritas: super_admin + admin
        if (in_array('super_admin', $available) || in_array('admin', $available)) {
            return array_filter(['super_admin', 'admin'], fn ($r) => in_array($r, $available));
        }

        // Fallback ke manager (role lama seeder)
        if (in_array('manager', $available)) {
            return ['manager'];
        }

        return [];
    }

    /**
     * Query user admin.
     */
    private function adminUsersQuery(): Builder
    {
        $roles = $this->getAdminRoleNames();

        if (!empty($roles)) {
            return User::where('is_active', true)
                ->whereHas('roles', fn ($q) => $q->whereIn('name', $roles));
        }

        // Ultimate fallback: user pertama yang aktif
        return User::where('is_active', true);
    }

    /**
     * Daftar nama role PIC.
     */
    private function getPicRoleNames(): array
    {
        $available = \Spatie\Permission\Models\Role::pluck('name')->toArray();

        if (in_array('pic', $available)) {
            return ['pic'];
        }
        if (in_array('staff', $available)) {
            return ['staff'];
        }

        return [];
    }

    /**
     * Query user PIC.
     */
    private function picUsersQuery(): Builder
    {
        $roles = $this->getPicRoleNames();

        if (!empty($roles)) {
            return User::role($roles[0]);
        }

        return User::where('is_active', true)
            ->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', ['super_admin', 'admin', 'viewer']));
    }
}
