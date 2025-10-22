<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class RenewHostNotification extends Notification
{
    use Queueable;

    /**
     * @param string $message
     * @param bool $isDatabase
     */
    public function __construct(private readonly string $message, private readonly bool $isDatabase = false){}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [$this->isDatabase ? 'database' : 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $content = $this->message;
        $name = strstr($notifiable->email, '@', true);
        return (new MailMessage)->subject('Renew Host And Domain Of ' . config('app.name'))->view('mails.renew', compact('content', 'name'));
    }

    public function toDatabase(object $notifiable) :array
    {
        return [
            'message' => $this->message,
            'alert'   => 'backend.notifications.renew_host_and_domain',
        ];
    }
}
