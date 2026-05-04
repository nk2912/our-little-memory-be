<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SpecialDateResource;
use App\Models\SpecialDate;
use Illuminate\Http\Request;

class SpecialDateController extends Controller
{
    public function index(Request $request)
    {
        return SpecialDateResource::collection(SpecialDate::where('created_by', $request->user()->id)->orderBy('special_date')->paginate());
    }

    public function store(Request $request)
    {
        return new SpecialDateResource(SpecialDate::create($this->validated($request) + ['created_by' => $request->user()->id]));
    }

    public function show(Request $request, SpecialDate $specialDate)
    {
        abort_unless($specialDate->created_by === $request->user()->id, 403);
        return new SpecialDateResource($specialDate);
    }

    public function update(Request $request, SpecialDate $specialDate)
    {
        abort_unless($specialDate->created_by === $request->user()->id, 403);
        $specialDate->update($this->validated($request, true));
        return new SpecialDateResource($specialDate);
    }

    public function destroy(Request $request, SpecialDate $specialDate)
    {
        abort_unless($specialDate->created_by === $request->user()->id, 403);
        $specialDate->delete();
        return response()->noContent();
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $rule = $partial ? 'sometimes' : 'required';
        return $request->validate([
            'title' => [$rule, 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'special_date' => [$rule, 'date'],
            'type' => [$rule, 'string', 'max:50'],
            'remind_before_days' => ['sometimes', 'integer', 'min:0'],
        ]);
    }
}
