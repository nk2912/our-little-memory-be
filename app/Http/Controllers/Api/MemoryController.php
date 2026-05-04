<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MemoryResource;
use App\Models\Memory;
use App\Models\Place;
use Illuminate\Http\Request;

class MemoryController extends Controller
{
    public function index(Request $request)
    {
        return MemoryResource::collection(Memory::with(['place', 'images', 'tags'])->where('created_by', $request->user()->id)->latest()->paginate());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->authorizePlace($request, $data['place_id'] ?? null);
        $tagIds = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $memory = Memory::create($data + ['created_by' => $request->user()->id]);
        $memory->tags()->sync($tagIds);

        return new MemoryResource($memory->load(['place', 'images', 'tags']));
    }

    public function show(Request $request, Memory $memory)
    {
        abort_unless($this->canView($request, $memory), 403);
        return new MemoryResource($memory->load(['place', 'images', 'tags', 'shares.sharedUser']));
    }

    public function update(Request $request, Memory $memory)
    {
        abort_unless($memory->created_by === $request->user()->id, 403);
        $data = $this->validated($request, true);
        $this->authorizePlace($request, $data['place_id'] ?? null);
        $tagIds = $data['tag_ids'] ?? null;
        unset($data['tag_ids']);
        $memory->update($data);
        if (is_array($tagIds)) {
            $memory->tags()->sync($tagIds);
        }
        return new MemoryResource($memory->load(['place', 'images', 'tags']));
    }

    public function destroy(Request $request, Memory $memory)
    {
        abort_unless($memory->created_by === $request->user()->id, 403);
        $memory->delete();
        return response()->noContent();
    }

    public function addImage(Request $request, Memory $memory)
    {
        abort_unless($memory->created_by === $request->user()->id, 403);
        $memory->images()->create($request->validate([
            'image_path' => ['required', 'string', 'max:2048'],
            'caption' => ['nullable', 'string', 'max:255'],
            'is_cover' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]));
        return new MemoryResource($memory->load(['place', 'images', 'tags']));
    }

    public function share(Request $request, Memory $memory)
    {
        abort_unless($memory->created_by === $request->user()->id, 403);
        $data = $request->validate(['shared_with' => ['required', 'exists:users,id']]);
        $memory->shares()->firstOrCreate($data);
        return new MemoryResource($memory->load(['place', 'images', 'tags', 'shares.sharedUser']));
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $rule = $partial ? 'sometimes' : 'required';
        return $request->validate([
            'place_id' => ['nullable', 'exists:places,id'],
            'title' => [$rule, 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'memory_date' => [$rule, 'date'],
            'mood' => ['nullable', 'string', 'max:100'],
            'is_favorite' => ['sometimes', 'boolean'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ]);
    }

    private function canView(Request $request, Memory $memory): bool
    {
        return $memory->created_by === $request->user()->id
            || $memory->shares()->where('shared_with', $request->user()->id)->exists();
    }

    private function authorizePlace(Request $request, mixed $placeId): void
    {
        if ($placeId !== null) {
            abort_unless(Place::where('id', $placeId)->where('created_by', $request->user()->id)->exists(), 403);
        }
    }
}
