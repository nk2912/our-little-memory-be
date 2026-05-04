<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoutineOccurrenceResource;
use App\Models\Routine;
use App\Models\RoutineOccurrence;
use Illuminate\Http\Request;

class RoutineOccurrenceController extends Controller
{
    public function index(Request $request)
    {
        return RoutineOccurrenceResource::collection(
            RoutineOccurrence::whereHas('routine', fn ($query) => $query->where('created_by', $request->user()->id))
                ->orderBy('occurrence_date')
                ->paginate()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'routine_id' => ['required', 'exists:routines,id'],
            'occurrence_date' => ['required', 'date'],
            'status' => ['required', 'string', 'max:50'],
            'note' => ['nullable', 'string'],
        ]);
        abort_unless(Routine::where('id', $data['routine_id'])->where('created_by', $request->user()->id)->exists(), 403);
        return new RoutineOccurrenceResource(RoutineOccurrence::create($data));
    }

    public function show(Request $request, RoutineOccurrence $routineOccurrence)
    {
        abort_unless($routineOccurrence->routine()->where('created_by', $request->user()->id)->exists(), 403);
        return new RoutineOccurrenceResource($routineOccurrence);
    }

    public function update(Request $request, RoutineOccurrence $routineOccurrence)
    {
        abort_unless($routineOccurrence->routine()->where('created_by', $request->user()->id)->exists(), 403);
        $routineOccurrence->update($request->validate([
            'occurrence_date' => ['sometimes', 'date'],
            'status' => ['sometimes', 'string', 'max:50'],
            'note' => ['nullable', 'string'],
        ]));
        return new RoutineOccurrenceResource($routineOccurrence);
    }

    public function destroy(Request $request, RoutineOccurrence $routineOccurrence)
    {
        abort_unless($routineOccurrence->routine()->where('created_by', $request->user()->id)->exists(), 403);
        $routineOccurrence->delete();
        return response()->noContent();
    }
}
