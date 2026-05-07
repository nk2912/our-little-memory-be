<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PlaceResource;
use App\Models\Place;
use GuzzleHttp\TransferStats;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class PlaceController extends Controller
{
    public function index(Request $request)
    {
        return PlaceResource::collection(Place::where('created_by', $request->user()->id)->latest()->paginate());
    }

    public function resolveMapUrl(Request $request)
    {
        $data = $request->validate([
            'url' => ['required', 'string', 'max:2048'],
        ]);

        $source = trim($data['url']);
        $expandedUrl = $source;
        $effectiveUrl = null;

        if (filter_var($source, FILTER_VALIDATE_URL)) {
            $response = Http::timeout(12)
                ->withOptions([
                    'allow_redirects' => true,
                    'on_stats' => function (TransferStats $stats) use (&$effectiveUrl) {
                        $effectiveUrl = (string) $stats->getEffectiveUri();
                    },
                ])
                ->get($source);

            $expandedUrl = $effectiveUrl ?: $response->effectiveUri()?->__toString() ?: $source;
        }

        $coordinates = $this->extractCoordinates($expandedUrl) ?? $this->extractCoordinates($source);
        abort_unless($coordinates, 422, 'Could not find coordinates in that Google Maps link.');

        $address = null;
        $name = null;

        try {
            $reverse = Http::timeout(10)
                ->withHeaders(['User-Agent' => 'our-little-map/1.0'])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $coordinates['latitude'],
                    'lon' => $coordinates['longitude'],
                    'zoom' => 18,
                    'addressdetails' => 1,
                ]);

            if ($reverse->ok()) {
                $payload = $reverse->json();
                $address = $payload['display_name'] ?? null;
                $name = $payload['name'] ?? $payload['address']['city'] ?? $payload['address']['town'] ?? null;
            }
        } catch (\Throwable) {
            // Coordinates are still useful even if reverse geocoding is unavailable.
        }

        return response()->json([
            'data' => [
                'name' => $name,
                'address' => $address,
                'latitude' => $coordinates['latitude'],
                'longitude' => $coordinates['longitude'],
                'expanded_url' => $expandedUrl,
            ],
        ]);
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

    private function extractCoordinates(string $value): ?array
    {
        $decoded = urldecode($value);
        $patterns = [
            '/@(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/',
            '/[?&]q=(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/',
            '/(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/',
        ];

        foreach ($patterns as $pattern) {
            if (! preg_match($pattern, $decoded, $matches)) {
                continue;
            }

            $latitude = (float) $matches[1];
            $longitude = (float) $matches[2];

            if ($latitude >= -90 && $latitude <= 90 && $longitude >= -180 && $longitude <= 180) {
                return ['latitude' => $latitude, 'longitude' => $longitude];
            }
        }

        return null;
    }
}
