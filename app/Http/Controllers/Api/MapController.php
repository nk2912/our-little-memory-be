<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MemoryResource;
use App\Models\Memory;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index(Request $request)
    {
        $memories = Memory::with(['place', 'images', 'tags'])
            ->where('created_by', $request->user()->id)
            ->whereHas('place')
            ->latest()
            ->get();

        return MemoryResource::collection($memories);
    }
}
