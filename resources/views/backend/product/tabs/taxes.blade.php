<div
    class="tab-pane @if(request('tab') === strtolower($tab)) active @endif"
    id="tab-{{strtolower(str_replace(' ', '', $tab))}}"
    role="tabpanel"
    aria-labelledby="{{strtolower(str_replace(' ', '', $tab))}}-tab"
>
    <div class="card">
        <div class="card-body">
            @if(request('tab', 'base') === 'taxes')
                @include('backend.shared.errors')
            @endif
            <div class="table-responsive">
                <form action="{{route('products.update.tax', ['product' => $product->id])}}" method="post">
                    @csrf
                    @method('put')
                    <div class="col-12">
                        <label class="form-label" for="pricing">{{__('backend.product_variant_pricing')}}</label>
                        <table class="table">
                            <thead>
                            <tr>
                                <th>{{__('backend.tables.country')}}</th>
                                <th>{{__('backend.tables.currency')}}</th>
                                <th>{{__('backend.tables.value')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($countries as $country)
                                @foreach($country->currencies as $currency)
                                    <tr>
                                        <th>{{$country->native}}</th>
                                        <th>{{$currency->currency}}</th>
                                        @php $founded = false; @endphp
                                        @foreach($product->taxes as $tax)
                                            @if($tax->country_id === $country->id && $tax->currency_id === $currency->id)
                                                <th>
                                                    <input type="number"  value="{{$tax->value}}" name="vat[{{$country->id}}][{{$currency->id}}]" min="0" class="form-control form-control-sm" placeholder="{{__('backend.product_tax_rate', ['currency' => $currency->currency])}}">
                                                </th>
                                                @php $founded = true; @endphp
                                                @break
                                            @endif
                                        @endforeach
                                        @if(!$founded)
                                            <th>
                                                <input type="number" name="vat[{{$country->id}}][{{$currency->id}}]" min="0" class="form-control form-control-sm" placeholder="{{__('backend.product_tax_rate', ['currency' => __('backend.undefined')])}}">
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



