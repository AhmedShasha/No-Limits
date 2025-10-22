<?php

namespace App\Notifications;

use App\Enums\PayoutStatus;
use App\Models\Payout;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PayoutStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(private Payout $payout) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        if ($this->payout->status == PayoutStatus::APPROVED->value){
            return (new MailMessage)
                ->subject('Payout Confirmed')
                ->greeting('Hello, ' . $notifiable->full_name)
                ->line('We are pleased to inform you that new payout has been successfully processed.')
                ->line('Payout Details:')
                ->line('Amount: ' . $this->payout->amount . ' ' . $this->payout->currency)
                ->line('Date: ' . $this->payout->updated_at->format('Y-m-d H:i'))
                ->action('View Your Payouts', route('payouts.index'))
                ->line('Thank you for your hard work and contributions!');
        }

        return (new MailMessage)
            ->subject('Payout Rejected')
            ->greeting('Hello, ' . $notifiable->full_name)
            ->line('We regret to inform you that some of your approved payouts has been rejected.')
            ->line('You can review your payout details and reach us if necessary.')
            ->action('View Your Payouts', route('payouts.index'))
            ->line('Thank you for your understanding.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        if ($this->payout->status == PayoutStatus::APPROVED->value){
            return [
                'message' => 'We are pleased to inform you that new payout has been successfully processed.',
                'route'   => 'notification.read',
                'alert'   => 'backend.notifications.new_payout_approved',
                'type'    => 'success',
            ];
        }


        return [
            'message' => 'We regret to inform you that some of your approved payouts has been rejected.',
            'route'   => 'notification.read',
            'alert'   => 'backend.notifications.payout_rejected',
            'type'    => 'danger',
        ];
    }
}
