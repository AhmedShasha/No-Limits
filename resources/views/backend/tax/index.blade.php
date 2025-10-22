
@extends('backend.layouts.master')


@section('content')
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.taxs')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('tax.index')}}">{{__('backend.pages.taxs')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_taxs')}}</li>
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
            <div class="content-body">
                <section id="card-navigation">
                    <form action="{{route('tax.store')}}" method="post" id="myForm">
                        @csrf
                        <div class="col-md-12">
                            <div class="card text-center mb-3">
                                   <div class="card-body">
                                       <table class="table">
                                           <thead>
                                           <tr>
                                               <th>{{__('backend.tables.country')}}</th>
                                               <th>{{__('backend.tables.currency')}}</th>
                                               <th>{{__('backend.tables.vat')}}</th>
                                               <th>{{__('backend.tables.cod_vat')}}</th>
                                           </tr>
                                           </thead>
                                           <tbody>
                                           @foreach($currencies as $currency)
                                               <tr>
                                                   <th>{{$currency->countries()->first()->native}}</th>
                                                   <th>{{$currency->currency}}</th>
                                                   <th>
                                                       <input type="number"  value="{{$currency->tax->vat ?? 0}}" name="vat[{{$currency->id}}]" min="0" class="form-control form-control-sm" placeholder="{{__('backend.product_tax_rate', ['currency' => $currency->currency])}}">
                                                   </th>
                                                   <th>
                                                       <input type="number"  value="{{$currency->tax->cod_vat ?? 0}}" name="cod_vat[{{$currency->id}}]" min="0" class="form-control form-control-sm" placeholder="{{__('backend.cod_vat_value', ['currency' => $currency->currency])}}">
                                                   </th>
                                               </tr>
                                           @endforeach
                                           </tbody>
                                       </table>
                                   </div>
                            </div>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection

