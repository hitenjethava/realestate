<?php

namespace App\Http\Requests;

use App\Models\Property;
use App\Support\PropertyAmenityOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var Property $property */
        $property = $this->route('property');

        return [
            'property_type_id' => ['required', 'exists:property_types,id'],
            'team_member_id' => ['required', 'exists:team_members,id'],
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('properties', 'slug')->ignore($property->id)],
            'status' => ['required', 'string', 'max:40'],
            'price' => ['required', 'integer', 'min:0'],
            'price_suffix' => ['nullable', 'string', 'max:30'],
            'location' => ['required', 'string', 'max:150'],
            'area' => ['required', 'integer', 'min:1'],
            'bedrooms' => ['required', 'integer', 'min:0', 'max:99'],
            'bathrooms' => ['required', 'integer', 'min:0', 'max:99'],
            'garage_spaces' => ['nullable', 'integer', 'min:0', 'max:99'],
            'year_built' => ['nullable', 'integer', 'between:1800,'.(date('Y') + 1)],
            'description' => ['required', 'string'],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['string', Rule::in(PropertyAmenityOptions::keys())],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:5120'],
        ];
    }
}
