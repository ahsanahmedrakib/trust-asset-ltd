<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;

class ManagementController extends Controller
{
    public function index()
    {
        return view('management.index', [
            'members' => TeamMember::active()->orderBy('sort_order')->get(),
        ]);
    }

    public function show(TeamMember $member)
    {
        abort_unless($member->is_active, 404);

        return view('management.show', [
            'member' => $member,
            'others' => TeamMember::active()->whereKeyNot($member->getKey())->orderBy('sort_order')->take(3)->get(),
        ]);
    }
}
