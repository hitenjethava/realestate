<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePropertyTypeRequest;
use App\Http\Requests\UpdatePropertyTypeRequest;
use App\Models\PropertyType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PropertyTypeController extends Controller
{
    public function index(): View
    {
        return view('admin.types.index', [
            'types' => PropertyType::withCount('properties')->orderBy('name')->get(),
            'type' => new PropertyType(),
        ]);
    }

    public function store(StorePropertyTypeRequest $request): RedirectResponse
    {
        PropertyType::create($this->payload($request));

        return redirect()->route('admin.types.index')->with('success', 'Type created successfully.');
    }

    public function edit(PropertyType $type): View
    {
        return view('admin.types.index', [
            'types' => PropertyType::withCount('properties')->orderBy('name')->get(),
            'type' => $type,
        ]);
    }

    public function update(UpdatePropertyTypeRequest $request, PropertyType $type): RedirectResponse
    {
        $type->update($this->payload($request));

        return redirect()->route('admin.types.index')->with('success', 'Type updated successfully.');
    }

    public function destroy(PropertyType $type): RedirectResponse
    {
        if ($type->properties()->exists()) {
            return back()->withErrors(['type' => 'This type is assigned to properties and cannot be deleted yet.']);
        }

        $type->delete();

        return redirect()->route('admin.types.index')->with('success', 'Type deleted successfully.');
    }

    private function payload($request): array
    {
        $slugSource = $request->string('slug')->toString() ?: $request->string('name')->toString();

        return [
            'name' => $request->string('name')->toString(),
            'slug' => Str::slug($slugSource),
            'description' => $request->filled('description') ? $request->string('description')->toString() : null,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
