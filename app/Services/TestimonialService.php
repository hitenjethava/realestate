<?php

namespace App\Services;

use App\Repositories\TestimonialRepository;
use Illuminate\Database\Eloquent\Collection;

class TestimonialService
{
    public function __construct(
        private readonly TestimonialRepository $testimonialRepository
    ) {
    }

    public function getFeaturedTestimonials(): Collection
    {
        return $this->testimonialRepository->getFeaturedActive();
    }
}
