<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Services\InquiryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function __construct(
        private readonly InquiryService $inquiryService
    ) {
    }

    public function create(): View
    {
        return view('pages.contact');
    }

    public function store(StoreInquiryRequest $request): JsonResponse|RedirectResponse
    {
        $this->inquiryService->submit($request->validated(), $request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Your inquiry has been submitted successfully. Our team will reach out within 24 hours.',
            ]);
        }

        return redirect()
            ->route('contact')
            ->with('success', 'Your inquiry has been submitted successfully. Our team will reach out within 24 hours.');
    }
}
