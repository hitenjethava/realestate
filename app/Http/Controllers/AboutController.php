<?php

namespace App\Http\Controllers;

use App\Services\TeamMemberService;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __construct(
        private readonly TeamMemberService $teamMemberService
    ) {
    }

    public function index(): View
    {
        return view('pages.about', [
            'teamMembers' => $this->teamMemberService->getFeaturedTeamMembers(),
        ]);
    }
}
