<?php

namespace Database\Seeders;

use App\Models\Core\Permission;
use App\Models\Core\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = config('permissions.permissions');
        $mapper      = config('permissions.mapper');
        $roles       = config('permissions.roles');
        $blockedFeatures        = config('permissions.stop', []);
        $blockedPermissions     = [];

        foreach ($roles as $role){
            $roleItem = Role::query()->updateOrCreate([
                'name' => $role
            ]);
            cache()->forget('role.' . $roleItem->id);
        }
        foreach ($permissions as $model => $permissionCodes){
            foreach ($permissionCodes as $code){
                try {
                    $hiddenStatus = $code === 'f';
                    $item = Permission::query()->updateOrCreate([
                        'name' => sprintf('%s_%s', $mapper[$code], $model),
                        'hidden' => $hiddenStatus
                    ]);

                    if (in_array($model, $blockedFeatures)){
                        $blockedPermissions[] = $item->id;
                    }
                }catch (\Exception $e) {
                    dd($e->getMessage(), $permissionCodes);
                    continue;
                }
            }
        }

        $allDevPermissions = Permission::query()->where('name', 'like', 'full_management%')->get();
        $allWithoutDevPermissions = Permission::query()->whereNot('name', 'like', 'full_management%')->get();

        $devRole = Role::query()->where('name', 'developer')->first();
        $adminRole = Role::query()->where('name', 'administrator')->first();
        $marketerRole = Role::query()->where('name', Role::MARKETER_ROLE)->first();

        $devRole->attachPermissions(...$allDevPermissions);
        $devRole->attachPermissions(...$allWithoutDevPermissions);

        $adminRole->attachPermissions(...$allWithoutDevPermissions);
        $adminRole->attachPermissions('full_management_general', 'full_management_slider');
        $adminRole->revokePermissions(...$blockedPermissions);

        $marketerRole->attachPermissions('read_coupon', 'update_coupon', 'read_commission', 'read_payout');
    }
}
