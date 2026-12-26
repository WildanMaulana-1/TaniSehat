<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));

        $query = Article::where('status', 'published');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        $articles = $query->latest()
            ->paginate(9)
            ->withQueryString();
        
        $latestArticles = Article::where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        $categories = Article::where('status', 'published')
            ->whereNotNull('category')
            ->where('category', '<>', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('articles.index', compact(
            'articles',
            'categories',
            'search',
            'category'
        ));
    }

    public function show(Article $article): View
    {
        abort_unless($article->status === 'published', 404);

        return view('articles.show', compact('article'));
    }
}
