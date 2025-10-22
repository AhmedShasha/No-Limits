<?php

namespace App\Traits;

use App\Models\Core\Permission;
use Illuminate\Database\Eloquent\Collection;

trait HasPermission
{
    public function attachPermissions(...$permissions)
    {
        $permissionsIds = array_diff($this->preparePermissions($permissions), $this->permissions->pluck('id')->toArray());

        $this->permissions()->attach($permissionsIds);
    }

    public function syncPermissions(...$permissions)
    {
        $permissionsIds = $this->preparePermissions($permissions);

        $this->permissions()->sync($permissionsIds);
    }

    public function revokePermissions(...$permissions)
    {
        $permissionsIds = $this->preparePermissions($permissions);

        $this->permissions()->detach($permissionsIds);
    }


    public function ableTo(...$permissions)
    {
        return $this->permissions()->whereIn('name', $permissions)->count() > 0;
    }

    private function preparePermissions($permissions)
    {
        if (empty($permissions))
            return [];

        if (is_integer($permissions[0]))
            return Permission::query()->whereIn('id', $permissions)->pluck('id')->toArray();

        if (is_string($permissions[0]))
            return Permission::query()->whereIn('name', $permissions)->pluck('id')->toArray();

        if ($permissions instanceof Collection && $permissions[0] instanceof Permission)
            return $permissions->pluck('id')->toArray();

        if (is_array($permissions) && $permissions[0] instanceof Permission)
            return array_column($permissions, 'id');
    }
}