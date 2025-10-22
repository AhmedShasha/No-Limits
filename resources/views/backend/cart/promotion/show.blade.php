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
                                <li class="breadcrumb-item active">{{__('backend.pages.show_promotions')}}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                <div class="mb-1 breadcrumb-right">
                    <button class="btn btn-outline-info" onclick="copyLink('{{route('offers', $cart->invoice_number)}}')"><i data-feather="external-link"></i> {{__('backend.buttons.copy')}}</button>
                </div>
            </div>
        </div>
        <div class="content-body"><section class="invoice-add-wrapper">
                <div class="row invoice-add">
                    @include('backend.shared.errors')

                    <!-- Invoice Add Left starts -->
                    <div class="col-xl-12  col-12">
                        <div class="card invoice-preview-card">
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
                                                <input type="text" name="expire_at" value="{{$cart->expireDate}}" disabled readonly class="form-control invoice-edit-input " />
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
                                                            @if(is_null($item->product) || is_null($item->product?->parent_id))
                                                                <span class="text-danger">
                                                                             {{ $item->product?->valid() ? '' : '*'.__('backend.not_valid')}}
                                                                        </span>
                                                            @else
                                                                <span class="text-danger">
                                                                        {{ $item->product->parentProduct->valid() ? '' : '*'.__('backend.not_valid')}}
                                                                </span>
                                                            @endif
                                                            </p>

                                                            <input type="hidden" name="cart[]" value="{{$item->id}}">
                                                            <select class="form-select" disabled>
                                                                @if(is_null($item->product?->parent_id))
                                                                    <option value="{{$item->product?->id}}" selected>{{$item->product?->name}}</option>
                                                                @else
                                                                    <option value="{{$item->product?->parent_id}}" selected>{{$item->product->parentProduct->name}}</option>
                                                                @endif
                                                            </select>
                                                        </div>
                                                        <div class="col-lg-5 col-12 mb-lg-0 mb-2 mt-lg-0 mt-2">
                                                            <p class="card-text col-title mb-md-50 mb-0">{{__('backend.sub_item')}}</p>
                                                            <select class="form-select"   disabled>
                                                                @if(isset($item->product?->parentProduct) && !$item->product?->parentProduct->isSimple())
                                                                    <option value="{{$item->product?->id}}" selected>
                                                                        @php $name = ''; @endphp
                                                                        @foreach($item->product?->attributes as $attribute)
                                                                            @php $name.= $attribute->option->attribute->name . '=' . $attribute->option->name . '/'; @endphp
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
                                                                @foreach($item->product?->prices ?? [] as $price)
                                                                    {{$price->price . ' ' . $price->currency->currency}} <br>
                                                                @endforeach
                                                            </p>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                    @endforelse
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
                                                <td><input disabled type="number" min="0" step="0.5" name="discount[{{$currency->id}}]" value="{{$cart->discountAmount($currency->id) ?? ''}}" class="form-control form-control-sm" placeholder="{{__('backend.discount_value_by_currency')}}"></td>
                                                <td>
                                                    <select disabled name="discount_type[{{$currency->id}}]" class="form-select">
                                                        <option @if(old('discount_type', $cart->discountType($currency->id)) === 'fixed_amount') selected @endif value="fixed_amount">Fixed Amount</option>
                                                        <option @if(old('discount_type', $cart->discountType($currency->id)) === 'percentage') selected @endif value="percentage">Percentage</option>
                                                    </select>
                                                </td>
                                                <td><input disabled type="number" min="0" step="0.5" name="tax[{{$currency->id}}]" value="{{$cart->taxAmount($currency->id) ?? ''}}" class="form-control form-control-sm" placeholder="{{__('backend.tax_value_by_currency')}}"></td>
                                                <td>
                                                    <select disabled name="tax_type[{{$currency->id}}]" class="form-select">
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
                                                <textarea class="form-control" disabled readonly rows="2" id="note">{{$cart->getTranslation('note', $language->code) ?? ''}}</textarea>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <!-- Invoice Note ends -->
                            </div>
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
<script src="{{backend_assets('vendors/js/extensions/toastr.min.js')}}"></script>
<script type="text/javascript" src="{{url('assets/toast/toasty.min.js')}}"></script>
<script src="{{backend_assets('js/scripts.js')}}"></script>
<script src="{{backend_assets('js/scripts/extensions/ext-component-toastr.min.js')}}"></script>


<script>
    $(window).on('load',  function(){
        if (feather) {
            feather.replace({ width: 14, height: 14 });
        }
    })

    function copyLink(link)
    {
        navigator.clipboard.writeText(link)
            .then(() => {
                success('Link Copied Successfully!')
            })
            .catch((err) => {
                success('Failed To Copy The Link!')
            });
    }

</script>
</body>
<!-- END: Body-->
</html>
