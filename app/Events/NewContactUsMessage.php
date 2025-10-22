<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewContactUsMessage
{
    use Dispatchable, InteractsWithSockets, SerializesModels;


    /**
     * @param Message|Model $message
     */
    public function __construct(public readonly Message|Model $message){}

}
