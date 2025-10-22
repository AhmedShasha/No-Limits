@extends('backend.layouts.master')

@include('backend.shared.datatable-assets')

@section('content')
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.general_settings')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.settings')}}</li>
                                    <li class="breadcrumb-item active">{{__('backend.cards.general_settings_manager')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                    <button class="btn btn-success" onclick="document.getElementById('settingForm').submit()"><i data-feather="save"></i> {{__('backend.buttons.save')}}</button>
                    <button class="btn btn-danger" onclick="document.getElementById('maintain').submit()"><i data-feather="tool"></i> {{app()->isDownForMaintenance() ? __('backend.buttons.disable_maintain_mode') : __('backend.buttons.enable_maintain_mode')}}</button>
                    <form id="maintain" action="{{route('maintain')}}" method="post"> @csrf </form>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <section id="card-navigation">
                        <div class="col-md-12">
                            <div class="card text-center mb-3">
                                <div class="card-header">
                                    <ul class="nav nav-tabs card-header-tabs ms-0" id="nav-tabs" role="tablist">
                                        @php
                                        $icons = ['facebook', 'dollar-sign', 'tool', 'mail', 'layout', 'framer', 'bell', 'slack', 'target', 'target'];
                                        @endphp
                                        @foreach($categories as $index => $category)
                                        <li class="nav-item">
                                            <a class="nav-link @if($loop->first) active @endif" id="{{$category}}-tab" data-bs-toggle="tab" href="#{{$category}}" role="tab" aria-controls="{{$category}}" aria-selected="true"><i data-feather="{{$icons[$index] ?? 'target'}}"></i> {{__('backend.setting.categories.' . $category)}}</a>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <form id="settingForm" action="{{route('setting.general.save')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="tab-content" id="myTabContent">
                                            @foreach($settings as $cat => $items)

                                                 <div class="tab-pane fade @if($loop->first) active show @endif" id="{{$cat}}" role="tabpanel" aria-labelledby="{{$cat}}-tab">
                                                    @forelse($items as $item)
                                                            <div class="row">
                                                                <div class="col-xl-12 col-md-12 col-12">
                                                                    <div class="mb-1">
                                                                        @if($item->isNormalInput())
                                                                            <label class="form-label" style="float: {{LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'right' : 'left'}};" for="{{$cat.'-'.$item->key}}" ><span class="badge badge-light-danger">{{__('backend.setting.' . $item->key)}}</span></label>
                                                                            <input type="{{$item->type}}" name="items[{{$item->id}}]" @if($item->type === 'number') min="0" @endif  id="{{$cat.'-'.$item->key}}" value="{{$item->value}}" class="form-control">
                                                                        @elseif($item->type === 'textarea')
                                                                            <div class="col-12">
                                                                                <div class="form-floating mb-0 mt-1">
                                                                                    <textarea  class="form-control char-textarea" name="items[{{$item->id}}]" id="{{$cat.'-'.$item->key}}"  rows="3"  style="height: 100px; color: rgb(78, 81, 84);">{!! $item->value !!}</textarea>
                                                                                    <label for="{{$cat.'-'.$item->key}}" ><span class="badge badge-light-danger">{{__('backend.setting.' . $item->key)}}</span></label>

                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @empty
                                                         <div class="row">
                                                             <div class="col-xl-12 col-md-12 col-12">
                                                                 <div class="mb-1"> <p>No Items Here</p></div>
                                                             </div>
                                                         </div>
                                                        @endforelse
                                                </div>
                                            @endforeach
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                </section>
            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection

