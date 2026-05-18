<?php

namespace App\Services;

use App\Models\Inquiry;
use App\Repositories\InquiryRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class InquiryService
{
    public function __construct(
        private readonly InquiryRepository $inquiryRepository
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function submit(array $data, Request $request): Inquiry
    {
        $payload = array_merge($data, [
            'submitted_at' => Carbon::now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return $this->inquiryRepository->create($payload);
    }
}
