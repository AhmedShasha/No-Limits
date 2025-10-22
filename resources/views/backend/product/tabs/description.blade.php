<div
    class="tab-pane @if(request('tab') === strtolower($tab)) active @endif"
    id="tab-{{strtolower(str_replace(' ', '', $tab))}}"
    role="tabpanel"
    aria-labelledby="{{strtolower(str_replace(' ', '', $tab))}}-tab"
>
    <div class="card">
        <div class="card-body">
            @if(request('tab', 'base') === 'description')
                @include('backend.shared.errors')
            @endif
            <form method="post" id="descriptionForm" action="{{route('products.update.description', ['product' => $product->id])}}">
                @csrf
                @method('put')
                <div class="row">
                    @foreach($languages as $language)
                        <div class="mb-1 col-md-6">
                            <label class="form-label" for="name-{{$language->code}}">{{__('backend.enter_').__('backend.product_name_in')}} <span class="badge badge-light-danger">{{$language->native}}</span></label>
                            <input
                                type="text"
                                id="name-{{$language->code}}"
                                name="name[{{$language->code}}]"
                                class="form-control"
                                value="{{$product->getTranslation('name', $language->code)}}"
                                placeholder="{{__('backend.enter_').__('backend.product_name_in') . ' ' . $language->native}} "
                            />
                        </div>
                    @endforeach
                </div>
                <div class="row">
                    @foreach($languages as $index => $language)
                        <label class="form-label" for="description-{{$language->code}}">{{__('backend.enter_').__('backend.product_description_in')}} <span class="badge badge-light-danger">{{$language->native}}</span></label>
                        <div class="mb-1 col-md-12">
                            <div id="full-wrapper{{$index}}">
                                <div id="full-container{{$index}}" data-name="description[{{$language->code}}]">
                                    <div class="editor">
                                        {!! $product->getTranslation('description', $language->code) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="col-12 mt-50">
                        <button type="submit" class="btn btn-success me-1">{{__('backend.buttons.save')}}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
