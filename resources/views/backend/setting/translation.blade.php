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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.translations')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.settings')}}</li>
                                    <li class="breadcrumb-item active">{{__('backend.cards.translation_manager')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <div class="dropdown">
                            <button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i data-feather="grid"></i></button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <form id="sync" action="{{route('setting.translation.sync')}}" method="post"> @csrf </form>
                                <a class="dropdown-item" href="javascript:void(0)" onclick="document.getElementById('sync').submit()">
                                    <i class="me-1" data-feather="refresh-ccw"></i>
                                    <span class="align-middle">{{__('backend.buttons.sync')}}</span>
                                </a>
                            </div>                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body"><div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header border-bottom">
                                    <h4>{{__('backend.cards.translation_manager')}}</h4>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-success waves-effect waves-float waves-light">{{__('backend.languages')}}</button>
                                    <button type="button" class="btn btn-success dropdown-toggle dropdown-toggle-split waves-effect waves-float waves-light" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="visually-hidden"></span>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                    @foreach($languages as $language)
                                        <a class="dropdown-item" href="{{route('setting.translation', $language->code)}}">{{$language->native}}</a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">

                                <div class="row custom-options-checkable g-1 mt-1">
                                    <div class="btn-group" role="group" aria-label="Basic radio toggle button group">

                                    @foreach($groups as $name => $alias)
                                            <input type="radio" class="btn-check" name="{{$name}}" id="{{$name}}" autocomplete="off" @if(request('group') === $name)  checked @endif>
                                            <label class="btn btn-outline-primary waves-effect" for="{{$name}}" onclick="document.location.href='{{route('setting.translation', ['locale' => request('locale', app()->getLocale()), 'group' => $name])}}'" >{{$alias}}</label>
                                @endforeach
                                    </div>

                                </div>


                                <x-dt>
                                    @slot('header')
                                        <tr>
                                            <th>{{__('backend.tables.header.file')}}</th>
                                            <th>{{__('backend.tables.header.locale')}}</th>
                                            <th>{{__('backend.tables.header.key')}}</th>
                                            <th>{{__('backend.tables.header.value')}}</th>
                                            <th>{{__('backend.tables.header.action')}}</th>
                                        </tr>
                                    @endslot
                                    @slot('body')
                                        @php $colors = ['danger', 'success', 'primary', 'secondary', 'warning', 'info']; $pointer = 0; @endphp
                                        @foreach($items as $file => $elements)
                                                @foreach($elements as $key => $value)
                                                    <tr data-id="{{$file}}">
                                                        <th style="width: 30px"><span class="badge badge-light-{{$colors[$loop->parent->index] ?? 'danger'}}">{{$file}}</span></th>
                                                        <th style="width: 30px"><span class="badge badge-light-success">{{request('locale', app()->getLocale())}}</span></th>
                                                        <th style="width: 120px">{{$key}}</th>
                                                        <th style="width: 500px">{{$value}}</th>
                                                        <th style="width: 200px;">
                                                            <button class="btn btn-success btn-sm" onclick="openEditModel('{{request('locale', app()->getLocale())}}', '{{$file}}', '{{$key}}', '{{addslashes($value)}}')">
                                                             <i data-feather="edit"></i>
                                                              {{__('backend.buttons.edit')}}
                                                            </button>
                                                            <button class="btn btn-danger btn-sm" onclick="deleteKey('{{request('locale', app()->getLocale())}}', '{{$file}}', '{{$key}}', '{{route('setting.translation.delete')}}')">
                                                                <i data-feather="trash"></i>
                                                                {{__('backend.buttons.delete')}}
                                                            </button>
                                                        </th>
                                                    </tr>
                                                @endforeach
                                        @endforeach
                                    @endslot
                                </x-dt>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="modal fade" id="addNewTranslation" tabindex="-1" aria-labelledby="addNewTranslationTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-sm-5 mx-50 pb-5">
                    <!-- form -->
                    <form class="row gy-1 gx-2 mt-75" method="post" action="{{route('setting.translation.save')}}">
                        @csrf
                        <div class="col-12 col-sm-6 mb-1">
                            <label for="language" class="form-label">{{__('backend.form.labels.language')}}</label>
                            <select id="language" class="select2 form-select" name="locale">
                                @foreach($languages as $language)
                                    <option value="{{$language->code}}" @if(app()->getLocale() == $language->code) selected @endif>{{$language->native}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 mb-1">
                            <label for="language" class="form-label">{{__('backend.form.labels.file')}}</label>
                            <select id="group" class="select2 form-select" name="group">
                                @foreach($groups as $groupName => $groupAlias)
                                    <option value="{{$groupName}}">{{$groupAlias}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-sm-12 mb-1">
                            <label class="form-label">{{__('backend.form.labels.key')}}</label>
                            <input
                                    type="text"
                                    class="form-control"
                                    name="key"
                                    id="translationKey"
                                    placeholder="Translation Key"
                            />
                        </div>
                        <div class="col-12 col-sm-12 mb-1">
                            <label class="form-label">{{__('backend.form.labels.value')}}</label>
                            <input
                                    type="text"
                                    class="form-control"
                                    name="value"
                                    id="translationValue"
                                    placeholder="Translation Value"
                            />
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary me-1 mt-1">{{__('backend.buttons.save')}}</button>
                            <button type="reset" class="btn btn-outline-secondary mt-1" data-bs-dismiss="modal" aria-label="Close">
                                {{__('backend.buttons.cancel')}}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js_after_app')
    <script>

        $(document).ready(function() {
            $('#select-lang').select2();
        });
    </script>
@endsection