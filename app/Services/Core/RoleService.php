<?php


namespace App\Services\Core;



use App\Models\Core\Role;

class RoleService
{

    public function getAllRoles()
    {
        return Role::query()
            ->where('name', '<>', 'developer')
            ->where('name', '<>', Role::MARKETER_ROLE)
            ->get();
    }

    public function index()
    {
        return Role::query()->with('admins', 'permissions')
            ->where('name', '<>','developer')
            ->where('name', '<>',Role::MARKETER_ROLE)
            ->get();
    }

    public function store($request)
    {
        $role = Role::query()->create($request->only('name'));
        $role->attachPermissions(...array_map('intval', $request->permissions));

        return $role;
    }

    public function update($request, $role)
    {
        $role->update($request->only('name'));

        $role->syncPermissions(...array_map('intval', $request->permissions));

        cache()->forget("role.$role->id");

        return $role;
    }

    public function delete($role)
    {
        if ($role->admins()->count() > 0){

            cache()->forget("role.$role->id");

            return $role->delete();
        }
        return false;
    }


}
