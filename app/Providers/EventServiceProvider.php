<?php

namespace App\Providers;

use App\Events\NewContactUsMessage;
use App\Events\NewOrder;
use App\Events\NewReview;
use App\Listeners\AddCommissionToMarketer;
use App\Listeners\NewUserRegistered;
use App\Listeners\SendConfirmationMessage;
use App\Listeners\SendNewOrderNotification;
use App\Listeners\SendReviewNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
            NewUserRegistered::class,
        ],
        NewContactUsMessage::class => [
            SendConfirmationMessage::class
        ],
        NewReview::class => [
          SendReviewNotification::class
        ],
        NewOrder::class => [
            SendNewOrderNotification::class,
            AddCommissionToMarketer::class
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
