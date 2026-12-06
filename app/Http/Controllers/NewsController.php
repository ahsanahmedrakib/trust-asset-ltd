<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        return view('news.index', [
            'newsItems' => News::published()->latest('published_at')->paginate(9),
        ]);
    }

    public function show(News $news)
    {
        abort_unless($news->is_published, 404);

        return view('news.show', [
            'news' => $news,
            'related' => News::published()->whereKeyNot($news->getKey())->latest('published_at')->take(3)->get(),
        ]);
    }
}
