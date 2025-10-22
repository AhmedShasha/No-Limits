<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuBuilder extends Model
{
    use HasFactory;

    protected $fillable = ['type', 'order', 'parent_id', 'route', 'name'];

    const BACKEND_MENU = 'backend';
    const FRONT_MENU   = 'frontend';


    public function parent()
    {
        return $this->belongsTo(MenuBuilder::class, 'parent_id', 'id');
    }

    public function subMenus()
    {
        return $this->hasMany(MenuBuilder::class, 'parent_id', 'id')->orderBy('order');
    }

    public function scopeBackend($query)
    {
        return $query->where('type', self::BACKEND_MENU);
    }

    public function scopeFrontend($query)
    {
        return $query->where('type', self::FRONT_MENU);
    }

    public static function booted()
    {
        static::addGlobalScope('order', function ($builder) {
            $builder->orderBy('order');
        });
    }
}
