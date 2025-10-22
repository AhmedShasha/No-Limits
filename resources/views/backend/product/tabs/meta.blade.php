<div
    class="tab-pane @if(request('tab') === strtolower($tab)) active @endif"
    id="tab-{{strtolower(str_replace(' ', '', $tab))}}"
    role="tabpanel"
    aria-labelledby="{{strtolower(str_replace(' ', '', $tab))}}-tab"
>
    <div class="card">
        <div class="card-body">
            @if(request('tab', 'base') === 'meta')
                @include('backend.shared.errors')
            @endif
            <form method="post" id="descriptionForm" action="{{route('products.update.meta', ['product' => $product->id])}}">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-1 col-md-12">
                        <label class="form-label" for="meta_title">{{__('backend.enter_').__('backend.product_meta_title')}}</label>
                        <input
                            type="text"
                            id="meta_title"
                            name="meta_title"
                            class="form-control"
                            value="{{$product->meta?->meta_title}}"
                            placeholder="{{__('backend.enter_').__('backend.product_meta_title')}} "
                        />
                    </div>
                    <div class="mb-1 col-md-12">
                        <label class="form-label" for="meta_description">{{__('backend.enter_').__('backend.product_meta_description')}}</label>
                        <textarea
                            type="text"
                            id="meta_description"
                            name="meta_description"
                            class="form-control"
                            placeholder="{{__('backend.enter_').__('backend.product_meta_description')}} "
                        >{{$product->meta?->meta_description}}</textarea>
                    </div>
                    <div class="mb-1 col-md-12 col-12">
                        <label class="form-label" for="meta_keywords">{{__('backend.product_meta_keywords')}}</label>
                        <select class="select2 w-100" multiple="multiple" name="meta_keywords[]" id="meta_keywords">
                            @foreach(explode(',', @$product->meta->meta_keywords)  as $item)
                                <option value="{{$item}}" selected>{{$item}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 mt-50">
                        <button type="submit" class="btn btn-success me-1">{{__('backend.buttons.save')}}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
