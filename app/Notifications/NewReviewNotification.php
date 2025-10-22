<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewReviewNotification extends Notification
{
    use Queueable;

    /**
     * @param Review $review
     */

    public function __construct(private readonly Review $review){}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }

    /**
     * @param object $notifiable
     * @return array
     */
    public function toDatabase(object $notifiable) :array
    {
        return [
            'message' => Str::limit(sprintf('(%s) %s, %s', $this->review->rate, $this->review->name, $this->review->comment), 30),
            'route'   => 'notification.read',
            'alert'   => 'backend.notifications.new_review_message',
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
