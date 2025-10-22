<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ImageRequest;
use App\Models\Product;
use App\Services\ImageService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ImageController extends Controller
{
    public function __construct(private readonly ImageService $imageService)
    {
        $this->middleware('ableTo:create_product')->only('store');
        $this->middleware('ableTo:delete_product')->only('destroy');
        $this->middleware('ableTo:update_product')->only('updateStatus', 'updateOrder');
    }


    public function store(ImageRequest $request) :JsonResponse|bool
    {
        if ($request->ajax()){
            try {
                if (($product = Product::query()->find($request->product)) !== null){
                    $this->imageService->upload($product);
                    return  response()->json(['status' => true, 'message' => 'success'], 200);
                }
            }catch (Exception $exception){
                Log::error($exception->getMessage());
                Log::error("Error While uploading image");
            }
            return  response()->json(['status' => false, 'message' => 'error'], 500);
        }
        return false;
    }
    public function index(Request $request) :JsonResponse|bool
    {
        if ($request->ajax()){
            $resource = $this->imageService->listingImages($request);
            return response()->json($resource, 200);
        }
        return false;
    }
    public function updateStatus(Request $request) :JsonResponse|bool
    {
        if ($request->ajax()){
            return response()->json([
                'message' => __('backend.success_operation'),
                'status' => $this->imageService->changeStatus($request)
            ], 200);
        }
        return false;
    }

    public function updateTitle(Request $request) :JsonResponse|bool
    {
        if ($request->ajax()){
            return response()->json([
                'message' => __('backend.success_operation'),
                'status' => $this->imageService->changeTitle($request)
            ], 200);
        }
        return false;
    }

    public function updateOrder(Request $request) :JsonResponse|bool
    {
        if ($request->ajax()){
            return response()->json([
                'message' => __('backend.success_operation'),
                'status' => $this->imageService->changeOrder($request)
            ], 200);
        }
        return false;
    }

    public function destroy(Request $request) :JsonResponse|bool
    {
        if ($request->ajax()){
            return response()->json([
                'message' => __('backend.success_operation'),
                'status' => $this->imageService->delete($request)
            ], 200);
        }
        return false;
    }

}
