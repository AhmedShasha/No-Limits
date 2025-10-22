<div
    class="tab-pane @if(request('tab') === strtolower($tab)) active @endif"
    id="tab-{{strtolower(str_replace(' ', '', $tab))}}"
    role="tabpanel"
    aria-labelledby="{{strtolower(str_replace(' ', '', $tab))}}-tab"
>
    <div class="card">
        <div class="card-body">
            @if(request('tab', 'base') === 'images')
                @include('backend.shared.errors')
            @endif
                <div class="card-datatable table-responsive">
                    <table class="datatables-basic table" id="product-images">
                        <thead>
                        <tr>
                            <th class="text-nowrap">{{__('backend.tables.header.id')}}</th>
                            <th class="text-nowrap">{{__('backend.tables.header.image')}}</th>
                            <th class="text-nowrap">{{__('backend.tables.header.status')}}</th>
                            <th class="text-nowrap">{{__('backend.tables.header.product')}}</th>
                            <th class="text-nowrap">{{__('backend.tables.header.change_order')}}</th>
                            <th class="text-nowrap">{{__('backend.tables.header.active')}}</th>
                            <th class="text-nowrap">{{__('backend.tables.header.action')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
        </div>
    </div>
</div>



<div class="modal fade" id="addNewImage" tabindex="-1" aria-labelledby="addNewImage" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-transparent">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-5 px-sm-4 mx-50">
                <h3 class="address-subtitle  mb-2 pb-75">
                    <i data-feather='wind'></i>
                    {{__('backend.upload_product_images')}}
                </h3>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-1">
                                    <label class="form-label" for="basicSelect">{{__('backend.tables.header.product')}}</label>
                                    <select class="form-select" id="basicSelect" onchange="resetProduct(this.value)">
                                        <option value="{{$product->id}}">{{__('backend.the_main_product')}}</option>
                                         @if(!$product->isStandAloneProduct())
                                            @foreach($product->childs as $child)
                                                <option value="{{$child->id}}">{{$product->name.' - '. $child->sku}}</option>
                                            @endforeach
                                         @endif
                                    </select>
                                </div>
                                <form action="{{route('images.update.upload')}}" enctype="multipart/form-data" method="post" class="dropzone dropzone-area" id="dpz">
                                    @csrf
                                    <input type="hidden" name="product" id="image-product-id" value="{{$product->id}}">
                                    <div class="dz-message">{{__('backend.dropzone_message')}}</div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
