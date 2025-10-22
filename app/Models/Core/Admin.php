<?php

namespace App\Models\Core;

use App\Enums\PayoutStatus;
use App\Models\MarketerCommission;
use App\Models\Payout;
use App\Notifications\AccountVerificationNotification;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $guarded = [];

    public function role() :BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }


    public function getIsMarketerAttribute() :bool
    {
        return $this->role->name === Role::MARKETER_ROLE;
    }

    public function ableTo(...$permissions)
    {
        return !empty(array_intersect(cache("role.$this->role_id"), $permissions));
        //return $this->role->ableTo(...$permissions);
    }

    public function getFullNameAttribute(): string
    {
        return ucwords(Str::of(explode('@', $this->email)[0] ?? $this->username)->camel());
    }
    public function sendEmailVerificationNotification()
    {
        $this->notify(new AccountVerificationNotification(request()->route()->getName()));
    }

    public function sendPasswordResetNotification($token)
    {
        $request = Request::createFromGlobals();
        $ip = $request->getClientIp();
        $this->notify(new ResetPasswordNotification($token, request()->route()->getName(), $ip, 'admins'));
    }

    public function wallet(): HasMany
    {
        return $this->hasMany(Payout::class, 'marketer_id')
            ->where('status', PayoutStatus::APPROVED->value)
            ->where('is_approved_before', true);
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(MarketerCommission::class, 'marketer_id');
    }
}
