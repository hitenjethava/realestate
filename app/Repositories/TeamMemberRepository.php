<?php

namespace App\Repositories;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Collection;

class TeamMemberRepository
{
    public function getFeaturedActive(): Collection
    {
        return TeamMember::query()
            ->with('user')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();
    }
}
