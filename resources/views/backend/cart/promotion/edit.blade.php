@include('backend.cart.header')
<!-- BEGIN: Body-->
<body class="vertical-layout vertical-menu-modern  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="">

<!-- BEGIN: Header-->



@include('backend.cart.navbar')


@include('backend.shared.sidebar')

<!-- BEGIN: Content-->
<div class="app-content content ">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper container-xxl p-0">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-start mb-0">{{__('backend.pages.promotions')}}</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                <li class="breadcrumb-item"><a href="{{route('promotions.index')}}">{{__('backend.pages.promotions')}}</a></li>
                                <li class="breadcrumb-item active">{{__('backend.pages.edit_promotions')}}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                <div class="mb-1 breadcrumb-right">
                    <button class="btn btn-success" onclick="document.getElementById('myForm').submit()"><i data-feather="save"></i> {{__('backend.buttons.save')}}</button>
                </div>
            </div>
        </div>
        <div class="content-body"><section class="invoice-add-wrapper">
                <div class="row invoice-add">
                    @include('backend.shared.errors')

                    <!-- Invoice Add Left starts -->
                    <div class="col-xl-12  col-12">
                        <div class="card invoice-preview-card">
                            <form class="source-item" id="myForm" method="post" action="{{route('promotions.update', $cart->id)}}">
                                @csrf
                                @method('put')
                                <!-- Header starts -->
                                <div class="card-body ">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center  mb-1">
                                                <h4 class="invoice-title">{{__('backend.invoice_number')}}</h4>
                                                <div class="input-group input-group-merge invoice-edit-input-group">
                                                    <div class="input-group-text">
                                                        <i data-feather="hash"></i>
                                                    </div>
                                                    <input type="text" class="form-control invoice-edit-input"  placeholder="{{$cart->invoice_number}}" disabled readonly />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center justify-content-md-end mb-1">
                                                <h4 class="invoice-title">{{__('backend.expire_at')}}</h4>
                                                <div class="input-group input-group-merge invoice-edit-input-group">
                                                    <input type="text" name="expire_at" value="{{$cart->expireDate}}" class="form-control invoice-edit-input date-picker1" />
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <!-- Header ends -->

                                <hr class="invoice-spacing" />
                                <!-- Product Details starts -->
                                <div class="card-body invoice-padding invoice-product-details">

                                    <div data-repeater-list="products">
                                        @forelse($cart->items as $item)
                                            <div class="repeater-wrapper" id="cart-{{$item->id}}">
                                                <div class="row">
                                                    <div class="col-12 d-flex product-details-border position-relative pe-0">
                                                        <div class="row w-100 pe-lg-0 pe-1 py-2">
                                                            <div class="col-lg-3 col-12 mb-lg-0 mb-2 mt-lg-0 mt-2">
                                                                <p class="card-text col-title mb-md-50 mb-0">
                                                                    {{__('backend.item')}}
                                                                    <br>
                                                                    @if(is_null($item->product->parent_id))
                                                                        <span class="text-danger">
                                                                             {{ $item->product->valid() ? '' : '*'.__('backend.not_valid')}}
                                                                        </span>
                                                                    @else
                                                                        <span class="text-danger">
                                                                            {{ $item->product->parentProduct->valid() ? '' : '*'.__('backend.not_valid')}}
                                                                      </span>
                                                                    @endif
                                                                </p>
                                                                <input type="hidden" name="cart[]" value="{{$item->id}}">
                                                                <select class="form-select" disabled>
                                                                    @if(is_null($item->product->parent_id))
                                                                        <option value="{{$item->product->id}}" selected>{{$item->product->name}}</option>
                                                                        @else
                                                                        <option value="{{$item->product->parent_id}}" selected>{{$item->product->parentProduct->name}}</option>
                                                                    @endif
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-5 col-12 mb-lg-0 mb-2 mt-lg-0 mt-2">
                                                                <p class="card-text col-title mb-md-50 mb-0">{{__('backend.sub_item')}}</p>
                                                                <select class="form-select" disabled>
                                                                    @if(isset($item->product->parentProduct) && !$item->product->parentProduct->isSimple())
                                                                        <option value="{{$item->product->id}}" selected>
                                                                            @php $name = ''; @endphp
                                                                            @foreach($item->product->attributes as $attribute)
                                                                                @php $name.= $attribute->option->attribute->name . ' = ' . $attribute->option->name . ' /'; @endphp
                                                                            @endforeach
                                                                            {{trim($name, '/')}}
                                                                        </option>
                                                                    @elseif(isset($item->product->parentProduct) && $item->product->parentProduct->isSimple() && !empty($item->product->attributes))
                                                                        <option value="{{$item->product->id}}" selected>
                                                                            @php $name = ''; @endphp
                                                                            @foreach($item->product->attributes as $attribute)
                                                                                @php $name.= $attribute->option->attribute->name . ' = ' . $attribute->option->name . ' /'; @endphp
                                                                            @endforeach
                                                                            {{trim($name, '/')}}
                                                                        </option>
                                                                    @endif
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-2 col-12 my-lg-0 my-2">
                                                                <p class="card-text col-title mb-md-2 mb-0" >{{__('backend.qty')}}</p>
                                                                <input type="number" class="form-control" min="0" step="1"  disabled value="{{$item->quantity}}" />
                                                            </div>
                                                            <div class="col-lg-2 col-12 mt-lg-0 mt-2">
                                                                <p class="card-text col-title mb-md-50 mb-0">{{__('backend.prices')}}</p>
                                                                <p class="card-text mb-0">
                                                                    @if(isset($item->product->parentProduct) && $item->product->parentProduct->isSimple())
                                                                        @foreach($item->product->parentProduct->prices as $price)
                                                                            {{$price->price . ' ' . $price->currency->currency}} <br>
                                                                        @endforeach
                                                                    @else
                                                                        @foreach($item->product->prices as $price)
                                                                            {{$price->price . ' ' . $price->currency->currency}} <br>
                                                                        @endforeach
                                                                    @endif

                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="d-flex flex-column align-items-center justify-content-between border-start invoice-product-actions py-50 px-25">
                                                            <i data-feather="x" class="cursor-pointer font-medium-3" data-repeater-delete onclick="deleteItem('cart-{{$item->id}}')" ></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if($loop->last)
                                                <div class="repeater-wrapper" data-repeater-item>
                                                    <div class="row">
                                                        <div class="col-12 d-flex product-details-border position-relative pe-0">
                                                            <div class="row w-100 pe-lg-0 pe-1 py-2">
                                                                <div class="col-lg-3 col-12 mb-lg-0 mb-2 mt-lg-0 mt-2">
                                                                    <p class="card-text col-title mb-md-50 mb-0">{{__('backend.item')}}</p>
                                                                    <select class="form-select" name="base" onchange="products(event)">
                                                                        <option selected disabled>__</option>
                                                                        @foreach($products as $product)
                                                                            <option value="{{$product->id}}">{{$product->name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="col-lg-5 col-12 mb-lg-0 mb-2 mt-lg-0 mt-2">
                                                                    <p class="card-text col-title mb-md-50 mb-0">{{__('backend.sub_item')}}</p>
                                                                    <select class="form-select" name="sub" onchange="pricing(event)" > </select>
                                                                </div>
                                                                <div class="col-lg-2 col-12 my-lg-0 my-2">
                                                                    <p class="card-text col-title mb-md-2 mb-0" >{{__('backend.qty')}}</p>
                                                                    <input type="number" class="form-control" min="0" step="1" name="qty" value="1" />
                                                                </div>
                                                                <div class="col-lg-2 col-12 mt-lg-0 mt-2">
                                                                    <p class="card-text col-title mb-md-50 mb-0">{{__('backend.prices')}}</p>
                                                                    <p class="card-text mb-0 put-prices-here">-</p>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="d-flex flex-column align-items-center justify-content-between border-start invoice-product-actions py-50 px-25">
                                                                <i data-feather="x" class="cursor-pointer font-medium-3" data-repeater-delete></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                       @empty
                                            <div class="repeater-wrapper" data-repeater-item>
                                                <div class="row">
                                                    <div class="col-12 d-flex product-details-border position-relative pe-0">
                                                        <div class="row w-100 pe-lg-0 pe-1 py-2">
                                                            <div class="col-lg-3 col-12 mb-lg-0 mb-2 mt-lg-0 mt-2">
                                                                <p class="card-text col-title mb-md-50 mb-0">{{__('backend.item')}}</p>
                                                                <select class="form-select" name="base" onchange="products(event)">
                                                                    <option selected disabled>__</option>
                                                                    @foreach($products as $product)
                                                                        <option value="{{$product->id}}">{{$product->name}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-5 col-12 mb-lg-0 mb-2 mt-lg-0 mt-2">
                                                                <p class="card-text col-title mb-md-50 mb-0">{{__('backend.sub_item')}}</p>
                                                                <select class="form-select" name="sub" onchange="pricing(event)" > </select>
                                                            </div>
                                                            <div class="col-lg-2 col-12 my-lg-0 my-2">
                                                                <p class="card-text col-title mb-md-2 mb-0" >{{__('backend.qty')}}</p>
                                                                <input type="number" class="form-control" min="0" step="1" name="qty" value="1" />
                                                            </div>
                                                            <div class="col-lg-2 col-12 mt-lg-0 mt-2">
                                                                <p class="card-text col-title mb-md-50 mb-0">{{__('backend.prices')}}</p>
                                                                <p class="card-text mb-0 put-prices-here">-</p>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="d-flex flex-column align-items-center justify-content-between border-start invoice-product-actions py-50 px-25">
                                                            <i data-feather="x" class="cursor-pointer font-medium-3" data-repeater-delete></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-12 px-0">
                                            <button type="button"  class="btn btn-primary btn-sm btn-add-new" data-repeater-create>
                                                <i data-feather="plus" class="me-25"></i>
                                                <span class="align-middle">{{__('backend.buttons.add_new_one')}}</span>
                                            </button>
                                        </div>
                                    </div>

                                </div>
                                <!-- Product Details ends -->

                                <hr class="invoice-spacing mt-0" />

                                <div class="card-body invoice-padding">
                                    <div class="row invoice-sales-total-wrapper">
                                        <table class="table">
                                            <thead>
                                            <tr>
                                                <td>{{__('backend.tables.currency')}}</td>
                                                <td>{{__('backend.tables.discount')}}</td>
                                                <td>{{__('backend.tables.discount_type')}}</td>
                                                <td>{{__('backend.tables.tax')}}</td>
                                                <td>{{__('backend.tables.tax_type')}}</td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($currencies as $currency)
                                                <tr>
                                                    <td>{{$currency->currency}}</td>
                                                    <td><input type="number" min="0" step="0.5" name="discount[{{$currency->id}}]" value="{{$cart->discountAmount($currency->id) ?? ''}}" class="form-control form-control-sm" placeholder="{{__('backend.discount_value_by_currency')}}"></td>
                                                    <td>
                                                        <select name="discount_type[{{$currency->id}}]" class="form-select">
                                                            <option @if(old('discount_type', $cart->discountType($currency->id)) === 'fixed_amount') selected @endif value="fixed_amount">Fixed Amount</option>
                                                            <option @if(old('discount_type', $cart->discountType($currency->id)) === 'percentage') selected @endif value="percentage">Percentage</option>
                                                        </select>
                                                    </td>
                                                    <td><input type="number" min="0" step="0.5" name="tax[{{$currency->id}}]" value="{{$cart->taxAmount($currency->id) ?? ''}}" class="form-control form-control-sm" placeholder="{{__('backend.tax_value_by_currency')}}"></td>
                                                    <td>
                                                        <select name="tax_type[{{$currency->id}}]" class="form-select">
                                                            <option @if(old('tax_type', $cart->taxType($currency->id)) === 'fixed_amount') selected @endif value="fixed_amount">Fixed Amount</option>
                                                            <option @if(old('tax_type', $cart->taxType($currency->id)) === 'percentage') selected @endif value="percentage">Percentage</option>
                                                        </select>
                                                    </td>
                                                </tr>

                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <hr class="invoice-spacing mt-0" />

                                <div class="card-body invoice-padding py-0">
                                    <!-- Invoice Note starts -->
                                    <div class="row">
                                        @foreach($languages as $language)
                                            <div class="col-12">
                                                <div class="mb-2">
                                                    <label for="note" class="form-label fw-bold">{{__('backend.notes.notes')}} <span class="badge badge-light-danger">{{$language->native}}</span></label>
                                                    <textarea class="form-control" name="note[{{$language->code}}]" rows="2" id="note">{{$cart->getTranslation('note', $language->code) ?? ''}}</textarea>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <!-- Invoice Note ends -->
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- Invoice Add Left ends -->
                </div>
            </section>

        </div>
    </div>
</div>
<!-- END: Content-->

</div>
<div class="sidenav-overlay"></div>
<div class="drag-target"></div>

<!-- BEGIN: Footer-->
<footer class="footer footer-static footer-light">
    @include('backend.shared.author')</footer>
<button class="btn btn-primary btn-icon scroll-top" type="button"><i data-feather="arrow-up"></i></button>
<!-- END: Footer-->

<!-- BEGIN: Vendor JS-->
<script src="{{backend_assets('vendors/js/vendors.min.js')}}"></script>
<!-- BEGIN Vendor JS-->

<!-- BEGIN: Page Vendor JS-->
<script src="{{backend_assets('vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
<script src="{{backend_assets('vendors/js/forms/select/select2.full.min.js')}}"></script>
<script src="{{backend_assets('vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
<!-- END: Page Vendor JS-->

<!-- BEGIN: Theme JS-->
<script src="{{backend_assets('js/core/app-menu.min.js')}}"></script>
<script src="{{backend_assets('js/core/app.min.js')}}"></script>
<script src="{{backend_assets('js/scripts/customizer.min.js')}}"></script>
<!-- END: Theme JS-->

<!-- BEGIN: Page JS-->
<script src="{{backend_assets('js/scripts/pages/app-invoice.min.js')}}"></script>
<script src="{{backend_assets('js/scripts.js')}}"></script>
<!-- END: Page JS-->

<script>
    $(window).on('load',  function(){
        if (feather) {
            feather.replace({ width: 14, height: 14 });
        }
    })

    var datepicker1 = $('.date-picker1');
    if (datepicker1.length) {
        console.log(datepicker1)
        datepicker1.each(function () {
            $(this).flatpickr({
                defaultDate: @json($cart->expireDate)
            });
        });
    }


    function pricing(event) {
        let priceHtml = $(event.target).parent().next().next().find('.put-prices-here')
        let data = {
            productId: event.target.value
        }

        if($(event.target).attr('has_multi_prices') === 'true'){
            priceHtml.html('')
            callApi('post', '{{route('product.items.prices')}}', data).then(function (response){
                let priceContent = ''
                response.prices.forEach(function (item){
                    priceContent+=item.price + ' ' + item.currency.currency + '<br>'
                })
                priceHtml.html(priceContent)
            }).catch(function (err){
                alert(err)
            });
        }

    }
    function products(event) {
        let sub = $(event.target).parent().next().find('select');
        let priceHtml = sub.parent().next().next().find('.put-prices-here');
        let data = {
            productId: event.target.value
        }
        let locale = $("html").attr("lang");
        sub.html('')
        priceHtml.html('')
        callApi('post', '{{route('product.items')}}', data).then(function (response){
            sub.attr('has_multi_prices', !response.is_simple)
            sub.attr('disabled', response.items.length === 0)
            sub.append('<option>--</option>')

            response.items.forEach(function (item){
                let name = '';/* 'SKU: ' + item.sku*/
                item.attributes.forEach(function (attribute){
                    name += `/ ${attribute.option.attribute.name[locale]}: ${attribute.option.name[locale]}`;

                    // name+=
                    //     (attribute.option.attribute.name[locale] ? attribute.option.attribute.name[locale] : attribute.option.attribute.name['en'])
                    //     + '=' +
                    //     ( attribute.option.name[locale] ?  attribute.option.name[locale] : attribute.option.name['en'])
                    //     + '/'
                })
                let newOption = `<option value="${item.id}">${name.substring(1)}</option>`;
                sub.append(newOption);
            });

            if (response.is_simple){
                let priceContent = ''
                response.prices.forEach(function (item){
                    priceContent+=item.price + ' ' + item.currency.currency + '<br>'
                })
                priceHtml.html(priceContent)
            }
        }).catch(function (err){
            alert(err)
        });
    }

    function deleteItem(id){
        $(`#${id}`).remove()
    }

    $(document).on('click', '[data-repeater-delete]', function() {
        $(this).parent().parent().parent().parent().remove();
    });


</script>
</body>
<!-- END: Body-->
</html>
