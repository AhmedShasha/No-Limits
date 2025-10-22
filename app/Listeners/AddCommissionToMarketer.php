<?php

namespace App\Listeners;

use App\Traits\CheckMarketerCommission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AddCommissionToMarketer implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels, CheckMarketerCommission;
    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $order = $event->order;

        $this->handleAddCommission($order, false);
    }
}
