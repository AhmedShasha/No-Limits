<?php

namespace App\Notifications;

use App\Models\Core\Admin;
use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ContactUsMessageNotification extends Notification
{
    use Queueable;

    /**
     * @param Message|Model $contactUs
     */
    public function __construct(private readonly Message|Model $contactUs){}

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
        $contactUs = $this->contactUs;
        return (new MailMessage)->subject('Your Message Submitted Successfully')
            ->view('mails.contact', compact('contactUs'));
    }

    public function toDatabase(object $notifiable) :array
    {
        return [
            'message' => Str::limit(sprintf('%s, %s', $this->contactUs->name, $this->contactUs->message), 30),
            'route'   => 'notification.read',
            'alert'   => 'backend.notifications.new_contact_us_message',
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
