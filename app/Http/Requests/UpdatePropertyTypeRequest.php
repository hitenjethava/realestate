<?php

namespace App\Http\Requests;

use App\Models\PropertyType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePropertyTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var PropertyType $propertyType */
        $propertyType = $this->route('type');

        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('property_types', 'name')->ignore($propertyType->id)],
            'slug' => ['nullable', 'string', 'max:120', Rule::unique('property_types', 'slug')->ignore($propertyType->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
