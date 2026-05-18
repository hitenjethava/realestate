<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyType;
use App\Services\TestimonialService;
use App\Support\PropertyAmenityOptions;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly TestimonialService $testimonialService
    ) {
    }

    public function index(): View
    {
        $properties = Property::with(['type', 'images'])->published()->latest()->get();

        return view('pages.home', [
            'propertyData' => $properties->map(function (Property $property): array {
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
                    'agent' => [
                        'name' => 'Luxe Estates Team',
                        'title' => $property->type->name.' Specialists',
                        'avatar' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=100&q=80',
                        'rating' => 4.9,
                    ],
                ];
            })->values(),
            'propertyTypes' => PropertyType::where('is_active', true)->orderBy('name')->get(),
            'testimonials' => $this->testimonialService->getFeaturedTestimonials(),
        ]);
    }
}
