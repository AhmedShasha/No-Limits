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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.payouts')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('payouts.index')}}">{{__('backend.pages.payouts')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.add_new_payout')}}</li>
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
                    <div class="col-md-12">
                        <div class="card text-center mb-3">

                            <div class="card-body">
                                <form id="myForm" method="post" action="{{route('payouts.store')}}">
                                    @csrf
                                    <div class="row g-1">
                                        @include('backend.shared.errors')

                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="marketer">{{__('backend.select_marketer')}}</label>
                                            <select class="select2 w-100" required  name="marketer_id" id="marketer">
                                                <option value="0" disabled selected>--</option>

                                                @foreach($marketers as $marketer)
                                                    <option value="{{$marketer->id}}" @if($marketer->id == old('marketer_id')) selected @endif>{{$marketer->username}}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="amount">{{__('backend.amount')}}</label>
                                            <input type="number" name="amount" value="{{old('amount')}}" id="amount" class="form-control" min="1" placeholder="{{__('backend.enter_') . __('backend.amount')}}" />
                                        </div>

                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="method">{{__('backend.payout_method')}}</label>
                                            <input type="text" name="method" value="{{old('method')}}" id="method" class="form-control"  placeholder="{{__('backend.enter_') . __('backend.payout_method')}}" />
                                        </div>

                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="payout_at">{{__('backend.payout_at')}}</label>
                                            <input type="datetime-local"
                                                   name="payout_at"
                                                   min="{{ date('Y-m-d\TH:i') }}"
                                                   value="{{ old('payout_at') ? date('Y-m-d\TH:i', strtotime(old('payout_at'))) : '' }}"
                                                   id="payout_at"
                                                   class="form-control"
                                                   placeholder="{{ __('backend.enter_') . __('backend.payout_at') }}" />
                                        </div>

                                        <div class="mb-1 col-md-12">
                                            <label class="form-label" for="notes">{{__('backend.payout_notes')}}</label>
                                            <textarea name="note" id="notes" class="form-control" placeholder="{{__('backend.enter_') . __('backend.payout_notes')}}">{{old('note')}}</textarea>
                                        </div>

                                        <div class="mb-1 col-md-4">
                                            <div class="row">

                                                <div class="mb-1 col-md-6">
                                                    <div class="form-check form-check-success form-switch">
                                                        <input type="checkbox" class="form-check-input" name="is_confirmed" @if(old('is_confirmed')) checked @endif  id="is_confirmed">
                                                        <label class="form-check-label" for="is_confirmed">{{__('backend.payout_is_confirmed')}}</label>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@section('js_after_app')
    <script>
        $('#marketer').select2().change(function (){
            $('#marketer_commission').attr('disabled', parseInt($(this).val()) <= 0)
        });
    </script>
@endsection
