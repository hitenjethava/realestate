<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\TeamMember;
use App\Models\PropertyType;
use App\Support\PropertyAmenityOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $properties = Property::with(['type', 'images'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.properties.index', [
            'properties' => $properties,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.properties.create', $this->formData(new Property()));
    }

    public function store(StorePropertyRequest $request): RedirectResponse
    {
        $property = Property::create($this->payload($request));
        $this->storeImages($request, $property);

        return redirect()
            ->route('admin.properties.edit', $property)
            ->with('success', 'Property created successfully.');
    }

    public function edit(Property $property): View
    {
        $property->load(['images', 'type']);

        return view('admin.properties.edit', $this->formData($property));
    }

    public function update(UpdatePropertyRequest $request, Property $property): RedirectResponse
    {
        $property->update($this->payload($request, $property));
        $this->storeImages($request, $property);

        return redirect()
            ->route('admin.properties.edit', $property)
            ->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property): RedirectResponse
    {
        $property->load('images');

        foreach ($property->images as $image) {
            $this->deleteImageFile($image);
        }

        $property->delete();

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Property deleted successfully.');
    }

    private function formData(Property $property): array
    {
        return [
            'property' => $property,
            'types' => PropertyType::orderBy('name')->get(),
            'teamMembers' => TeamMember::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
            'statuses' => ['For Sale', 'For Rent', 'Sold', 'Leased'],
            'amenityOptions' => PropertyAmenityOptions::all(),
            'selectedAmenities' => PropertyAmenityOptions::normalizeMany($property->amenities),
        ];
    }

    private function payload(Request $request, ?Property $property = null): array
    {
        $slugSource = $request->string('slug')->toString() ?: $request->string('title')->toString();

        return [
            'property_type_id' => (int) $request->input('property_type_id'),
            'team_member_id' => (int) $request->input('team_member_id'),
            'title' => $request->string('title')->toString(),
            'slug' => Str::slug($slugSource),
            'status' => $request->string('status')->toString(),
            'price' => (int) $request->input('price'),
            'price_suffix' => $request->filled('price_suffix') ? $request->string('price_suffix')->toString() : null,
            'location' => $request->string('location')->toString(),
            'area' => (int) $request->input('area'),
            'bedrooms' => (int) $request->input('bedrooms'),
            'bathrooms' => (int) $request->input('bathrooms'),
            'garage_spaces' => (int) $request->input('garage_spaces', 0),
            'year_built' => $request->filled('year_built') ? (int) $request->input('year_built') : null,
            'description' => $request->string('description')->toString(),
            'amenities' => PropertyAmenityOptions::normalizeMany($request->input('amenities', [])),
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
            'published_at' => $request->filled('published_at') ? $request->date('published_at') : ($property?->published_at ?? now()),
        ];
    }

    private function storeImages(Request $request, Property $property): void
    {
        $images = $request->file('images', []);
        $nextOrder = ((int) $property->images()->max('sort_order')) + 1;
        $hasPrimary = $property->images()->where('is_primary', true)->exists();

        foreach ($images as $index => $uploadedImage) {
            $path = $uploadedImage->store('properties', 'public');

            PropertyImage::query()->create([
                'property_id' => $property->id,
                'path' => $path,
                'alt_text' => $property->title,
                'sort_order' => $nextOrder + $index,
                'is_primary' => ! $hasPrimary && $index === 0,
            ]);
        }
    }

    private function deleteImageFile(PropertyImage $image): void
    {
        if (! str_starts_with($image->path, 'http://') && ! str_starts_with($image->path, 'https://')) {
            Storage::disk('public')->delete($image->path);
        }
    }
}
