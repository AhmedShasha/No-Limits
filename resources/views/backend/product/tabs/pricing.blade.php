<div
    class="tab-pane @if(request('tab') === strtolower($tab)) active @endif"
    id="tab-{{strtolower(str_replace(' ', '', $tab))}}"
    role="tabpanel"
    aria-labelledby="{{strtolower(str_replace(' ', '', $tab))}}-tab"
>
    <div class="card">
        <div class="card-body">
            @if(request('tab', 'base') === 'pricing')
                @include('backend.shared.errors')
            @endif
            <div class="table-responsive">
                <form action="{{route('products.update.price', ['product' => $product->id])}}" method="post">
                    @csrf
                    @method('put')
                    <div class="col-12">
                        <label class="form-label" for="pricing">{{__('backend.product_variant_pricing')}}</label>
                        <table class="table">
                            <thead>
                            <tr>
                                <th>{{__('backend.tables.country')}}</th>
                                <th>{{__('backend.tables.currency')}}</th>
                                <th>{{__('backend.tables.price')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($countries as $country)
                                @foreach($country->currencies as $currency)
                                    <tr>
                                        <th>{{$country->native}}</th>
                                        <th>{{$currency->currency}}</th>
                                        @php $founded = false; @endphp
                                        @foreach($product->prices as $price)
                                            @if($price->country_id === $country->id && $price->currency_id === $currency->id)
                                                <th>
                                                    <input type="number"  value="{{$price->price}}" name="price[{{$country->id}}][{{$currency->id}}]" min="0" class="form-control form-control-sm" placeholder="{{__('backend.enter_product_price_in', ['currency' => $currency->currency])}}">
                                                </th>
                                                @php $founded = true; @endphp
                                                @break
                                            @endif
                                        @endforeach
                                        @if(!$founded)
                                            <th>
                                                <input type="number" name="price[{{$country->id}}][{{$currency->id}}]" min="0" class="form-control form-control-sm" placeholder="{{__('backend.enter_product_price_in', ['currency' => __('backend.undefined')])}}">
                                            </th>
                                        @endif
                                    </tr>
                                @endforeach
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="col-12 mt-2">
                        <button type="submit" class="btn btn-success me-1">{{__('backend.buttons.save')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


