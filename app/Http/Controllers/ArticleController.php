<?php

namespace App\Http\Controllers;

use App\Http\Resources\ArticleResource;
use App\Http\Resources\ArticleShowResource;
use App\Http\Resources\CategoryArticleResource;
use App\Models\Article;
use App\Models\CategoryArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ArticleController extends Controller
{
    //
    public function index(Request $request)
    {
        $page = 3;
        $articles = Article::with('user', 'category')
            ->when($request->q, function ($query, $q) {
                $query->where('title', 'like', '%' . $q . '%');
            })
            ->where('published', true)
            ->filter($request->only(['search', 'cat']))
            ->orderBy('id', 'desc')
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $categories = CategoryArticle::OrderBy('name', 'asc')->get();

        return Inertia::render('Front/Article/Index', [
            'page' => $page,
            'cat' => $request->cat,
            // 'articles' => $articles,
            // 'categories' => $categories,
            'articles' => ArticleResource::collection($articles),
            'categories' => CategoryArticleResource::collection($categories),
            'search' => $request->only('q'),
        ]);
    }

    public function show(string $slug)
    {
        $article = Article::with('user', 'category')
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Article::where('slug', '!=', $slug)
            ->where('category_id', $article->category_id)
            ->with('user', 'category')
            ->latest()
            ->take(8)
            ->get();

        return Inertia::render('Front/Article/Show', [
            // 'article' => [
            //     ...$article->toArray(),
            //     'tags' => $article->article_tags
            //         ? array_map('trim', explode(',', $article->article_tags))
            //         : [],
            // ],
            // 'relatedArticles' => Article::where('id', '!=', $article->id)
            //     ->where('category_id', $article->category_id)
            //     ->with('user', 'category')
            //     ->latest()
            //     ->take(8)
            //     ->get()
            //     ->map(fn ($a) => [
            //         'id' => $a->id,
            //         'title' => $a->title,
            //         'body' => $a->body,
            //         'category' => $a->category->name,
            //         'slug' => $a->slug,
            //         'excerpt' => Str::limit($a->body, 100),
            //         'image' => asset('storage/' . $a->image),
            //         'created_at' => $a->created_at,
            //     ]),
            // // 'article' => $article,
            // 'image' => asset('storage/' . $article->image),
            'article' => new ArticleShowResource($article),
            'relatedArticles' => ArticleResource::collection($related),
        ]);
    }
}
