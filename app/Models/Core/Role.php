<?php

namespace App\Models\Core;

use App\Traits\HasPermission;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory, HasPermission;

    const MARKETER_ROLE = 'MARKETERS';

    protected $fillable = ['name'];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_role', 'role_id', 'permission_id');
    }
    public function admins()
    {
        return $this->hasMany(Admin::class, 'role_id');
    }

}
