<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'properties' => Property::count(),
                'published_properties' => Property::where('is_published', true)->count(),
                'featured_properties' => Property::where('is_featured', true)->count(),
                'inquiries' => Inquiry::count(),
                'new_inquiries' => Inquiry::where('status', 'new')->count(),
                'types' => PropertyType::count(),
            ],
            'recentProperties' => Property::with(['type', 'images'])->latest()->take(5)->get(),
            'recentInquiries' => Inquiry::with('property')->latest()->take(8)->get(),
        ]);
    }
}
