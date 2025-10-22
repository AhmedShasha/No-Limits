@extends('backend.layouts.master')


@section('css_before_custom')
    <style>
        body.dragging, body.dragging * {
            cursor: move !important;
        }

        .dragged {
            position: absolute;
            opacity: 0.5;
            z-index: 2000;
        }

        ol.example li.placeholder {
            position: relative;
            /** More li styles **/
        }
        ol.example li.placeholder:before {
            position: absolute;
            /** Define arrowhead **/
        }
    </style>
@endsection

@section('content')
    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.settings')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.settings')}}</li>
                                    <li class="breadcrumb-item active">{{__('backend.cards.menus_manager')}}</li>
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
                                <form id="sync" action="{{route('setting.sync')}}" method="post"> @csrf </form>
                                <a class="dropdown-item" href="javascript:void(0)" onclick="document.getElementById('sync').submit()">
                                    <i class="me-1" data-feather="refresh-ccw"></i>
                                    <span class="align-middle">Sync</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">


                <section id="anchors-n-buttons">
                    <div class="row match-height">
                        <div class="col-lg-8 col-md-12">
                            <div class="card ">
                            @foreach($backendMenus as $link)
                                <div class="card-header">
                                    <h4 class="card-title">{{$link->name}}</h4>
                                </div>
                                <div class="card-body">
                                    <div class="list-group sortable" id="{{$link->id}}">
                                        @foreach($link->subMenus as $item)
                                            <a href="#" class="list-group-item list-group-item-action" id="{{$item->id}}">{{ucwords($item->name)}}</a>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-12">
                            <div class="card ">
                                    <div class="card-header">
                                        <h4 class="card-title">All Main Menus</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="list-group sortable2" id="base{{$link->id}}">
                                            @foreach($backendMenus as $link)
                                                <a href="#" class="list-group-item list-group-item-action" id="{{$link->id}}">{{ucwords($link->name)}}</a>
                                            @endforeach
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </section>


            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection

@section('js')
    <script src="https://johnny.github.io/jquery-sortable/js/jquery-sortable-min.js"></script>
    <script>
        $( function() {
          $(".sortable").sortable({
                containerSelector: "div",
                itemSelector: "a",
                pullPlaceholder: true,
                onDragStart: function ($item, container, _super, event) {
                    $item.css({
                        height: $item.outerHeight(),
                        width: $item.outerWidth()
                    });
                    $item.addClass(container.group.options.draggedClass)
                    $("body").addClass(container.group.options.bodyClass)
                },
              onDrop : function ($item, container, _super, event) {
                  $item.removeClass(container.group.options.draggedClass).removeAttr("style")
                  $("body").removeClass(container.group.options.bodyClass)

                  let id = container.el[0].id;
                  let identifier = `div[id="${id}"] a`;
                  let items = {};
                  document.querySelectorAll(identifier).forEach(function (item, index) {
                     items[item.getAttribute('id')] = index + 1;
                  });
                  callApi('post', "{{route('setting.order')}}", items).then(function (response) {
                      //console.log(response)
                  })
              }
            });
          $(".sortable2").sortable({
                containerSelector: "div",
                itemSelector: "a",
                pullPlaceholder: true,
                onDragStart: function ($item, container, _super, event) {
                    $item.css({
                        height: $item.outerHeight(),
                        width: $item.outerWidth()
                    });
                    $item.addClass(container.group.options.draggedClass)
                    $("body").addClass(container.group.options.bodyClass)
                },
              onDrop : function ($item, container, _super, event) {
                  $item.removeClass(container.group.options.draggedClass).removeAttr("style")
                  $("body").removeClass(container.group.options.bodyClass)

                  let id = container.el[0].id;
                  let identifier = `div[id="${id}"] a`;

                  let items = {};
                  document.querySelectorAll(identifier).forEach(function (item, index) {
                     items[item.getAttribute('id')] = index+1;
                  });
                  callApi('post', "{{route('setting.order')}}", items).then(function (response) {
                      //console.log(response)
                  })
              }
            });


        });
    </script>
@endsection