<?php

namespace App\Listeners;

use App\Models\Core\Admin;
use App\Notifications\NewClientRegisteredNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NewUserRegistered
{
    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $admins = Admin::query()->whereHas('role', function ($query) {
            $query->whereHas('permissions', function ($query) {
                $query->whereIn('name', ['read_user', 'read_vendor']);
            });
        })->whereNotNull('email_verified_at')->get();
        foreach ($admins as $admin) {
            $admin->notify(new NewClientRegisteredNotification($event->user));
        }
    }
}
