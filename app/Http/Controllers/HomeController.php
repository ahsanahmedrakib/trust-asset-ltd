<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Property;
use App\Models\TeamMember;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function __invoke()
    {
        $featured = Property::published()->featured()->with('categories')->orderBy('sort_order')->take(3)->get();

        $latest = Property::published()
            ->where('is_featured', false)
            ->with('categories')
            ->orderBy('sort_order')
            ->take(2)
            ->get();

        if ($latest->count() < 2) {
            $latest = Property::published()->with('categories')->orderBy('sort_order')->take(2)->get();
        }

        return view('home', [
            'featured' => $featured,
            'latest' => $latest,
            'testimonials' => Testimonial::published()->orderBy('sort_order')->get(),
            'news' => News::published()->latest('published_at')->take(3)->get(),
            'chairman' => TeamMember::active()->where('slug', 'chairman')->first()
                ?? TeamMember::active()->orderBy('sort_order')->first(),
            'leaders' => TeamMember::active()->orderBy('sort_order')->take(3)->get(),
        ]);
    }
}
