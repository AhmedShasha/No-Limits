<?php

namespace App\Models;

use App\Notifications\AccountVerificationNotification;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'shipping'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function reviews() :HasMany
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new AccountVerificationNotification(request()->route()->getName()));
    }

    public function sendPasswordResetNotification($token)
    {
        $request = Request::createFromGlobals();
        $ip = $request->getClientIp();
        $this->notify(new ResetPasswordNotification($token, request()->route()->getName(), $ip, 'users'));
    }

    public function wishList()
    {
        return $this->morphMany(WishList::class, 'visitable');
    }

    public function shipping($key) :string
    {
        $data = json_decode($this->shipping, true);
        return Arr::get($data, $key, '');
    }
}
