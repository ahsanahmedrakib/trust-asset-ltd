<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;

class PageController extends Controller
{
    public function about()
    {
        return view('about', [
            'leaders' => TeamMember::active()->orderBy('sort_order')->take(3)->get(),
        ]);
    }
}
