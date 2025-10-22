<div
    class="tab-pane @if(request('tab', 'base') === strtolower($tab)) active @endif"
    id="tab-{{strtolower(str_replace(' ', '', $tab))}}"
    role="tabpanel"
    aria-labelledby="{{strtolower(str_replace(' ', '', $tab))}}-tab"
>
    <div class="card">
        <div class="card-body">
            @if(request('tab', 'base') === 'base')
                @include('backend.shared.errors')
            @endif
            <form method="post" action="{{route('products.update.base', ['product' => $product->id])}}" enctype="multipart/form-data">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-1 col-md-12 col-12">
                        <label class="form-label" for="sku">{{__('backend.product_sku')}} (SKU)</label>
                        <input type="text" name="sku" value="{{$product->sku}}" id="sku" class="form-control"  placeholder="{{__('backend.enter_') . __('backend.product_sku')}}" />
                    </div>

                    <div class="mb-1 col-md-12 col-12">
                        <label class="form-label" for="type">{{__('backend.product_type')}}</label>
                        <select class="select2 w-100" name="type" id="type">
                            <option value="simple" @selected($product->type === 'simple')>{{__('backend.simple_product')}}</option>
                            <option value="composite" @selected($product->type === 'composite')>{{__('backend.composite_product')}}</option>
                        </select>
                    </div>

                    <div class="mb-1 col-md-12 col-12">
                        <label class="form-label" for="tags">{{__('backend.product_tags')}}</label>
                        <select class="select2 w-100" multiple="multiple" name="tags[]" id="tags">
                            @foreach($tags as $tag)
                                <option value="{{$tag->id}}" @if(in_array($tag->id, $productTags)) selected @endif>{{$tag->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-1 col-md-12 col-12">
                        <label class="form-label" for="category">{{__('backend.product_category')}}</label>
                        <select class="select2 w-100" name="category" id="category">
                                @foreach($categories as $category)
                                    <optgroup label="{{$category->name}}">
                                        @foreach($category->subCategories as $subCategory)
                                            <option value="{{$subCategory->id}}" @if($product->category_id == $subCategory->id) selected @endif>{{$subCategory->name}}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                        </select>
                    </div>

                    <div class="mb-1 col-md-12 col-12">
                        <label class="form-label" for="brand">{{__('backend.product_brand')}}</label>
                        <select class="select2 w-100" name="brand" id="brand">
                            @foreach($brands as $brand)
                                <option value="{{$brand->id}}" @if($product->brand_id == $brand->id) selected @endif>{{$brand->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-1 col-md-12 col-12">
                        <label class="form-label" for="variants">{{__('backend.product_variants')}}</label>
                        <select class="select2 w-100" name="variants[]" id="variants" multiple="multiple">
                            @foreach($attributes as $attribute)
                                <option value="{{$attribute->id}}"  @if(in_array($attribute->id, $productVariants)) selected @endif >{{$attribute->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-1 col-md-12">
                        <label class="form-label" for="video_url">{{__('backend.product_video_url')}}</label>
                        <input type="url" name="video_url" value="{{old('video_url', $product->video_url)}}" id="video_url" class="form-control"  placeholder="{{__('backend.enter_') . __('backend.product_video_url')}}" />
                    </div>

                    <div class="mb-1 col-md-8 col-12">
                        <div class="border rounded p-2">
                            <h4 class="mb-1">{{__('backend.product_feature_image')}}</h4>
                            <div class="d-flex flex-column flex-md-row">
                                <img
                                    src="{{$product->feature_image}}"
                                    id="blog-feature-image"
                                    class="rounded me-2 mb-1 mb-md-0"
                                    width="170"
                                    height="110"
                                    alt="Blog Featured Image"
                                />
                                <div class="featured-info">
                                    {{--                                                        <small class="text-muted">Required image resolution 800x400, image size 10mb.</small>--}}
                                    <p class="my-50">
                                        <a href="javascript:void(0)" id="blog-image-text"></a>
                                    </p>
                                    <div class="d-inline-block">
                                        <input class="form-control" name="feature_image" type="file" id="blogCustomFile" onchange="preview(this)" accept="image/*" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-1 col-md-4">
                        <div class="row">

                            <div class="mb-1 col-md-12">
                                <div class="form-check form-check-danger form-switch">
                                    <input type="checkbox" class="form-check-input" @if($product->is_best) checked @endif name="is_best" id="is_best">
                                    <label class="form-check-label" for="is_best">{{__('backend.product_is_best')}}</label>
                                </div>
                            </div>
                            <div class="mb-1 col-md-12">
                                <div class="form-check form-check-success form-switch">
                                    <input type="checkbox" class="form-check-input" name="is_visible" @if($product->is_visible) checked @endif  id="is_visible">
                                    <label class="form-check-label" for="is_visible">{{__('backend.product_is_visible')}}</label>
                                </div>
                            </div>

                            <div class="mb-1 col-md-12">
                                <div class="form-check form-check-success form-switch">
                                    <input type="checkbox" class="form-check-input" name="is_out_of_stock" @if($product->is_out_of_stock) checked @endif  id="is_out_of_stock">
                                    <label class="form-check-label" for="is_out_of_stock">{{__('backend.product_is_out_of_stock')}}</label>
                                </div>
                            </div>

                            <div class="mb-1 col-md-12" style="display:none;">
                                <div class="form-check form-check-success form-switch">
                                    <input type="checkbox" class="form-check-input" name="quantity_is_important" @if($product->quantity_is_important) checked @endif  id="quantity_is_important">
                                    <label class="form-check-label" for="quantity_is_important">{{__('backend.product_quantity_is_important')}}</label>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="col-12 mt-50">
                        <button type="submit" class="btn btn-success me-1">{{__('backend.buttons.save')}}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
