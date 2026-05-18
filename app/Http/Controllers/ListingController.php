<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyType;
use App\Support\PropertyAmenityOptions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $filters = [
            'location' => trim($request->string('location')->toString()),
            'types' => $this->normalizeFilterValues($request->input('type')),
            'statuses' => $this->normalizeFilterValues($request->input('status')),
            'price' => $request->filled('price') ? (int) $request->input('price') : null,
            'beds' => $request->string('beds')->toString() ?: 'any',
        ];

        $properties = Property::with(['type', 'images', 'teamMember'])
            ->published()
            ->when($filters['location'] !== '', function ($query) use ($filters): void {
                $query->where('location', 'like', '%'.$filters['location'].'%');
            })
            ->when($filters['types'] !== [], function ($query) use ($filters): void {
                $query->whereHas('type', function ($typeQuery) use ($filters): void {
                    $typeQuery->whereIn('name', $filters['types']);
                });
            })
            ->when($filters['statuses'] !== [], function ($query) use ($filters): void {
                $query->whereIn('status', $filters['statuses']);
            })
            ->when($filters['price'] !== null, function ($query) use ($filters): void {
                $query->where('price', '<=', $filters['price']);
            })
            ->when($filters['beds'] !== 'any' && $filters['beds'] !== '', function ($query) use ($filters): void {
                if ($filters['beds'] === '4+') {
                    $query->where('bedrooms', '>=', 4);

                    return;
                }

                $query->where('bedrooms', (int) $filters['beds']);
            })
            ->latest()
            ->get();

        $propertyData = $properties->map(fn (Property $property) => $this->transformProperty($property))->values();

        if ($request->expectsJson()) {
            return response()->json([
                'propertyData' => $propertyData,
                'filters' => $filters,
            ]);
        }

        return view('pages.listing', [
            'properties' => $properties,
            'propertyData' => $propertyData,
            'types' => PropertyType::where('is_active', true)->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function show(Property $property): View
    {
        abort_unless(
            Property::query()->published()->whereKey($property->id)->exists(),
            404
        );

        $properties = Property::with(['type', 'images', 'teamMember'])->published()->latest()->get();

        return view('pages.details', [
            'property' => $property->load(['type', 'images', 'teamMember']),
            'propertyData' => $properties->map(fn (Property $item) => $this->transformProperty($item))->values(),
        ]);
    }

    private function transformProperty(Property $property): array
    {
        return [
            'id' => $property->id,
            'slug' => $property->slug,
            'url' => route('properties.show', $property),
            'title' => $property->title,
            'type' => $property->type->name,
            'status' => $property->status,
            'price' => $property->price,
            'priceDisplay' => $property->formatted_price,
            'priceNote' => $property->price_suffix ?? '',
            'location' => $property->location,
            'area' => $property->area,
            'beds' => $property->bedrooms,
            'baths' => $property->bathrooms,
            'garage' => $property->garage_spaces,
            'year' => $property->year_built,
            'description' => $property->description,
            'amenities' => PropertyAmenityOptions::toDisplayData($property->amenities),
            'images' => $property->images->pluck('url')->whenEmpty(fn ($images) => $images->push('https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1200&q=70'))->all(),
            'featured' => $property->is_featured,
            'agent' => $this->resolveAgent($property),
        ];
    }

    private function resolveAgent(Property $property): array
    {
        $agent = $property->teamMember;

        if (! $agent) {
            return [
                'name' => 'Luxe Estates Team',
                'title' => $property->type->name.' Specialists',
                'avatar' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=100&q=80',
                'rating' => 4.9,
            ];
        }

        return [
            'name' => $agent->display_name,
            'title' => $agent->title,
            'avatar' => $agent->avatar ?: 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=100&q=80',
            'rating' => (float) $agent->rating,
        ];
    }

    private function normalizeFilterValues(mixed $value): array
    {
        $values = Collection::wrap($value)
            ->flatMap(function ($item): array {
                if (! is_string($item)) {
                    return [];
                }

                return array_map('trim', explode(',', $item));
            })
            ->filter()
            ->unique()
            ->values();

        return $values->all();
    }
}
