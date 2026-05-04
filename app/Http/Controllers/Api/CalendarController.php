<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoutineResource;
use App\Http\Resources\SpecialDateResource;
use App\Models\Routine;
use App\Models\SpecialDate;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $routines = Routine::with('place')
            ->where('created_by', $request->user()->id)
            ->when($data['from'] ?? null, fn ($query, $from) => $query->whereDate('start_date', '<=', $data['to'] ?? $from))
            ->when($data['to'] ?? null, fn ($query, $to) => $query->where(fn ($q) => $q->whereNull('end_date')->orWhereDate('end_date', '>=', $data['from'] ?? $to)))
            ->get();

        $specialDates = SpecialDate::where('created_by', $request->user()->id)
            ->when($data['from'] ?? null, fn ($query, $from) => $query->whereDate('special_date', '>=', $from))
            ->when($data['to'] ?? null, fn ($query, $to) => $query->whereDate('special_date', '<=', $to))
            ->get();

        return response()->json([
            'routines' => RoutineResource::collection($routines),
            'special_dates' => SpecialDateResource::collection($specialDates),
        ]);
    }
}
