<?php

namespace App\Listeners;

use App\Models\Core\Admin;
use App\Models\Core\Role;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendNewOrderNotification implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $salesEmail = setting('sales_email');

        if ($salesEmail && filter_var($salesEmail, FILTER_VALIDATE_EMAIL)){
            $salesUser = new User([
                'email' => $salesEmail,
                'name'  => 'Sales'
            ]);

            $salesUser->notify(new NewOrderNotification($event->order));
        }

        $event->order->orderable->notify(new NewOrderNotification($event->order));

        $admins = Admin::query()->withWhereHas('role', function ($query){
            $query->whereHas('permissions', function ($query){
                $query->where('name', 'read_order');
            })->whereNotIn('name',  ['developer', Role::MARKETER_ROLE]);
        })->get();

        foreach ($admins as $admin)
            $admin->notify(new NewOrderNotification($event->order));
    }
}
