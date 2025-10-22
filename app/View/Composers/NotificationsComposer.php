<?php

namespace App\View\Composers;

use App\Models\Core\Language;
use Illuminate\View\View;

class NotificationsComposer
{
    public function compose(View $view)
    {
        $notifications = request()->user()->notifications()->unread()->get();

        $view->with('locales', $this->activeLanguages());

        $view->with('notifications', $notifications);

        $view->with('notifications_count', count($notifications));
    }

    private function activeLanguages()
    {
        return cache()->remember('active_languages', now()->addDay(), fn() => Language::query()->with('countries')->whereIsActive(1)->get());
    }
}
