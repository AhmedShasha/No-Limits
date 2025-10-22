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
                        <h2 class="content-header-title float-start mb-0">{{__('backend.pages.cart_invoices')}}</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                <li class="breadcrumb-item"><a href="{{route('carts.index')}}">{{__('backend.pages.cart_invoices')}}</a></li>
                                <li class="breadcrumb-item active">{{__('backend.pages.edit_cart_invoice')}}</li>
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
                                                    <input type="text" class="form-control invoice-edit-input" placeholder="{{$cart->invoice_number}}" disabled readonly />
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
                                            <div class="repeater-wrapper" data-repeater-item>
                                                <div class="row">
                                                    <div class="col-12 d-flex product-details-border position-relative pe-0">
                                                        <div class="row w-100 pe-lg-0 pe-1 py-2">
                                                            <div class="col-lg-8 col-12 mb-lg-0 mb-2 mt-lg-0 mt-2">
                                                                <p class="card-text col-title mb-md-50 mb-0">
                                                                    {{__('backend.item')}}
                                                                    <br>
                                                                    @if(!$item->product?->valid())
                                                                        <span class="text-danger">
                                                                            {{$item->product()->withTrashed()->where('id', $item->product_id)->first()->code}} {{'*'.__('backend.not_valid')}}
                                                                        </span>
                                                                    @endif
                                                                </p>
                                                                <select class="form-select" name="base" disabled  >
                                                                    <option selected disabled>__</option>
                                                                    @foreach($products as $product)
                                                                        <option value="{{$product->id}}" @if($item->product_id == $product->id) selected @endif>{{$product->name}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="col-lg-2 col-12 my-lg-0 my-2">
                                                                <p class="card-text col-title mb-md-2 mb-0" >{{__('backend.qty')}}</p>
                                                                <input type="number" readonly disabled class="form-control" min="0" step="1" name="qty" value="{{$item->quantity}}" />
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

                                <div class="card-body invoice-padding py-0">
                                    <!-- Invoice Note starts -->
                                    <div class="row">
                                        @foreach($languages as $language)
                                            <div class="col-12">
                                                <div class="mb-2">
                                                    <label for="note" class="form-label fw-bold">{{__('backend.notes.notes')}} <span class="badge badge-light-danger">{{$language->native}}</span></label>
                                                    <textarea class="form-control" disabled readonly  name="note[{{$language->code}}]" rows="2" id="note">{{$cart->getTranslation('note', $language->code) ?? ''}}</textarea>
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

<!-- BEGIN: Page JS-->
<script src="{{backend_assets('js/scripts/pages/app-invoice.min.js')}}"></script>
<script src="{{backend_assets('vendors/js/extensions/toastr.min.js')}}"></script>
<script type="text/javascript" src="{{url('assets/toast/toasty.min.js')}}"></script>
<script src="{{backend_assets('js/scripts.js')}}"></script>
<script src="{{backend_assets('js/scripts/extensions/ext-component-toastr.min.js')}}"></script>
<!-- END: Page JS-->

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
