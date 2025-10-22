<div
    class="tab-pane @if(request('tab') === strtolower($tab)) active @endif"
    id="tab-{{strtolower(str_replace(' ', '', $tab))}}"
    role="tabpanel"
    aria-labelledby="{{strtolower(str_replace(' ', '', $tab))}}-tab"
>
    <div class="card">
        <div class="card-body">
            @if(request('tab', 'base') === 'comparison_table')
                @include('backend.shared.errors')
            @endif
            <form method="post" id="descriptionForm" action="{{route('products.update.comparison-table', ['product' => $product->id])}}">
                @csrf
                @method('put')
                <div class="row">
                    <div class="col-12 invoice-repeater">

                        <div data-repeater-list="comparisons">
                            <div data-repeater-item style="display: none">
                                @foreach($languages as $language)
                                    <div class="row d-flex align-items-end">
                                        <div class="col-md-4 col-12 mb-2">
                                            <div class="">
                                                <label class="form-label" for="key_{{$language->code}}">
                                                    <b>
                                                        {{__('backend.product_keyword')}} <span class="badge badge-light-danger">{{$language->native}}</span>
                                                    </b>
                                                </label>
                                                <input
                                                    value=""
                                                    name="key-{{$language->code}}"
                                                    type="text"
                                                    class="form-control"
                                                    id="key_{{$language->code}}"
                                                />
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12 mb-2">
                                            <div class="">
                                                <label class="form-label" for="value_{{$language->code}}">
                                                    <b>
                                                        {{__('backend.product_keyword_value')}} <span class="badge badge-light-danger">{{$language->native}}</span>
                                                    </b>
                                                </label>
                                                <input
                                                    value=""
                                                    name="value-{{$language->code}}"
                                                    type="text"
                                                    class="form-control"
                                                    id="value_{{$language->code}}"
                                                />
                                            </div>
                                        </div>
                                        @if($loop->last)
                                            <div class="col-md-2 col-12 mb-2">
                                                <div class="">
                                                    <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                                        <i data-feather="x" class="me-25"></i>
                                                        <span>{{__('backend.buttons.delete')}}</span>
                                                    </button>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                                <hr />
                            </div>
                            @php $lo = null; @endphp
                            @forelse($product->comparisonTable as $comparisonItem)

                                <div data-repeater-item>
                                    <div class="row d-flex align-items-end">
                                            <div class="col-md-4 col-12 mb-2">
                                                <div class="">
                                                    <label class="form-label" for="key_{{$comparisonItem->locale}}">
                                                        <b>
                                                            {{__('backend.product_keyword')}} <span class="badge badge-light-danger">{{$languagesArray[$comparisonItem->locale]}}</span>
                                                        </b>
                                                    </label>
                                                    <input
                                                        value="{{$comparisonItem->key}}"
                                                        name="key-{{$comparisonItem->locale}}"
                                                        type="text"
                                                        class="form-control"
                                                        id="key_{{$comparisonItem->locale}}"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12 mb-2">
                                                <div class="">
                                                    <label class="form-label" for="value_{{$comparisonItem->locale}}">
                                                        <b>
                                                            {{__('backend.product_keyword_value')}} <span class="badge badge-light-danger">{{$languagesArray[$comparisonItem->locale]}}</span>
                                                        </b>
                                                    </label>
                                                    <input
                                                        value="{{$comparisonItem->value}}"
                                                        name="value-{{$comparisonItem->locale}}"
                                                        type="text"
                                                        class="form-control"
                                                        id="value_{{$comparisonItem->locale}}"
                                                    />
                                                </div>
                                            </div>
                                                <div class="col-md-2 col-12 mb-2">
                                                    <div class="">
                                                        <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                                            <i data-feather="x" class="me-25"></i>
                                                            <span>{{__('backend.buttons.delete')}}</span>
                                                        </button>
                                                    </div>
                                                </div>
                                        </div>
                                    @if($lo != $comparisonItem->locale)
                                        <hr />
                                    @endif
                                </div>
                                @php $lo = $comparisonItem->locale; @endphp
                            @empty
                                <div data-repeater-item>
                                 @foreach($languages as $language)
                                        <div class="row d-flex align-items-end">
                                            <div class="col-md-4 col-12 mb-2">
                                                <div class="">
                                                    <label class="form-label" for="key_{{$language->code}}">
                                                        <b>
                                                            {{__('backend.product_keyword')}} <span class="badge badge-light-danger">{{$language->native}}</span>
                                                        </b>
                                                    </label>
                                                    <input
                                                        value=""
                                                        name="key-{{$language->code}}"
                                                        type="text"
                                                        class="form-control"
                                                        id="key_{{$language->code}}"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12 mb-2">
                                                <div class="">
                                                    <label class="form-label" for="value_{{$language->code}}">
                                                        <b>
                                                            {{__('backend.product_keyword_value')}} <span class="badge badge-light-danger">{{$language->native}}</span>
                                                        </b>
                                                    </label>
                                                    <input
                                                        value=""
                                                        name="value-{{$language->code}}"
                                                        type="text"
                                                        class="form-control"
                                                        id="value_{{$language->code}}"
                                                    />
                                                </div>
                                            </div>
                                            @if($loop->last)
                                                <div class="col-md-2 col-12 mb-2">
                                                    <div class="">
                                                        <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                                            <i data-feather="x" class="me-25"></i>
                                                            <span>{{__('backend.buttons.delete')}}</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach

                                     <hr />
                                </div>
                            @endforelse
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <button class="btn btn-icon btn-primary" type="button" data-repeater-create>
                                    <i data-feather="plus" class="me-25"></i>
                                    <span>{{__('backend.add_new_product_keyword')}}</span>
                                </button>
                                <button type="submit" class="btn btn-success me-1">{{__('backend.buttons.save')}}</button>

                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>


