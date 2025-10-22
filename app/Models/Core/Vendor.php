<?php

namespace App\Models\Core;

use App\Models\Review;
use App\Models\WishList;
use App\Notifications\AccountVerificationNotification;
use App\Notifications\ResetPasswordNotification;
use Database\Factories\VendorFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;
use Laravel\Sanctum\HasApiTokens;
use Psy\Util\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Vendor extends Authenticatable implements HasMedia, MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, InteractsWithMedia;

    protected $fillable = ['name', 'email', 'phone', 'email_verified_at', 'password', 'code', 'is_approved', 'shipping'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_approved'       => 'boolean',
    ];

    public function reviews() :HasMany
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public static function newFactory()
    {
        return new VendorFactory();
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new AccountVerificationNotification(request()->route()->getName()));
    }

    public function sendPasswordResetNotification($token)
    {
        $request = Request::createFromGlobals();
        $ip = $request->getClientIp();
        $this->notify(new ResetPasswordNotification($token, request()->route()->getName(), $ip, 'vendors'));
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
