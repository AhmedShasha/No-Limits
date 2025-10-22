<?php


namespace App\Services;


use App\Models\Tag;

class TagService
{

    public function index()
    {
        return Tag::query()->latest()->get();
    }

    public function store($request)
    {
       return Tag::query()->create($request->validated());
    }

    public function update($request, Tag $tag)
    {
       return $tag->update($request->validated());
    }

    public function delete($tag)
    {
        return $tag->delete();
    }

    public function deleteBulk($ids)
    {
        return Tag::query()->whereIn('id', $ids)->delete();
    }
}
