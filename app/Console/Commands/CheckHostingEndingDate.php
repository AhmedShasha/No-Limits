<?php

namespace App\Console\Commands;

use App\Models\Core\Admin;
use App\Models\User;
use App\Notifications\RenewHostNotification;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class CheckHostingEndingDate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:hosting';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Notification To Application Owner And Developer To Start The Process Of Backup And Renew Both Host And Domain';

    /**
     * Execute the console command.
     */
    public function handle()
    {
            try {
                $expireAt = setting('hosting_end_date');
                if ($expireAt && Carbon::parse($expireAt)->subDays(15)->lessThanOrEqualTo(now())){
                    $message = sprintf("You must renew the host %s it will expire after %s days at %s", url('/'), Carbon::parse($expireAt)->diff(today())->days, $expireAt);
                    $receivers = [new User(['email' => setting('owner_email')]), new User(['email' => setting('developer_email')])];
                    foreach ($receivers as $receiver){
                        if (!is_null($receiver->email))
                            Notification::send($receiver, new RenewHostNotification($message));
                    }

                    Notification::send(Admin::all(), new RenewHostNotification($message, true));

                    Log::channel('slack')->critical($message);
                }
            }catch (Exception $exception){
                Log::error($exception->getMessage());
            }
    }
}
