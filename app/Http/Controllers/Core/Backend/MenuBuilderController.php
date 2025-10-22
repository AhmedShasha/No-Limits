<?php

namespace App\Http\Controllers\Core\Backend;

use App\Http\Controllers\Controller;
use App\Models\Core\MenuBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class MenuBuilderController extends Controller
{

    public function index()
    {
        if (MenuBuilder::query()->backend()->doesntExist())
            $this->sync();


        $backendMenus = MenuBuilder::query()->backend()->whereNull('parent_id')->with('subMenus')->get();

        $frontendMenus = MenuBuilder::query()->frontend()->whereNull('parent_id')->with('subMenus')->get();

        return view('backend.setting.menus', compact('backendMenus', 'frontendMenus'));
    }

    public function sync()
    {
        $list = [];
        $replace = ['index' => 'Show All items', 'create' => 'Add New item'];

        foreach (Route::getRoutes()->get('GET') as $route){
            if (Str::startsWith($route->uri, app()->getLocale() . '/backend') && !Str::contains($route->uri, '}')){
                $moduleName = explode('.', $route->getName())[0];
                $list[ucwords($moduleName)][] = [
                    'name'  => str_replace(['items', 'item'], [Str::plural(ucwords($moduleName)), ucwords($moduleName)],  str_replace(array_keys($replace), array_values($replace), str_replace($moduleName . '.','', $route->getName()))),
                    'route' => $route->getName(),
                    'order' => 1,
                    'type'  => 'backend'
                ];
            }
        }

        MenuBuilder::query()->delete();

        foreach ($list as $parent => $items) {
            $parent = MenuBuilder::query()->updateOrCreate([
                'name' => $parent,
                'order' => 1,
                'type'  => 'backend',
                'parent_id' => null
            ]);

            foreach ($items as $item) {
                MenuBuilder::query()->updateOrCreate([
                    'parent_id' => $parent->id,
                    'route'     => $item['route']
                ], $item);
            }
        }

        return redirect()->route('setting.menus');
    }

    public function order(Request $request)
    {
        if ($request->ajax()){
            foreach ($request->all() as $id => $order){
                MenuBuilder::query()->where('id', $id)->update([
                    'order' => $order
                ]);
            }
            return response()->json(['status' => 'success'], 200);
        }

        abort(404);
    }
}
