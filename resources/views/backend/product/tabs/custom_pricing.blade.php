<div
    class="tab-pane @if(request('tab') === strtolower($tab)) active @endif"
    id="tab-{{strtolower(str_replace(' ', '', $tab))}}"
    role="tabpanel"
    aria-labelledby="{{strtolower(str_replace(' ', '', $tab))}}-tab"
>
    <div class="card">
        <div class="card-body">
            @if(request('tab', 'base') === 'custom_pricing')
                @include('backend.shared.errors')
            @endif
            <form method="post" id="descriptionForm" action="{{route('products.update.custom-price', ['product' => $product->id])}}">
                @csrf
                @method('put')
                <div class="row">
                    <div class="col-12 invoice-repeater">
                        <div data-repeater-list="prices">
                            @forelse($product->customPrices as $customPrice)
                            <div data-repeater-item>
                                <div class="row d-flex align-items-end">
                                    <div class="col-md-4 col-12">
                                        <div class="">
                                            <label class="form-label" for="itemquantity">
                                                <b>
                                                    <span class="badge badge-light-success">{{__('backend.gte')}}</span> {{__('backend.product_quantity')}}
                                                </b>
                                            </label>
                                            <input
                                                value="{{$customPrice->quantity}}"
                                                name="custom_quantity"
                                                type="number"
                                                class="form-control"
                                                id="itemquantity"
                                                aria-describedby="itemquantity"
                                                placeholder="1"
                                            />
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="">
                                            <label class="form-label" for="itemcost">
                                                <b>
                                                    {{__('backend.price_impact')}}
                                                </b>
                                            </label>
                                            <input
                                                value="{{$customPrice->impact}}"
                                                name="custom_impact"
                                                min="0"
                                                max="100"
                                                type="number"
                                                class="form-control"
                                                id="itemcost"
                                                aria-describedby="itemcost"
                                                placeholder="0-100%"
                                            />
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12 mb-50">
                                        <div class="">
                                            <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                                <i data-feather="x" class="me-25"></i>
                                                <span>{{__('backend.buttons.delete')}}</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                            </div>
                            @empty
                            <div data-repeater-item>
                                    <div class="row d-flex align-items-end">
                                        <div class="col-md-4 col-12">
                                            <div class="">
                                                <label class="form-label" for="itemquantity">
                                                    <b>
                                                        <span class="badge badge-light-success">{{__('backend.gte')}}</span> {{__('backend.product_quantity')}}
                                                    </b>
                                                </label>
                                                <input
                                                    value=""
                                                    name="custom_quantity"
                                                    type="number"
                                                    class="form-control"
                                                    id="itemquantity"
                                                    aria-describedby="itemquantity"
                                                    placeholder="1"
                                                />
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="">
                                                <label class="form-label" for="itemcost">
                                                    <b>
                                                        {{__('backend.price_impact')}}
                                                    </b>
                                                </label>
                                                <input
                                                    value=""
                                                    name="custom_impact"
                                                    min="0"
                                                    max="100"
                                                    type="number"
                                                    class="form-control"
                                                    id="itemcost"
                                                    aria-describedby="itemcost"
                                                    placeholder="0-100%"
                                                />
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12 mb-50">
                                            <div class="">
                                                <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                                    <i data-feather="x" class="me-25"></i>
                                                    <span>{{__('backend.buttons.delete')}}</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <hr />
                            </div>
                            @endforelse

                        </div>
                        <div class="row">
                            <div class="col-6">
                                <button class="btn btn-icon btn-primary" type="button" data-repeater-create>
                                    <i data-feather="plus" class="me-25"></i>
                                    <span>{{__('backend.add_new_price')}}</span>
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


