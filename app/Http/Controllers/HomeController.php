<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    //
    public function index()
    {
        $baseQuery = fn() => Product::query()
            ->active()
            ->published()
            ->with([
                'brand:id,name,slug',
                'category:id,name,slug',
                'images' => fn($q) => $q->orderByDesc('is_primary')->orderBy('sort_order')->limit(1),
                'score',
                'defaultVariant',
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        $featuredProducts = $baseQuery()
            ->featured()
            ->latest('published_at')
            ->take(12)
            ->get();

        $latestProducts = $baseQuery()
            ->latest('published_at')
            ->take(12)
            ->get();

        $topRatedProducts = $baseQuery()
            ->orderByDesc('reviews_avg_rating')
            ->take(12)
            ->get();

        $categories = Category::query()
            ->take(10)
            ->get();

        $brands = Brand::query()
            ->take(12)
            ->get();

        return Inertia::render('Home', [
            'featuredProducts' => $featuredProducts,
            'latestProducts'   => $latestProducts,
            'topRatedProducts' => $topRatedProducts,
            'categories'       => $categories,
            'brands'           => $brands,
        ]);
    }
}
