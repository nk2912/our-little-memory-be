<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoutineResource;
use App\Models\Place;
use App\Models\Routine;
use Illuminate\Http\Request;

class RoutineController extends Controller
{
    public function index(Request $request)
    {
        return RoutineResource::collection(Routine::with('place')->where('created_by', $request->user()->id)->latest()->paginate());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->authorizePlace($request, $data['place_id'] ?? null);

        return new RoutineResource(Routine::create($data + ['created_by' => $request->user()->id])->load('place'));
    }

    public function show(Request $request, Routine $routine)
    {
        abort_unless($routine->created_by === $request->user()->id, 403);
        return new RoutineResource($routine->load(['place', 'occurrences']));
    }

    public function update(Request $request, Routine $routine)
    {
        abort_unless($routine->created_by === $request->user()->id, 403);
        $data = $this->validated($request, true);
        $this->authorizePlace($request, $data['place_id'] ?? null);
        $routine->update($data);
        return new RoutineResource($routine->load('place'));
    }

    public function destroy(Request $request, Routine $routine)
    {
        abort_unless($routine->created_by === $request->user()->id, 403);
        $routine->delete();
        return response()->noContent();
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $rule = $partial ? 'sometimes' : 'required';
        return $request->validate([
            'place_id' => ['nullable', 'exists:places,id'],
            'title' => [$rule, 'string', 'max:255'],
            'repeat_type' => [$rule, 'string', 'max:50'],
            'day_of_week' => ['nullable', 'string', 'max:50'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'start_date' => [$rule, 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'color' => ['nullable', 'string', 'max:50'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }

    private function authorizePlace(Request $request, mixed $placeId): void
    {
        if ($placeId !== null) {
            abort_unless(Place::where('id', $placeId)->where('created_by', $request->user()->id)->exists(), 403);
        }
    }
}
