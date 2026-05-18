<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function store(Request $request, int $propertyId): JsonResponse
    {
        $property = Property::query()->published()->findOrFail($propertyId);
        $user = $request->user();

        $user->favoriteProperties()->syncWithoutDetaching([$property->id]);

        return response()->json([
            'message' => 'Added to favorites.',
            'favorites' => $user->favoriteProperties()->pluck('properties.id')->all(),
        ]);
    }

    public function destroy(Request $request, int $propertyId): JsonResponse
    {
        $user = $request->user();

        $user->favoriteProperties()->detach($propertyId);

        return response()->json([
            'message' => 'Removed from favorites.',
            'favorites' => $user->favoriteProperties()->pluck('properties.id')->all(),
        ]);
    }
}
