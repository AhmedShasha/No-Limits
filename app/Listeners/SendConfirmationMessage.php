<?php

namespace App\Listeners;

use App\Events\NewContactUsMessage;
use App\Models\Core\Admin;
use App\Notifications\ContactUsMessageNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendConfirmationMessage implements ShouldQueue
{

    /**
     * Handle the event.
     */
    public function handle(NewContactUsMessage $event): void
    {
        $event->message->notify(new ContactUsMessageNotification($event->message));

        $admins = Admin::query()->withWhereHas('role', function ($query){
            $query->whereHas('permissions', function ($query){
                $query->where('name', 'read_message');
            })/*->whereNot('name', 'developer')*/;
        })->get();

        foreach ($admins as $admin)
            $admin->notify(new ContactUsMessageNotification($event->message));
    }
}
