<?php

namespace App\Repositories;

use App\Models\Inquiry;

class InquiryRepository
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Inquiry
    {
        return Inquiry::query()->create($data);
    }
}
