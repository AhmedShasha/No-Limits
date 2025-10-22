<div
    class="tab-pane @if(request('tab') === strtolower($tab)) active @endif"
    id="tab-{{strtolower(str_replace(' ', '', $tab))}}"
    role="tabpanel"
    aria-labelledby="{{strtolower(str_replace(' ', '', $tab))}}-tab"
>
    <div class="card">
        <div class="card-body">
            @if(request('tab', 'base') === 'reviews')
                @include('backend.shared.errors')
            @endif
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                        <th scope="col" class="text-nowrap">{{__('backend.tables.rate')}}</th>
                        <th scope="col" class="text-nowrap">{{__('backend.tables.status')}}</th>
                        <th scope="col" class="text-nowrap">{{__('backend.tables.is_logged_in')}}</th>
                        <th scope="col" class="text-nowrap">{{__('backend.tables.user_type')}}</th>
                        <th scope="col" class="text-nowrap">{{__('backend.tables.action')}}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($product->reviews as $review)
                        <tr>
                            <td class="text-nowrap">{{$review->id}}</td>
                            <td class="text-nowrap">{{$review->rate}}</td>
                            <td class="text-nowrap">
                                @if($review->status)
                                    <span style="display: none">1</span>
                                    <i class="text-success" data-feather="check-circle"></i>
                                @else
                                    <span style="display: none">0</span>
                                    <i class="text-danger" data-feather="x-circle"></i>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @if($review->reviewer_id)
                                    <span style="display: none">1</span>
                                    <i class="text-success" data-feather="check-circle"></i>
                                @else
                                    <span style="display: none">0</span>
                                    <i class="text-danger" data-feather="x-circle"></i>
                                @endif
                            </td>
                            <td class="text-nowrap">{{$review->type}}</td>
                            <td class="text-nowrap">
                                <button data-bs-target="#reviewInfo{{$review->id}}" data-bs-toggle="modal" class="btn btn-sm btn-info"><i data-feather="info"></i> {{__('backend.buttons.show')}}</button>
                                <a href="javascript:void(0)" onclick="updateForm('{{route('reviews.update', $review->id)}}')" class="btn btn-sm btn-success"><i data-feather="edit"></i> {{__('backend.buttons.edit')}}</a>
                                <button onclick="deleteModel('{{route('reviews.destroy', $review->id)}}', true)" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.delete')}}</button>
                            </td>
                        </tr>
                        <div class="modal fade" id="reviewInfo{{$review->id}}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
                                <div class="modal-content">
                                    <div class="modal-header bg-transparent">
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body pb-5 px-sm-5 pt-50">
                                        <div class="text-center mb-2">
                                            <h1 class="mb-1">{{__('backend.review_information')}}</h1>
                                            <p>
                                                @foreach(range(1, $review->rate) as $item)
                                                    <i class="text-danger" data-feather='star'></i>
                                                @endforeach
                                            </p>
                                        </div>
                                        <form class="row gy-1 pt-75" onsubmit="return false">
                                            <div class="col-12">
                                                <label class="form-label" for="modalEditUserFirstName">{{__('backend.tables.name')}}</label>
                                                <input
                                                    disabled
                                                    type="text"
                                                    class="form-control"
                                                    value="{{$review->name}}"
                                                />
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label" for="modalEditUserFirstName">{{__('backend.tables.email')}}</label>
                                                <input
                                                    disabled
                                                    type="text"
                                                    class="form-control"
                                                    value="{{$review->email}}"
                                                />
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label" for="modalEditUserFirstName">{{__('backend.tables.comment')}}</label>
                                                <textarea
                                                    disabled
                                                    type="text"
                                                    class="form-control"
                                                >{{$review->email}}</textarea>

                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

