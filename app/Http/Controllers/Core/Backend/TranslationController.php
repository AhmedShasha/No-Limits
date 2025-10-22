<?php

namespace App\Http\Controllers\Core\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\TranslationRequest;
use App\Models\Core\Language;
use Brick\VarExporter\VarExporter;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;

class TranslationController extends Controller
{
    public function index($locale = null, $group = null)
    {
        $languages = Language::query()->whereIsActive(1)->select('code', 'flag', 'name', 'native')->get();

        $locale = Language::query()->whereIsActive(1)->where('code', $locale)->exists() ? $locale : app()->getLocale();

        $groups = $this->groups($locale);

        $items = $this->getTranslationsOf($locale, $group);

        return view('backend.setting.translation', compact('languages', 'groups', 'items'));
    }

    public function save(TranslationRequest $request)
    {
        $file = lang_path($request->locale . DIRECTORY_SEPARATOR . $request->group . '.php');
        if (!File::exists($file))
            return redirect()->back()->with('error_message', __('backend.errors.file_not_found'));

        $items = Arr::dot(File::getRequire($file));

        $items[$request->key] = $request->value;

        $this->saveInFile($file, $items);

       return redirect()->back()->with('success_message', __('backend.success.translation_saved_successfully'));
    }

    public function delete(TranslationRequest $request)
    {
        $file = lang_path($request->locale . DIRECTORY_SEPARATOR . $request->group . '.php');
        if (!File::exists($file))
            return redirect()->back()->with('error_message', __('backend.errors.file_not_found'));

        $items = Arr::dot(File::getRequire($file));

        unset($items[$request->key]);

        $placeholder = "<?php \n\n return %s;";

        File::put($file, sprintf($placeholder, VarExporter::export(Arr::undot($items), VarExporter::TRAILING_COMMA_IN_ARRAY)));

        return redirect()->back()->with('success_message', __('backend.success.translation_saved_successfully'));
    }

    public function sync()
    {
        $languages = Language::query()->whereIsActive(1)->select('code', 'flag', 'name', 'native')->get();

        $items = [];
        foreach ($languages as $language){
            foreach (File::allFiles(lang_path($language->code)) as $file){
                $items[pathinfo(basename($file), PATHINFO_FILENAME)][$language->code] = Arr::dot(File::getRequire($file));
            }
        }

        foreach ($items as $fileName => $locales){
            foreach ($locales as $locale => $content){
                $values = $content;
                $otherLocales = $locales;
                unset($otherLocales[$locale]);
                foreach ($values as $key => $value){
                    foreach ($otherLocales as $loc => $internalContent){
                        if (!in_array($key, array_keys($internalContent))){
                            $items[$fileName][$loc][$key] = $value;
                        }
                    }
                }
            }
        }

        foreach ($items as $fileName => $locales){
            foreach ($locales as $locale => $content){
                $file = lang_path($locale . DIRECTORY_SEPARATOR . $fileName . '.php');
                $this->saveInFile($file, $content);
            }
        }

        return redirect()->back()->with('success_message', __('backend.success.translation_saved_successfully'));
    }


    private function saveInFile($file, $content)
    {
        $placeholder = "<?php \n\n return %s;";

        File::put($file, sprintf($placeholder, VarExporter::export(Arr::undot($content), VarExporter::TRAILING_COMMA_IN_ARRAY)));

    }
    private function groups($locale = null)
    {
        $locale = $locale ? $locale : app()->getLocale();

        $groups = [];

        foreach (glob(lang_path($locale) . DIRECTORY_SEPARATOR . '*.php') as $file){
            $fileName = pathinfo(basename($file), PATHINFO_FILENAME);
            $groups[$fileName] = ucwords($fileName);
        }

        return $groups;
    }

    public function getTranslationsOf($locale = null, $group = null){
        $locale = $locale ? $locale : app()->getLocale();

        if (!File::exists(lang_path($locale))){
            return [];
        }

        $path  = lang_path($locale . DIRECTORY_SEPARATOR . $group . '.php');

        if ($group && !File::exists($path)){
            return [];
        }

        if ($group && File::exists($path)){
            return [$group => $this->getTranslationsByPath($path)];
        }

        $data = [];
        foreach (File::allFiles(lang_path($locale)) as $index => $langFile){
           $data[$langFile->getFilenameWithoutExtension()] = $this->getTranslationsByPath($langFile);
        }
        return $data;

    }

    private function getTranslationsByPath($path)
    {
        return Arr::dot(File::getRequire($path));
    }
}
