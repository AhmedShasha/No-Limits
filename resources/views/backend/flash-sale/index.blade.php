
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
                        <h2 class="content-header-title float-start mb-0">{{__('backend.pages.flash_sales')}}</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                <li class="breadcrumb-item"><a href="{{route('flash-sale.index')}}">{{__('backend.pages.flash_sales')}}</a></li>
                                <li class="breadcrumb-item active">{{__('backend.pages.edit_flash_sales')}}</li>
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
                            <form class="source-item" id="myForm" method="post" action="{{route('flash-sale.update', $flashSale?->id ?? 1)}}">
                                @csrf
                                @method('put')
                                <!-- Header starts -->
                                <div class="card-body ">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="d-flex align-items-center  mb-1">
                                                <h4 class="invoice-title">{{__('backend.start_date')}}</h4>
                                                <div class="input-group input-group-merge">
                                                    <div class="input-group-text">
                                                        <i data-feather='clipboard'></i>
                                                    </div>
                                                    <input type="date" value="{{old('start', $flashSale?->start)}}" name="start" min="{{date('Y-m-d')}}" class="form-control " placeholder="{{$flashSale?->start}}" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="d-flex align-items-center  mb-1">
                                                <h4 class="invoice-title">{{__('backend.end_date')}}</h4>
                                                <div class="input-group input-group-merge">
                                                    <div class="input-group-text">
                                                        <i data-feather='clipboard'></i>
                                                    </div>
                                                    <input type="date" value="{{old('end', $flashSale?->end)}}" name="end" min="{{date('Y-m-d')}}" class="form-control " placeholder="{{$flashSale?->end}}" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="d-flex align-items-center  mb-1">
                                                <h4 class="invoice-title">{{__('backend.discount_amount')}}</h4>
                                                <div class="input-group input-group-merge">
                                                    <div class="input-group-text">
                                                        <i data-feather='percent'></i>
                                                    </div>
                                                    <input type="number" value="{{old('discount_amount', $flashSale?->discount_amount)}}" name="discount_amount" min="1" max="100" class="form-control " placeholder="{{$flashSale?->discount_amount}}" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1 mt-2">
                                            <div class="form-check form-check-success form-switch">
                                                <input type="checkbox" class="form-check-input" name="is_active"  @if(old('is_active', $flashSale?->is_active ?? false)) checked @endif  id="status">
                                                <label class="form-check-label" for="status">{{__('backend.status')}}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Header ends -->

                                <hr class="invoice-spacing" />
                                <!-- Product Details starts -->
                                <div class="card-body invoice-padding invoice-product-details">

                                    <div data-repeater-list="products">
                                        @forelse($flashSaleProducts ?? [] as $item)

                                            <div class="repeater-wrapper" data-repeater-item>
                                                <div class="row">
                                                    <div class="col-12 d-flex product-details-border position-relative pe-0">
                                                        <div class="row w-100 pe-lg-0 pe-1 py-2">
                                                            <div class="col-lg-12 col-12 mb-lg-0 mb-2 mt-lg-0 mt-2">
                                                                <select class="form-select" name="base" >
                                                                    <option selected disabled>__</option>
                                                                    @foreach($products ?? [] as $product)
                                                                        <option value="{{$product->id}}" @if($item->id == $product->id) selected @endif>{{$product->name}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                        </div>
                                                        <div
                                                            class="d-flex flex-column align-items-center justify-content-between border-start invoice-product-actions py-50 px-25">
                                                            <i data-feather="x" class="cursor-pointer font-medium-3" data-repeater-delete></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="repeater-wrapper" data-repeater-item>
                                                <div class="row">
                                                    <div class="col-12 d-flex product-details-border position-relative pe-0">
                                                        <div class="row w-100 pe-lg-0 pe-1 py-2">
                                                            <div class="col-lg-12 col-12 mb-lg-0 mb-2 mt-lg-0 mt-2">
                                                                <p class="card-text col-title mb-md-50 mb-0">{{__('backend.item')}}</p>
                                                                <select class="form-select" name="base" >
                                                                    <option selected disabled>__</option>
                                                                    @foreach($products ?? [] as $product)
                                                                        <option value="{{$product->id}}">{{$product->name}}</option>
                                                                    @endforeach
                                                                </select>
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
<script src="{{backend_assets('vendors/js/extensions/toastr.min.js')}}"></script>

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
<!-- END: Page JS-->
<script type="text/javascript" src="{{url('assets/toast/toasty.min.js')}}"></script>
<script src="{{backend_assets('js/scripts.js')}}"></script>
<script src="{{backend_assets('js/scripts/extensions/ext-component-toastr.min.js')}}"></script>

<script>
    $(window).on('load',  function(){
        if (feather) {
            feather.replace({ width: 14, height: 14 });
        }
    })
    $(document).on('click', '[data-repeater-delete]', function() {
        $(this).parent().parent().parent().parent().remove();
    });


</script>
@if(session('success_message'))
    <script>
        success('{{session('success_message')}}')
    </script>
@endif
@if(session('error_message'))
    <script>
        error('{{session('error_message')}}')
    </script>
@endif
</body>
<!-- END: Body-->
</html>
