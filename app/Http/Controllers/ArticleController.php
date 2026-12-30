<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $category = $request->query('kategori');

        $query = Article::query()->whereNotNull('published_at');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if (!empty($category)) {
            $query->where('category', $category);
        }

        $articles = $query->latest('published_at')->paginate(6)->withQueryString();

        $categories = Article::select('category')
            ->distinct()
            ->pluck('category');

        $popularArticles = Article::orderByDesc('views')->take(4)->get();

        return view('pages.articles.index', compact('articles', 'categories', 'popularArticles', 'search', 'category'));
    }

    public function show(string $slug): View
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        // Increment views safely
        $article->increment('views');

        $relatedArticles = Article::where('id', '!=', $article->id)
            ->where(function ($q) use ($article) {
                $q->where('category', $article->category);
            })
            ->take(3)
            ->get();

        if ($relatedArticles->isEmpty()) {
            $relatedArticles = Article::where('id', '!=', $article->id)->take(3)->get();
        }

        return view('pages.articles.show', compact('article', 'relatedArticles'));
    }
}
