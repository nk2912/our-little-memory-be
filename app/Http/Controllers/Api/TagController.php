<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        return TagResource::collection(Tag::orderBy('name')->get());
    }

    public function store(Request $request)
    {
        return new TagResource(Tag::create($request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:tags,name'],
            'color' => ['nullable', 'string', 'max:50'],
        ])));
    }

    public function show(Tag $tag)
    {
        return new TagResource($tag);
    }

    public function update(Request $request, Tag $tag)
    {
        $tag->update($request->validate([
            'name' => ['sometimes', 'string', 'max:100', 'unique:tags,name,'.$tag->id],
            'color' => ['nullable', 'string', 'max:50'],
        ]));
        return new TagResource($tag);
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();
        return response()->noContent();
    }
}
