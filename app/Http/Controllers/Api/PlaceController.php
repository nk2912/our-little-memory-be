<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PlaceResource;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlaceController extends Controller
{
    public function index(Request $request)
    {
        return PlaceResource::collection(Place::where('created_by', $request->user()->id)->latest()->paginate());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:5120'],
            'image_path' => ['nullable', 'string', 'max:2048'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('places', 'public');
        }
        unset($data['image']);

        return new PlaceResource(Place::create($data + ['created_by' => $request->user()->id]));
    }

    public function show(Request $request, Place $place)
    {
        abort_unless($place->created_by === $request->user()->id, 403);
        return new PlaceResource($place);
    }

    public function update(Request $request, Place $place)
    {
        abort_unless($place->created_by === $request->user()->id, 403);
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:5120'],
            'image_path' => ['nullable', 'string', 'max:2048'],
            'latitude' => ['sometimes', 'numeric', 'between:-90,90'],
            'longitude' => ['sometimes', 'numeric', 'between:-180,180'],
        ]);
        if ($request->hasFile('image')) {
            if ($place->image_path && ! str_starts_with($place->image_path, 'http')) {
                Storage::disk('public')->delete($place->image_path);
            }
            $data['image_path'] = $request->file('image')->store('places', 'public');
        }
        unset($data['image']);
        $place->update($data);
        return new PlaceResource($place);
    }

    public function destroy(Request $request, Place $place)
    {
        abort_unless($place->created_by === $request->user()->id, 403);
        $place->delete();
        return response()->noContent();
    }
}
