<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Core\Country;
use App\Models\Payout;
use App\Notifications\AccountVerificationNotification;
use App\Notifications\ResetPasswordNotification;
use App\Observers\CountryObserver;
use App\Observers\DeleteProductObserver;
use App\Observers\PayoutObserver;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        Country::observe(CountryObserver::class);

        Brand::observe(DeleteProductObserver::class);

        Category::observe(DeleteProductObserver::class);

        Payout::observe(PayoutObserver::class);

        AccountVerificationNotification::createUrlUsing(function ($notifiable, $route){
           $prefix = explode('.', $route);

           $neededRoute = sprintf('%s.verification.verify', in_array($prefix[0], ['backend', 'vendor']) ? $prefix[0] :'');
            return URL::temporarySignedRoute(
                trim($neededRoute, '.'),
                Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)), [
                'id'    => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification())
            ]);
        });

        ResetPasswordNotification::createUrlUsing(function ($user, $token, $route){
            return $route === 'backend.password.email'
                ? route('backend.password.reset', ['token' => $token, 'email' => $user->email])
                : ($route === 'vendor.password.email'
                    ? route('vendor.password.reset', ['token' => $token, 'email' => $user->email])
                    : route('user.password.reset', ['token' => $token, 'email' => $user->email]));
        });

        if (!$this->app->runningInConsole()){
            config()->set('logging.channels.slack.url', setting('slack_webhook_url', env('LOG_SLACK_WEBHOOK_URL', '')));
            config()->set('mail.mailers.smtp.host', setting('no-reply_smtp_host', env('MAIL_HOST', '')));
            config()->set('mail.mailers.smtp.port', setting('no-reply_smtp_port', env('MAIL_PORT', '')));
            config()->set('mail.mailers.smtp.username', setting('no-reply_smtp_user', env('MAIL_USERNAME', '')));
            config()->set('mail.mailers.smtp.password', setting('no-reply_smtp_password', env('MAIL_PASSWORD', '')));
            config()->set('mail.from.address', setting('no-no-reply_email', env('MAIL_FROM_ADDRESS', '')));
            config()->set('mail.from.name', setting('no-reply_from', env('MAIL_FROM_NAME', '')));
        }

    }

}
