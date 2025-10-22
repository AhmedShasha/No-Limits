<?php

namespace App\Http\Controllers\Core\Backend;

use App\Http\Requests\Core\RoleRequest;
use App\Models\Core\Permission;
use App\Models\Core\Role;
use App\Services\Core\PermissionService;
use App\Services\Core\RoleService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    private RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->middleware('ableTo:read_role'  )->only('index');
        $this->middleware('ableTo:create_role')->only('create', 'store');
        $this->middleware('ableTo:update_role')->only('edit', 'update');
        $this->middleware('ableTo:delete_role')->only('destroy');

        $this->roleService = $roleService;
    }

    public function index()
    {
        $roles = $this->roleService->index();
        return view('backend.role.index', compact('roles'));
    }

    public function create()
    {
        $permissions = is_developer() ? Permission::query()->orderBy('id')->get() : Permission::query()->whereHidden(0)->orderByDesc('id')->get();

        $permissionsGroups = [];

        $allowed = array_keys(config('permissions.permissions'));

        foreach ($permissions as $permission){
            $model = substr($permission->name,strrpos($permission->name, '_') + 1);
            if (in_array($model, $allowed)){
                $alias = substr($permission->name, 0, strrpos($permission->name, '_') );
                $permissionsGroups[$model][] = ['permission' => $permission, 'alias' => $alias];
            }
        }


        return view('backend.role.create', compact('permissionsGroups'));
    }

    public function store(RoleRequest $roleRequest)
    {
        $this->roleService->store($roleRequest);
        return redirect()->route('role.index')->with('success', __('backend.success_operation'));
    }

    public function edit(Role $role)
    {
        if ($role->name === Role::MARKETER_ROLE)
            abort(403);

        $permissions = is_developer() ? Permission::query()->orderByDesc('id')->get() : Permission::query()->whereHidden(0)->get();

        $permissionsGroups = [];

        $blockedPermissions = config('permissions.stop', []);

        foreach ($permissions as $permission){
            $model = substr($permission->name,strrpos($permission->name, '_') + 1);
            if (!in_array($model, $blockedPermissions) || is_developer()){
                $alias = substr($permission->name, 0, strrpos($permission->name, '_') );
                $permissionsGroups[$model][] = ['permission' => $permission, 'alias' => $alias];
            }
        }

        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('backend.role.edit', compact('permissionsGroups', 'role', 'rolePermissions'));
    }

    public function update(RoleRequest $roleRequest, Role $role)
    {
        $this->roleService->update($roleRequest, $role);
        return redirect()->route('role.index')->with('success', __('backend.success_operation'));
    }

    public function destroy(Role $role)
    {
       return  $this->roleService->delete($role)
            ? redirect()->route('role.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('role.index')->with('error_message', __('backend.cannot_delete_role_as_it_has_active_admins'));
    }
}
