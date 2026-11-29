<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        return view('pages.articles', [
            'articles' => Article::published()->latest('published_at')->paginate(9),
        ]);
    }

    public function show(Article $article)
    {
        abort_unless($article->is_published, 404);

        return view('pages.article', [
            'article' => $article,
            'related' => Article::published()
                ->whereKeyNot($article->getKey())
                ->latest('published_at')
                ->take(3)
                ->get(),
        ]);
    }
}
