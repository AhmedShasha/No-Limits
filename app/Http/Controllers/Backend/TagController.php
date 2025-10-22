<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\TagRequest;
use App\Models\Core\Language;
use App\Models\Tag;
use App\Services\TagService;
use Illuminate\Http\Request;

class TagController extends Controller
{
    private TagService $tagService;
    public $model;

    public function __construct(TagService $tagService)
    {
        $this->middleware('ableTo:read_tag'        )->only('index');
        $this->middleware('ableTo:create_tag'      )->only('create', 'store');
        $this->middleware('ableTo:update_tag'      )->only('edit', 'update');
        $this->middleware('ableTo:delete_tag'      )->only('destroy', 'deleteBulk');

        $this->tagService = $tagService;
        $this->model = Tag::class;
    }

    public function index()
    {
        $tags = $this->tagService->index();

        return view('backend.tag.index', compact('tags'));
    }

    public function create()
    {
        $languages = Language::query()->whereIsActive(1)->get();

        return view('backend.tag.create', compact('languages'));
    }

    public function store(TagRequest $request)
    {
        $this->tagService->store($request);

        return redirect()->route('tag.index')->with('success_message', __('backend.success_operation'));
    }

    public function edit(Tag $tag)
    {
        $languages = Language::query()->whereIsActive(1)->get();

        return view('backend.tag.edit', compact('languages', 'tag'));
    }

    public function update(TagRequest $request, Tag $tag)
    {
        $status = $this->tagService->update($request, $tag);

        return $status
            ? redirect()->route('tag.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('tag.index')->with('error_message', __('backend.failed_operation'));

    }

    public function destroy(Tag $tag)
    {
        return $this->tagService->delete($tag)
            ? redirect()->route('tag.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('tag.index')->with('error_message', __('backend.failed_operation'));
    }

    public function deleteBulk(Request $request)
    {
        $ids = explode(',', $request->input('deletedIds'));
        return $this->tagService->deleteBulk($ids)
            ? redirect()->route('tag.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('tag.index')->with('error_message', __('backend.failed_operation'));
    }

}
