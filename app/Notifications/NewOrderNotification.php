<?php

namespace App\Notifications;

use App\Models\Core\Admin;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewOrderNotification extends Notification
{
    use Queueable;

    /**
     * @param Order $order
     */
    public function __construct(private readonly Order $order){}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [$notifiable instanceof Admin ? 'database' : 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order;
        $user  = $notifiable;
        return (new MailMessage)->subject(sprintf('Your Order #%s Submitted Successfully', $this->order->id))
            ->view('mails.order', compact('order', 'user'));
    }

    public function toDatabase(object $notifiable) :array
    {
        return [
            'message' => Str::limit(sprintf('New Order #%s, From %s', $this->order->id, $this->order->orderable->name), 30),
            'route'   => 'notification.read',
            'alert'   => 'backend.notifications.new_order_message',
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
