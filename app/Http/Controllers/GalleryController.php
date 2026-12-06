<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Gallery::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');

        $galleries = Gallery::query()
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')))
            ->orderBy('sort_order')
            ->get();

        return view('gallery.index', compact('galleries', 'categories'));
    }
}
