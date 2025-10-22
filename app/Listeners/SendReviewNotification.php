<?php

namespace App\Listeners;

use App\Models\Core\Admin;
use App\Notifications\NewReviewNotification;

class SendReviewNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $admins = Admin::query()->withWhereHas('role', function ($query){
            $query->whereHas('permissions', function ($query){
                $query->where('name', 'read_review');
            })->whereNot('name', 'developer');
        })->get();

        foreach ($admins as $admin)
            $admin->notify(new NewReviewNotification($event->review));
    }
}
