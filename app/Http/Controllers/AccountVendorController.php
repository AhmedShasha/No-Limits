<?php

namespace App\Http\Controllers;


use App\Models\Core\Vendor;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Support\Facades\File as SystemFile;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AccountVendorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:vendor');
        $this->middleware(function ($request, $next){
            if (!$request->user()->is_approved)
                return $next($request);
            else
                abort(403);
        });
    }

    public function vendorDocs(Request $request) :RedirectResponse
    {
        try {
            $user = $request->user('vendor');
            $request->validate([
                'code'   => ['required', Rule::unique('vendors', 'code')->ignore($user->id, 'id')],
                'docs'   => ['nullable', 'array', 'min:1'],
                'docs.*' => ['required', File::types(['image/png', 'image/jpg', 'image/jpeg', 'application/pdf'])->max(3072)]
            ]);


            if ($docs = $request->file('docs')) {
                foreach ($docs as $doc) {
                    $user->addMedia($doc)->toMediaCollection('vendor_docs');
                }
            }

            return back()->with('success', __('frontend.success_operation'));

        }catch (Exception $e){
            Log::error("Uploading Vendor Docs Error");
            Log::error($e->getMessage());
            return back()->withInput()->withErrors(['code' => __('frontend.invalid_vendor_code')])->with('error', __('frontend.failed_operation'));
        }
    }

    public function RemoveVendorDocs(Request $request, $media) :RedirectResponse
    {
        $doc = Media::query()->where('id', $media)
            ->where('model_type', Vendor::class)
            ->where('model_id', $request->user('vendor')->id)->first();

        if (SystemFile::exists($doc->getPath())){
            SystemFile::delete(dirname($doc->getPath()));
        }

        $doc->delete();

        return back()->with('success', __('frontend.success_operation'));
    }
}
