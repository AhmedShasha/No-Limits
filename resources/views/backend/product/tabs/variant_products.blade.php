<div
    class="tab-pane @if(request('tab') === strtolower($tab)) active @endif"
    id="tab-{{strtolower(str_replace(' ', '', $tab))}}"
    role="tabpanel"
    aria-labelledby="{{strtolower(str_replace(' ', '', $tab))}}-tab"
>
    <div class="card">
        <div class="card-body">
            @if(request('tab', 'base') === 'variant_products')
                @include('backend.shared.errors')
            @endif
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                        <th scope="col" class="text-nowrap">{{__('backend.tables.sku')}}</th>
                    {{--  <th scope="col" class="text-nowrap">{{__('backend.tables.quantity')}}</th>--}}
                        @if($product->hasMultiplePricing())
                            <th scope="col" class="text-nowrap">{{__('backend.tables.prices')}}</th>
                        @endif
                        <th scope="col" class="text-nowrap">{{__('backend.tables.attributes')}}</th>
                        <th scope="col" class="text-nowrap">{{__('backend.tables.action')}}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($product->childs as $child)
                        <tr>
                            <td class="text-nowrap">{{$child->id}}</td>
                            <td class="text-nowrap">{{$child->sku}}</td>
                            {{-- <td class="text-nowrap">{{$child->quantity}}</td>--}}
                            @if($product->hasMultiplePricing())
                                <td class="text-nowrap">

                            @foreach($countries as $country)
                                @foreach($country->currencies as $currency)
                                    <b>{{$currency->currency . '-' . $country->native}}</b>
                                    @php $founded = false; @endphp
                                    <span class="badge badge-light-primary mb-1">
                                    @foreach($child->prices as $price)
                                        @if($price->country_id === $country->id && $price->currency_id === $currency->id)
                                           {{$price->price}}
                                        @php $founded = true; @endphp
                                        @break
                                        @endif
                                    @endforeach
                                        @if(!$founded)
                                            {{__('backend.undefined')}}
                                        @endif
                                    </span>
                                     <br>
                                @endforeach
                            @endforeach

                            </td>
                            @endif
                            <td class="text-nowrap">
                                @foreach($child->attributes as $attributeOption)
                                    <b>{{$attributeOption->option->attribute->name}}</b> <span class="badge badge-light-primary mb-1">{{$attributeOption->option->name}}</span>
                                    <br>
                                @endforeach
                            </td>
                            <td>
                                <button data-bs-target="#updateVariantModal{{$child->id}}" data-bs-toggle="modal" class="btn btn-sm btn-success"><i data-feather="edit"></i> {{__('backend.buttons.edit')}}</button>
                                <button onclick="deleteModel('{{route('products.delete.variant', $child->id)}}', true)" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.delete')}}</button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                @foreach($product->childs as $child)
                    <div class="modal fade" id="updateVariantModal{{$child->id}}" tabindex="-1" aria-labelledby="updateVariantTitle{{$child->id}}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header bg-transparent">
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body pb-5 px-sm-4 mx-50">
                                    <h3 class="address-subtitle  mb-2 pb-75">
                                        <i data-feather='wind'></i>
                                        {{__('backend.buttons.update_product_variant')}}
                                    </h3>

                                    <form  class="row gy-1 gx-2" action="{{route('products.update.variant', ['product' => $child->id])}}" method="post">
                                        @csrf
                                        @method('put')
                                       {{-- <div class="col-12 col-md-12">
                                            <label class="form-label" for="quantity">{{__('backend.product_quantity')}}</label>
                                            <input
                                                type="number"
                                                min="0"
                                                id="quantity"
                                                name="quantity"
                                                value="{{$child->quantity}}"
                                                class="form-control"
                                                placeholder="{{__('backend.enter_') . __('backend.product_quantity')}}"
                                            />
                                        </div>--}}

                                        <div class="col-12">
                                            <label class="form-label" for="variants">{{__('backend.product_variant_attributes')}}</label>
                                            <table class="table">
                                                <thead>
                                                <tr>
                                                    <th>{{__('backend.tables.attribute')}}</th>
                                                    <th>{{__('backend.tables.value')}}</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($product->variants as $attribute)
                                                    <tr>
                                                        <th>{{$attribute->name}}</th>
                                                        <th>
                                                            <select name="variants[{{$attribute->id}}]" id="attribute{{$attribute->id}}" class="form-select attrib ">
                                                               @php $continue = false; $is_captured = false; @endphp
                                                                @foreach($attribute->options as $option)
                                                                   @if(!$is_captured)
                                                                        @foreach($child->attributes as $item)
                                                                            @if($item->option->attribute->id === $attribute->id && $option->id === $item->attribute_option_id)
                                                                                <option value="{{$option->id}}"  selected>{{$option->name}}</option>
                                                                                @php $continue = true; $is_captured = true; @endphp
                                                                                @break
                                                                            @endif
                                                                        @endforeach
                                                                   @endif
                                                                @if($continue)
                                                                    @php $continue = false; @endphp
                                                                    @continue
                                                                @else
                                                                    <option value="{{$option->id}}" >{{$option->name}}</option>
                                                                @endif
                                                                @endforeach
                                                            </select>
                                                        </th>
                                                    </tr>
                                                @endforeach

                                                </tbody>
                                            </table>
                                        </div>

                                        @if($product->hasMultiplePricing())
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
                                                                @foreach($child->prices as $price)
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
                                        @endif

                                        <div class="col-12 text-center">
                                            <button type="submit" class="btn btn-success me-1 mt-2">{{__('backend.buttons.edit')}}</button>
                                            <button type="reset" class="btn btn-outline-secondary mt-2" data-bs-dismiss="modal" aria-label="Close">
                                                {{__('backend.buttons.cancel')}}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>


        </div>
    </div>
</div>
<div class="modal fade" id="addNewVariantModal" tabindex="-1" aria-labelledby="addNewVariantTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-transparent">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-5 px-sm-4 mx-50">
                <h3 class="address-subtitle  mb-2 pb-75">
                    <i data-feather='wind'></i>
                    {{__('backend.buttons.add_new_product_variant')}}
                </h3>

                <form  class="row gy-1 gx-2" action="{{route('products.store.variant', ['product' => $product->id])}}" method="post">
                    @csrf
                    {{--<div class="col-12 col-md-12">
                        <label class="form-label" for="quantity">{{__('backend.product_quantity')}}</label>
                        <input
                            type="number"
                            min="0"
                            id="quantity"
                            name="quantity"
                            value="{{old('quantity')}}"
                            class="form-control"
                            placeholder="{{__('backend.enter_') . __('backend.product_quantity')}}"
                        />
                    </div>--}}
                    <div class="col-12">
                        <label class="form-label" for="variants">{{__('backend.product_variant_attributes')}}</label>
                        <table class="table">
                            <thead>
                            <tr>
                                <th>{{__('backend.tables.attribute')}}</th>
                                <th>{{__('backend.tables.value')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($product->variants as $attribute)
                                <tr>
                                    <th>{{$attribute->name}}</th>
                                    <th>
                                        <select name="variants[{{$attribute->id}}]" id="attribute{{$attribute->id}}" class="form-select attrib ">
                                            @foreach($attribute->options as $option)

                                                <option value="{{$option->id}}" @if(@old('variants', [])[$attribute->id] == $option->id) selected @endif>
                                                    {{$option->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </th>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                    @if($product->hasMultiplePricing())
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
                                            <th>
                                                <input type="number"  value="{{old('price', [])[$country->id][$currency->id] ?? ''}}" name="price[{{$country->id}}][{{$currency->id}}]" min="0" class="form-control form-control-sm" placeholder="{{__('backend.enter_product_price_in', ['currency' => $currency->currency])}}">
                                            </th>
                                        </tr>
                                    @endforeach
                                @endforeach

                                </tbody>
                            </table>
                        </div>
                    @endif

                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary me-1 mt-2">{{__('backend.buttons.save')}}</button>
                        <button type="reset" class="btn btn-outline-secondary mt-2" data-bs-dismiss="modal" aria-label="Close">
                            {{__('backend.buttons.cancel')}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


