<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class PropertyImageController extends Controller
{
    public function makePrimary(Property $property, PropertyImage $image): RedirectResponse
    {
        abort_unless($image->property_id === $property->id, 404);

        $property->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('success', 'Primary property image updated.');
    }

    public function destroy(Property $property, PropertyImage $image): RedirectResponse
    {
        abort_unless($image->property_id === $property->id, 404);

        $wasPrimary = $image->is_primary;

        if (! str_starts_with($image->path, 'http://') && ! str_starts_with($image->path, 'https://')) {
            Storage::disk('public')->delete($image->path);
        }

        $image->delete();

        if ($wasPrimary) {
            $property->images()->orderBy('sort_order')->first()?->update(['is_primary' => true]);
        }

        return back()->with('success', 'Property image removed.');
    }
}
