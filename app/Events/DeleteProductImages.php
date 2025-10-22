<?php

namespace App\Events;

use App\Models\Product;
use Exception;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DeleteProductImages
{
    use Dispatchable, SerializesModels;

    /**
     * @param array $ids
     * @param bool $isRestore
     * @param bool $isForceDelete
     * @param mixed|null $related
     */
    public function __construct(array $ids, bool $isRestore = true, bool $isForceDelete = true, mixed $related = null)
    {

        try {
            if ($isRestore)
                $this->restore($related, $ids);
            if (!$isRestore && $isForceDelete)
                $this->forceDelete($ids);
            if (!$isRestore && !$isForceDelete)
                $this->delete($related, $ids);
        }catch (Exception $exception){
            Log::error("Failed in Events Of Deleting/Restoring Brand Or Category");
            Log::error($exception->getMessage());
        }
    }

    private function forceDelete($ids) :void
    {
        delete_product_media($ids);
    }

    private function delete($related, $ids) :void
    {
        Product::query()->whereIn($related, $ids)->delete();
    }

    private function restore($related, $ids) :void
    {
        Product::query()->whereIn($related, $ids)->restore();
    }

}
