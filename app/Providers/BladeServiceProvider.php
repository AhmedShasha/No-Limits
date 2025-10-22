<?php

namespace App\Providers;

use App\Http\Controllers\Core\Backend\MenuBuilderController;
use App\Models\Core\Currency;
use App\Models\Core\Language;
use App\Models\Core\MenuBuilder;
use App\Models\Core\Role;
use App\Models\Product;
use App\View\Components\DataTableComponent;
use App\View\Composers\NotificationsComposer;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View as View2;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class BladeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if (!$this->app->runningInConsole()){
            Role::query()->with('permissions')->each(function ($role){
                if (!cache()->has("role.$role->id")){
                    cache()->remember("role.$role->id", now()->addDay(), fn() => $role->permissions->pluck('name')->toArray());
                }
            });
        }

//        view()->composer('backend.shared.sidebar', function (View $view){
//            $query = MenuBuilder::query()->whereNull('parent_id')->backend()->with('subMenus');
//            if ($query->count() === 0)
//                (new MenuBuilderController())->sync();
//
//            $links = $query->get();
//            $view->with('links', $links);
//        });


        View2::composer(['backend.shared.header', 'backend.cart.navbar'], NotificationsComposer::class);

        View2::composer(['frontend.layouts.master'], function (View $view){
            $view->with('currencies', Currency::query()->with('countries')->whereIsActive(1)->get());
            $view->with('locales', Language::query()->with('countries')->whereIsActive(1)->get());
            $view->with('cart', Product::query()
                ->with(['childs' => fn($q) => $q->whereIn('sku', array_column(session('cart', []), 'child')), 'prices', 'childs.prices', 'parentProduct', '_attributes'])
                ->withAvg('reviews', 'rate')
                ->withCount('reviews')
                ->where('is_visible', true)
                ->whereIn('id', array_keys(session('cart', [])))
                ->get()->filter(fn($item) => $item->valid()));
        });


        Blade::directive('routeIs', function ($regx, $success = true, $fail = false){
           return  fnmatch($regx, Route::currentRouteName()) ? $success : $fail;
        });

        Blade::component('dt'  , DataTableComponent::class);

        Blade::directive('ableTo', function ($permission){
            $permissions = implode(',', array_map(fn($onePermission) => "'$onePermission'", array_map('trim', explode(',', $permission))));
            return "<?php if(auth('admin')->check() && auth('admin')->user()->ableTo($permissions)) : ?>";
        });

        Blade::directive('endAbleTo', function (){
            return '<?php endif; ?>';
        });

    }
}
