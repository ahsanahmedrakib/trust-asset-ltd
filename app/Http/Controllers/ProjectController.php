<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $categories = Property::published()->distinct()->orderBy('category')->pluck('category');

        $properties = Property::published()
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('location', 'like', $term));
            })
            ->orderBy('sort_order')
            ->paginate(9)
            ->withQueryString();

        return view('projects.index', compact('properties', 'categories'));
    }

    public function show(Property $project)
    {
        abort_unless($project->is_published, 404);

        return view('projects.show', [
            'property' => $project,
            'related' => Property::published()->whereKeyNot($project->getKey())->orderBy('sort_order')->take(3)->get(),
        ]);
    }
}
