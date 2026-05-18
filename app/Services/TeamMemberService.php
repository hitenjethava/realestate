<?php

namespace App\Services;

use App\Repositories\TeamMemberRepository;
use Illuminate\Database\Eloquent\Collection;

class TeamMemberService
{
    public function __construct(
        private readonly TeamMemberRepository $teamMemberRepository
    ) {
    }

    public function getFeaturedTeamMembers(): Collection
    {
        return $this->teamMemberRepository->getFeaturedActive();
    }
}
